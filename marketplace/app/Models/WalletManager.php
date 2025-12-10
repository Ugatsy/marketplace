<?php
require_once dirname(__DIR__, 2) . '/config/database.php';

class WalletManager {
    private $db;
    private $conn;
    
    public function __construct() {
        $this->db = Database::getInstance();
        $this->conn = $this->db->getConnection();
    }
    
    /**
     * Retrieves the user's total platform wallet balance (security_deposit column).
     */
public function transferFunds($amount, $buyerId, $sellerId, $type, $orderId) {
    $this->db->beginTransaction();

    try {
        // 1. Unfreeze the buyer's escrow funds (using the correct 'order_id' column)
        $unfreezeSql = "UPDATE frozen_collateral 
                        SET status = 'transferred', released_at = NOW() 
                        WHERE user_id = ? AND order_id = ? AND purpose = 'order_escrow' AND status = 'frozen'";
        $unfreezeStmt = $this->conn->prepare($unfreezeSql);
        $unfreezeStmt->bind_param("ii", $buyerId, $orderId);
        $unfreezeStmt->execute();

        if ($unfreezeStmt->affected_rows === 0) {
            error_log("No frozen escrow found for Buyer $buyerId, Order $orderId.");
        }

        // 2. Add the price amount to the seller's platform wallet (security_deposit)
        $sellerUpdateSql = "UPDATE users SET security_deposit = security_deposit + ? WHERE id = ?";
        $sellerUpdateStmt = $this->conn->prepare($sellerUpdateSql);
        $sellerUpdateStmt->bind_param("di", $amount, $sellerId);
        $sellerUpdateStmt->execute();

        // 3. Log the transaction for the Seller (Deposit Transaction)
        // FIXED: Removed the 'notes' column from the INSERT query.
        $logSql = "INSERT INTO deposit_transactions (user_id, amount, type, status, reference_id) 
                   VALUES (?, ?, ?, 'completed', ?)";
        $logStmt = $this->conn->prepare($logSql);
        // FIXED: Removed 's' (for notes string) from the bind_param string.
        // It's now 'idis' (integer, double, string, integer)
        $logStmt->bind_param("idisi", $sellerId, $amount, $type, $orderId); 
        $logStmt->execute();

        $this->db->commit();
        return true;
    } catch (Exception $e) {
        $this->db->rollback();
        error_log("Fund Transfer Failed (Order $orderId): " . $e->getMessage());
        // Re-throw the exception to be caught in OrderManager
        throw new Exception("Fund Transfer Failed: " . $e->getMessage());
    }
}

