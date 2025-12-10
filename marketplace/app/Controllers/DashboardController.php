<?php
// app/Controllers/DashboardController.php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__) . '/Models/AuthManager.php';
require_once dirname(__DIR__) . '/Models/WalletManager.php';
require_once dirname(__DIR__) . '/Models/ItemManager.php';
require_once dirname(__DIR__) . '/Models/OrderManager.php';

class DashboardController {
    private $authManager;
    private $walletManager;
    private $itemManager;
    private $orderManager;
    
    public function __construct() {
        // Session is already started in index.php
        
        if (!isset($_SESSION['user_id'])) {
            header('Location: /marketplace/public/login');
            exit();
        }
        
        $this->authManager = new AuthManager();
        $this->walletManager = new WalletManager();
        $this->itemManager = new ItemManager();
        $this->orderManager = new OrderManager();
    }
    
    public function index() {
        $userId = $_SESSION['user_id'];
        
        try {
            // Get user data
            $user = $this->authManager->getUserData($userId);
            $availableDeposit = $this->walletManager->getAvailableCollateralForListing($userId);
            
            // Active items count
            $itemsResult = $this->itemManager->getUserItems($userId);
            $itemsCount = $itemsResult->num_rows;
            
            // Pending orders
            $ordersResult = $this->orderManager->getUserOrders($userId);
            $orders = [];
            $pendingCount = 0;
            while ($order = $ordersResult->fetch_assoc()) {
                $orders[] = $order;
                if ($order['status'] == 'pending') {
                    $pendingCount++;
                }
            }
            
            // Set data for the view
            $data = [
                'title' => 'Dashboard - Secure Marketplace',
                'user' => $user,
                'availableDeposit' => $availableDeposit,
                'itemsCount' => $itemsCount,
                'pendingCount' => $pendingCount,
                'orders' => $orders
            ];
            
            // Extract variables and load view
            extract($data);
            
            // Load the dashboard view
            require_once dirname(__DIR__) . '/Views/dashboard/index.php';
            
        } catch (Exception $e) {
            // Handle errors gracefully
            echo "<h1>Error Loading Dashboard</h1>";
            echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
            echo "<p>File: " . $e->getFile() . " Line: " . $e->getLine() . "</p>";
            error_log("Dashboard error: " . $e->getMessage());
        }
    }
}
?>