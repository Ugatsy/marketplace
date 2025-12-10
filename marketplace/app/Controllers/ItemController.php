<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__) . '/Models/ItemManager.php';
require_once dirname(__DIR__) . '/Models/AuthManager.php';
require_once dirname(__DIR__) . '/Models/WalletManager.php';

class ItemController {
    private $itemManager;
    private $authManager;
    private $walletManager;
    
    public function __construct() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: /marketplace/public/login');
            exit();
        }
        
        $this->itemManager = new ItemManager();
        $this->authManager = new AuthManager();
        $this->walletManager = new WalletManager();
    }
    
    public function index() {
        // Get all active items for marketplace
        $filters = [];
        if (isset($_GET['search'])) {
            $filters['search'] = $_GET['search'];
        }
        if (isset($_GET['category'])) {
            $filters['category'] = $_GET['category'];
        }
        
        $itemsResult = $this->itemManager->getActiveItems($filters);
        $items = [];
        if ($itemsResult) {
            while ($row = $itemsResult->fetch_assoc()) {
                $items[] = $row;
            }
        }
        
        // Load view
        $title = 'Marketplace';
        require_once dirname(__DIR__) . '/Views/marketplace/index.php';
    }
    
    public function myListings() {
        $userId = $_SESSION['user_id'];
        $user = $this->authManager->getUserData($userId);
        
        // Get user's items
        $itemsResult = $this->itemManager->getUserItems($userId);
        $items = [];
        if ($itemsResult) {
            while ($row = $itemsResult->fetch_assoc()) {
                $items[] = $row;
            }
        }
        
        // Handle item deletion
        $error = '';
        $success = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_item'])) {
            try {
                $itemId = (int)$_POST['item_id'];
                $this->itemManager->deleteItem($itemId, $userId);
                $success = 'Item removed successfully! Collateral has been released.';
                
                // Refresh items list
                $itemsResult = $this->itemManager->getUserItems($userId);
                $items = [];
                if ($itemsResult) {
                    while ($row = $itemsResult->fetch_assoc()) {
                        $items[] = $row;
                    }
                }
                
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
        
        $data = [
            'title' => 'My Listings - Secure Marketplace',
            'user' => $user,
            'items' => $items,
            'error' => $error,
            'success' => $success
        ];
        
        extract($data);
        require_once dirname(__DIR__) . '/Views/items/my_listings.php';
    }
    
    public function create() {
        $userId = $_SESSION['user_id'];
        $user = $this->authManager->getUserData($userId);
        
        // Get available balance for collateral
        $availableDeposit = $this->walletManager->getAvailableCollateralForListing($userId);
        
        // Handle form submission
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $title = trim($_POST['title']);
                $description = trim($_POST['description']);
                $price = (float)$_POST['price'];
                $category = $_POST['category'] ?? null;
                
                // Validate input
                if (empty($title) || empty($description) || $price <= 0) {
                    throw new Exception("Please fill in all required fields with valid data.");
                }
                
                // Create the listing
                $itemId = $this->itemManager->createListing($userId, $title, $description, $price, $category);
                
                // Redirect to my listings with success message
                $_SESSION['success'] = 'Item listed successfully!';
                header('Location: /marketplace/public/my-listings');
                exit();
                
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
        
        $data = [
            'title' => 'List New Item - Secure Marketplace',
            'user' => $user,
            'availableDeposit' => $availableDeposit,
            'error' => $error,
            'formData' => $_POST ?? []
        ];
        
        extract($data);
        require_once dirname(__DIR__) . '/Views/items/create.php';
    }
}
?>