    public function getPlatformWalletBalance($userId) {
        $sql = "SELECT security_deposit FROM users WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            return (float)$row['security_deposit'];
        }
        return 0.00;
    }

    /**
     * Calculates the *available* funds for spending/withdrawal/listing.
     * (Total Deposit - Currently Frozen Collateral)
     */
    public function getAvailableCollateralForListing($userId) {
        $sql = "SELECT 
                    u.security_deposit,
                    COALESCE(SUM(fc.amount), 0) as frozen_collateral
                FROM users u
                LEFT JOIN frozen_collateral fc ON u.id = fc.user_id AND fc.status = 'frozen'
                WHERE u.id = ?
                GROUP BY u.id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            // Note: security_deposit is the total, frozen_collateral is the reserved amount.
            // Available is Total - Reserved.
            return (float)($row['security_deposit'] - $row['frozen_collateral']);
        }
        return 0.00;
    }

    public function canListItem($userId, $price) {
        // Collateral is same as item price
        $requiredCollateral = $price;
        $available = $this->getAvailableCollateralForListing($userId);

        if ($available < $requiredCollateral) {
            return [
                'can_list' => false,
                'required_collateral' => $requiredCollateral,
                'reason' => "You need $".number_format($requiredCollateral, 2)." in available collateral (30% of item price) to list this item."
            ];
        }
        
        return [
            'can_list' => true, 
            'required_collateral' => $requiredCollateral
        ];
    }

    public function addDeposit($userId, $amount, $paymentMethod = 'manual') {
        $this->db->beginTransaction();

        try {
            // 1. Update user's main balance (security_deposit)
            $sql = "UPDATE users SET security_deposit = security_deposit + ? WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("di", $amount, $userId);
            $stmt->execute();

            // 2. Log the transaction
            $sql = "INSERT INTO deposit_transactions (user_id, type, amount, status, payment_method) 
                    VALUES (?, 'deposit', ?, 'completed', ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ids", $userId, $amount, $paymentMethod);
            $stmt->execute();

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollback();
            throw new Exception("Deposit failed: " . $e->getMessage());
        }
    }
    public function creditDeposit($userId, $amount, $description) {
        // 1. Update user's security_deposit
        $sql = "UPDATE users SET security_deposit = security_deposit + ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("di", $amount, $userId);
        
        if (!$stmt->execute()) {
            throw new Exception("Failed to credit deposit to user $userId: " . $this->conn->error);
        }

        // 2. Record the transaction
        $transactionSql = "INSERT INTO deposit_transactions (user_id, amount, type, status, notes) 
                           VALUES (?, ?, 'sale_credit', 'approved', ?)";
        $transactionStmt = $this->conn->prepare($transactionSql);
        $notes = "Order Completion: $description";
        $transactionStmt->bind_param("ids", $userId, $amount, $notes);
        
        if (!$transactionStmt->execute()) {
            // This is critical, if this fails, we must rollback the update
            throw new Exception("Failed to record credit transaction: " . $this->conn->error);
        }
        return true;
    }
    
    public function requestWithdrawal($userId, $amount) {
        $this->db->beginTransaction();

        try {
            $available = $this->getAvailableCollateralForListing($userId);

            if ($amount > $available) {
                throw new Exception("Insufficient available balance for withdrawal.");
            }
            
            // 1. Debit the user's main balance (since it's an immediate reservation/freeze)
            $sql = "UPDATE users SET security_deposit = security_deposit - ? WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("di", $amount, $userId);
            $stmt->execute();

            // 2. Log the transaction as 'pending'
            $sql = "INSERT INTO deposit_transactions (user_id, type, amount, status) 
                    VALUES (?, 'withdrawal', ?, 'pending')";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("id", $userId, $amount);
            $stmt->execute();

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollback();
            throw new Exception("Withdrawal request failed: " . $e->getMessage());
        }
    }
    
    // NEW METHOD: Admin approves a pending withdrawal (funds were already debited/reserved)
    public function approveWithdrawal($transactionId) {
        $this->db->beginTransaction();

        try {
            $sql = "SELECT id FROM deposit_transactions WHERE id = ? AND type = 'withdrawal' AND status = 'pending'";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $transactionId);
            $stmt->execute();
            if ($stmt->get_result()->num_rows == 0) {
                throw new Exception("Pending withdrawal transaction not found.");
            }
            
            // Just update status to 'completed' (funds were debited in requestWithdrawal)
            $updateSql = "UPDATE deposit_transactions SET status = 'completed', processed_at = NOW() WHERE id = ?";
            $updateStmt = $this->conn->prepare($updateSql);
            $updateStmt->bind_param("i", $transactionId);
            $updateStmt->execute();

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollback();
            throw new Exception("Withdrawal approval failed: " . $e->getMessage());
        }
    }
    
    // NEW METHOD: Admin rejects a pending withdrawal (funds are refunded)
    public function rejectWithdrawal($transactionId) {
        $this->db->beginTransaction();

        try {
            // 1. Get transaction details
            $sql = "SELECT user_id, amount FROM deposit_transactions WHERE id = ? AND type = 'withdrawal' AND status = 'pending'";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $transactionId);
            $stmt->execute();
            $transaction = $stmt->get_result()->fetch_assoc();

            if (!$transaction) {
                throw new Exception("Pending withdrawal transaction not found.");
            }
            
            // 2. Refund the debited amount to the user's security_deposit
            $userId = $transaction['user_id'];
            $amount = $transaction['amount'];
            $updateUserSql = "UPDATE users SET security_deposit = security_deposit + ? WHERE id = ?";
            $updateUserStmt = $this->conn->prepare($updateUserSql);
            $updateUserStmt->bind_param("di", $amount, $userId);
            $updateUserStmt->execute();

            // 3. Update transaction status
            $updateTransSql = "UPDATE deposit_transactions SET status = 'cancelled', processed_at = NOW() WHERE id = ?";
            $updateTransStmt = $this->conn->prepare($updateTransSql);
            $updateTransStmt->bind_param("i", $transactionId);
            $updateTransStmt->execute();

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollback();
            throw new Exception("Withdrawal rejection failed: " . $e->getMessage());
        }
    }

    public function getDepositHistory($userId) {
        try {
            $sql = "SELECT * FROM deposit_transactions WHERE user_id = ? ORDER BY created_at DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            return $stmt->get_result();
        } catch (Exception $e) {
            error_log("Error getting deposit history: " . $e->getMessage());
            // Return an empty result object
            return false;
        }
    }
    
    public function freezeCollateral($userId, $itemId, $amount, $purpose) {
        $this->db->beginTransaction();
        try {
            // 1. Deduct collateral from user's main balance (security_deposit)
            $sql = "UPDATE users SET security_deposit = security_deposit - ? WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("di", $amount, $userId);
            $stmt->execute();
            
            if ($this->conn->affected_rows == 0) {
                throw new Exception("User balance update failed or insufficient funds.");
            }

            // 2. Create the frozen collateral record
            $sql = "INSERT INTO frozen_collateral (user_id, item_id, amount, purpose, status) 
                    VALUES (?, ?, ?, ?, 'frozen')";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("iids", $userId, $itemId, $amount, $purpose);
            $stmt->execute();
            
            $this->db->commit();
            return $this->conn->insert_id;
        } catch (Exception $e) {
            $this->db->rollback();
            error_log("Collateral freeze failed: " . $e->getMessage());
            throw $e;
        }
    }

    public function releaseCollateral($itemId) {
        $this->db->beginTransaction();
        try {
            // 1. Get the frozen collateral record
            $sql = "SELECT user_id, amount FROM frozen_collateral WHERE item_id = ? AND purpose = 'item_collateral' AND status = 'frozen'";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $itemId);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($row = $result->fetch_assoc()) {
                $sellerId = $row['user_id'];
                $collateralAmount = $row['amount'];

                // 2. Refund collateral back to user's security_deposit
                $updateUser = "UPDATE users SET security_deposit = security_deposit + ? WHERE id = ?";
                $updateUserStmt = $this->conn->prepare($updateUser);
                $updateUserStmt->bind_param("di", $collateralAmount, $sellerId);
                $updateUserStmt->execute();
                
                // 3. Update the frozen collateral status
                $updateFrozen = "UPDATE frozen_collateral SET status = 'released', released_at = NOW() WHERE item_id = ? AND status = 'frozen'";
                $updateStmt = $this->conn->prepare($updateFrozen);
                $updateStmt->bind_param("i", $itemId);
                $updateStmt->execute();

                $this->db->commit();
                return true;
            }

            $this->db->rollback();
            return false;
            
        } catch (Exception $e) {
            $this->db->rollback();
            error_log("Collateral release failed for item $itemId: " . $e->getMessage());
            throw $e;
        }
    }

    public function transferCollateralOnCompletion($itemId) {
        $this->db->beginTransaction();
        
        try {
            // 1. Get the frozen collateral record for the item
            $sql = "SELECT user_id, amount FROM frozen_collateral WHERE item_id = ? AND purpose = 'item_collateral' AND status = 'frozen'";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $itemId);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($row = $result->fetch_assoc()) {

                // 2. Mark the collateral as transferred (unfreeze)
                $updateFrozen = "UPDATE frozen_collateral SET status = 'transferred', released_at = NOW() WHERE item_id = ? AND status = 'frozen'";
                $updateStmt = $this->conn->prepare($updateFrozen);
                $updateStmt->bind_param("i", $itemId);
                $updateStmt->execute();
                
                // Funds transfer logic (sale price) is assumed to be handled in OrderManager
                // This collateral is now unfrozen and available to the seller again.

                $this->db->commit();
                return true;
            }

            $this->db->rollback();
            return false; // No frozen collateral found
            
        } catch (Exception $e) {
            $this->db->rollback();
            error_log("Collateral transfer failed for item $itemId: " . $e->getMessage());
            throw $e;
        }
    }
}