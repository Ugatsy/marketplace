<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__) . '/Models/WalletManager.php';
require_once dirname(__DIR__) . '/Models/ItemManager.php';

class OrderManager {
    private $db;
    private $conn;
    private $depositManager;
    private $itemManager;
    
    public function __construct() {
        $this->db = Database::getInstance();
        $this->conn = $this->db->getConnection();
        $this->depositManager = new WalletManager();
        $this->itemManager = new ItemManager();
    }

    // Save the proof file for a specific order
    public function saveProofFile($orderId, $fileName) {
        $sql = "UPDATE orders SET proof_file = ?, proof_uploaded_at = NOW() WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $fileName, $orderId);
        return $stmt->execute();
    }

    /**
     * Creates a new order, deducts the price from the buyer's security deposit, 
     * and sets the item status to sold/pending.
     */
    public function createOrder($itemId, $buyerId) {
        $this->db->beginTransaction();
        
        try {
            $item = $this->itemManager->getItemById($itemId);
            
            if (!$item || $item['status'] !== 'active') {
                throw new Exception("Item not available for purchase.");
            }
            
            if ($item['seller_id'] == $buyerId) {
                throw new Exception("You cannot buy your own item.");
            }

            $price = $item['price'];
            
            // Check if buyer has sufficient funds (using available collateral amount)
            $availableBalance = $this->depositManager->getAvailableCollateralForListing($buyerId);

            if ($availableBalance < $price) {
                throw new Exception("Insufficient available funds. You need $" . number_format($price - $availableBalance, 2) . " more.");
            }
            
            $sellerId = $item['seller_id'];
            
            // 1. Deduct price from buyer's security deposit
            $sql = "UPDATE users SET security_deposit = security_deposit - ? WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("di", $price, $buyerId);
            $stmt->execute();
            
            // 2. Create the order (funds are now in 'escrow' implicitly via buyer balance reduction)
            $sql = "INSERT INTO orders (item_id, buyer_id, seller_id, amount, status) 
                    VALUES (?, ?, ?, ?, 'pending')";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("iiid", $itemId, $buyerId, $sellerId, $price);
            $stmt->execute();
            
            $orderId = $this->conn->insert_id;
            
            // 3. Update item status to 'pending'
            $sql = "UPDATE items SET status = 'pending' WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $itemId);
            $stmt->execute();
            
            $this->db->commit();
            return $orderId;
            
        } catch (Exception $e) {
            $this->db->rollback();
            error_log("Order creation failed: " . $e->getMessage());
            throw $e;
        }
    }
    
    /**
     * Confirms delivery, transfers escrowed funds to seller, and unfreezes seller collateral.
     */
    public function confirmDelivery($orderId, $buyerId) {
        // ... (existing confirmDelivery code)
    }

    // --- NEW FEATURE: PENDING ORDER MONITOR ---

    /**
     * Allows the seller of a pending order to report buyer inactivity.
     * @param int $orderId
     * @param int $sellerId
     * @throws Exception
     */
    public function getReportedInactivityOrders() {
        $db = Database::getInstance()->getConnection();
        $sql = "SELECT o.*, 
                    i.title AS item_title,
                    s.username AS seller_username, 
                    b.username AS buyer_username
                FROM orders o
                JOIN items i ON o.item_id = i.id
                JOIN users s ON o.seller_id = s.id
                JOIN users b ON o.buyer_id = b.id
                WHERE o.seller_reported_at IS NOT NULL
                ORDER BY o.seller_reported_at ASC";
        $result = $db->query($sql);
        return $result;
    }

    public function reportBuyerInactivity($orderId, $sellerId) {
        // 1. Fetch order details to verify seller and status
        $sql = "SELECT status, seller_id FROM orders WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        $result = $stmt->get_result();
        $order = $result->fetch_assoc();

        if (!$order || (int)$order['seller_id'] !== (int)$sellerId) {
            throw new Exception("Order not found or you are not the seller.");
        }
        if ($order['status'] !== 'pending') {
            throw new Exception("Order is not in a 'pending' state.");
        }

        // 2. Record the report timestamp (no 7-day restriction)
        $updateSql = "UPDATE orders SET seller_reported_at = NOW() WHERE id = ?";
        $updateStmt = $this->conn->prepare($updateSql);
        $updateStmt->bind_param("i", $orderId);

        if (!$updateStmt->execute()) {
            throw new Exception("Failed to record inactivity report: " . $this->conn->error);
        }

        return true;
    }

