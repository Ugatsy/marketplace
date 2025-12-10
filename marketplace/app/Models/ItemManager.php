<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__) . '/Models/WalletManager.php';

class ItemManager {
    private $db;
    private $conn;
    private $depositManager;
    
    public function __construct() {
        $this->db = Database::getInstance();
        $this->conn = $this->db->getConnection();
        $this->depositManager = new WalletManager();
    }
    
    public function createListing($sellerId, $title, $description, $price, $category = null) {
        $this->db->beginTransaction();
        
        try {
            // Check if user can list (using the corrected method)
            $canList = $this->depositManager->canListItem($sellerId, $price);
            if (!$canList['can_list']) {
                throw new Exception($canList['reason']);
            }
            
            $requiredCollateral = $canList['required_collateral'];
            
            // 1. Create item
            $sql = "INSERT INTO items (seller_id, title, description, price, required_collateral, category, status) 
                    VALUES (?, ?, ?, ?, ?, ?, 'active')";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("issdds", $sellerId, $title, $description, $price, $requiredCollateral, $category);
            $stmt->execute();
            
            $itemId = $this->conn->insert_id;
            
            // 2. Freeze the collateral deposit
            $this->depositManager->freezeCollateral($sellerId, $itemId, $requiredCollateral, 'item_collateral');
            
            $this->db->commit();
            return $itemId;
            
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }
    
    public function getActiveItems($filters = []) {
    // FIX: Joined with 'users' (u) to get seller's username and trust score.
    $sql = "SELECT 
                i.*, 
                u.username as seller_username,
                u.trust_score as trust_score
            FROM items i
            JOIN users u ON i.seller_id = u.id 
            WHERE i.status = 'active'";
    
    $params = [];
    $types = '';

    // Apply filters... (assuming you have this part working)
    if (!empty($filters['search'])) {
        $sql .= " AND (i.title LIKE ? OR i.description LIKE ?)";
        $search = '%' . $filters['search'] . '%';
        $params[] = $search;
        $params[] = $search;
        $types .= 'ss';
    }
    if (!empty($filters['category'])) {
        $sql .= " AND i.category = ?";
        $params[] = $filters['category'];
        $types .= 's';
    }
    if (isset($filters['min_price']) && is_numeric($filters['min_price'])) {
        $sql .= " AND i.price >= ?";
        $params[] = $filters['min_price'];
        $types .= 'd';
    }
    if (isset($filters['max_price']) && is_numeric($filters['max_price'])) {
        $sql .= " AND i.price <= ?";
        $params[] = $filters['max_price'];
        $types .= 'd';
    }

    $sql .= " ORDER BY i.created_at DESC";

    $stmt = $this->conn->prepare($sql);
    
    if (!empty($params)) {
        // Use call_user_func_array to bind parameters dynamically
        $stmt->bind_param($types, ...$params);
    }
    
    $stmt->execute();
    return $stmt->get_result();
}
    
    public function getItemById($itemId) {
        $sql = "SELECT i.*, u.username as seller_username, u.trust_score FROM items i JOIN users u ON i.seller_id = u.id WHERE i.id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $itemId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getUserItems($userId) {
        $sql = "SELECT * FROM items WHERE seller_id = ? AND status != 'removed' ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        return $stmt->get_result();
    }
    
    public function deleteItem($itemId, $sellerId) {
        $this->db->beginTransaction();
        
        try {
            // 1. Verify ownership
            $sql = "SELECT * FROM items WHERE id = ? AND seller_id = ? AND status = 'active'";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("ii", $itemId, $sellerId);
            $stmt->execute();
            
            if ($stmt->get_result()->num_rows == 0) {
                throw new Exception("Item not found or cannot be deleted");
            }
            
            // 2. Release collateral
            $this->depositManager->releaseCollateral($itemId);
            
            // 3. Update item status
            $sql = "UPDATE items SET status = 'removed' WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("i", $itemId);
            $stmt->execute();
            
            $this->db->commit();
            return true;
            
        } catch (Exception $e) {
            $this->db->rollback();
            error_log("Item deletion failed: " . $e->getMessage());
            throw $e;
        }
    }
    public function markItemSold($itemId) {
        $sql = "UPDATE items SET status = 'sold' WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $itemId);
        return $stmt->execute();
    }

    public function markItemAsSold($itemId) {
    $sql = "UPDATE items SET status = 'sold', sold_at = NOW() WHERE id = ? AND status != 'removed'";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("i", $itemId);
    
    if (!$stmt->execute()) {
        throw new Exception("Failed to mark item as sold: " . $this->conn->error);
    }
    return true;
}
}