   /**
     * Allows the buyer of a pending order to report seller inactivity.
     * @param int $orderId
     * @param int $buyerId
     * @throws Exception
     */
    public function reportSellerInactivity($orderId, $buyerId) {
        // Fetch order to verify buyer and status
        $sql = "SELECT status, buyer_id FROM orders WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        $order = $stmt->get_result()->fetch_assoc();

        if (!$order || (int)$order['buyer_id'] !== (int)$buyerId) {
            throw new Exception("Order not found or you are not the buyer.");
        }
        if ($order['status'] !== 'pending') {
            throw new Exception("Order is not in a 'pending' state.");
        }

        // Record report timestamp for buyer
        $updateSql = "UPDATE orders SET buyer_reported_at = NOW() WHERE id = ?";
        $updateStmt = $this->conn->prepare($updateSql);
        $updateStmt->bind_param("i", $orderId);

        if (!$updateStmt->execute()) {
            throw new Exception("Failed to record seller inactivity report: " . $this->conn->error);
        }

        return true;
    }

    
    /**
     * Admin action to manually complete a stalled order.
     * @param int $orderId
     * @throws Exception
     */
    public function adminCompleteOrder($orderId, $adminId, $adminNotes) {
    $this->db->beginTransaction();
    
    try {
        // 1. Fetch order details
        $sql = "SELECT o.*, i.seller_id as item_seller_id, i.required_collateral 
                FROM orders o 
                JOIN items i ON o.item_id = i.id 
                WHERE o.id = ? AND o.status = 'pending'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        $order = $stmt->get_result()->fetch_assoc();

        if (!$order) {
            throw new Exception("Order not found or not in a pending state.");
        }
        
        $sellerId = (int)$order['seller_id'];
        $price = (float)$order['amount'];
        $itemId = (int)$order['item_id'];
        
        // 2. Release Escrow to Seller (Platform Wallet)
        // Calls the new transferFunds method
        $this->depositManager->transferFunds(
            $price, 
            $order['buyer_id'], 
            $sellerId,         
            'order_complete',  
            $orderId           
        );

        // 3. Release Seller's Collateral
        // CORRECTED: changed transferCollateral to releaseCollateral
        $this->depositManager->releaseCollateral($itemId);

        // 4. Update Order Status and Record Admin Action
        $updateSql = "UPDATE orders SET 
                        status = 'completed', 
                        completed_at = NOW(), 
                        completed_by_admin_id = ?, 
                        admin_notes = ? 
                      WHERE id = ?";
        $updateStmt = $this->conn->prepare($updateSql);
        $updateStmt->bind_param("isi", $adminId, $adminNotes, $orderId);

        if (!$updateStmt->execute()) {
            throw new Exception("Failed to update order status: " . $this->conn->error);
        }

        // 5. Update Item Status (mark as sold)
        // Calls the new markItemAsSold method
        $this->itemManager->markItemAsSold($itemId);

        $this->db->commit();
        return true;
        
    } catch (Exception $e) {
        $this->db->rollback();
        error_log("Admin Complete Order Failed: " . $e->getMessage());
        throw new Exception("Failed to complete order: " . $e->getMessage());
    }
}
    /**
     * Retrieves all pending orders that are either stuck or reported by seller for Admin review.
     * @param int $daysStuck (Optional) Filter for orders pending for X days or more. Default 7 days.
     * @return mysqli_result
     */
    public function getPendingOrdersForAdmin($days = 7) {
        $db = Database::getInstance()->getConnection();
        $sql = "SELECT o.*, 
                    i.title AS item_title,
                    s.username AS seller_username, 
                    b.username AS buyer_username
                FROM orders o
                JOIN items i ON o.item_id = i.id
                JOIN users s ON o.seller_id = s.id
                JOIN users b ON o.buyer_id = b.id
                WHERE o.status = 'pending' 
                AND (o.seller_reported_at IS NOT NULL OR DATEDIFF(NOW(), o.created_at) >= ?)
                ORDER BY o.created_at ASC";
        $stmt = $db->prepare($sql);
        $stmt->bind_param("i", $days);
        $stmt->execute();
        return $stmt->get_result();
    }
    
    public function getUserPurchases($userId) {
    // FIX: Joined with users table (u) alias u_seller to get seller's username.
    $sql = "SELECT 
                o.*, 
                i.title as item_title,
                u_seller.username as seller_name, -- *** ADDED THIS LINE ***
                u_seller.trust_score as seller_trust_score,
                u_buyer.username as buyer_name
            FROM orders o
            JOIN items i ON o.item_id = i.id
            JOIN users u_seller ON o.seller_id = u_seller.id -- *** ADDED THIS JOIN ***
            JOIN users u_buyer ON o.buyer_id = u_buyer.id
            WHERE o.buyer_id = ?
            ORDER BY o.created_at DESC";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    return $stmt->get_result();
}
    
    public function getUserSales($userId) {
        $sql = "SELECT o.*, i.title as item_title, u.username as buyer_username 
                FROM orders o 
                JOIN items i ON o.item_id = i.id 
                JOIN users u ON o.buyer_id = u.id
                WHERE o.seller_id = ?
                ORDER BY o.created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        return $stmt->get_result();
    }
    
    public function getUserOrders($userId) {
        $sql = "SELECT o.id, o.amount, o.status, i.title as item_title, 
                       u_buyer.username as buyer_username, u_seller.username as seller_username
                FROM orders o
                JOIN items i ON o.item_id = i.id
                JOIN users u_buyer ON o.buyer_id = u_buyer.id
                JOIN users u_seller ON o.seller_id = u_seller.id
                WHERE o.buyer_id = ? OR o.seller_id = ?
                ORDER BY o.created_at DESC LIMIT 5";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $userId, $userId);
        $stmt->execute();
        return $stmt->get_result();
    }

    public function getReportedOrdersForAdmin() {
        $db = Database::getInstance()->getConnection();
        $sql = "SELECT o.*, 
                    s.username AS seller_username,
                    b.username AS buyer_username
                FROM orders o
                JOIN users s ON o.seller_id = s.id
                JOIN users b ON o.buyer_id = b.id
                WHERE o.status = 'pending' 
                AND (o.seller_reported_at IS NOT NULL OR o.buyer_reported_at IS NOT NULL)
                ORDER BY o.created_at ASC";
        $result = $db->query($sql);
        return $result;
    }
}