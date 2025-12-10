<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__) . '/Models/OrderManager.php';
require_once dirname(__DIR__) . '/Models/AuthManager.php';

class OrderController {
    private $orderManager;
    private $authManager;
    
    public function __construct() {
    
        if (!isset($_SESSION['user_id'])) {
            header('Location: /marketplace/public/login');
            exit();
        }
        
        $this->orderManager = new OrderManager();
        $this->authManager = new AuthManager();
    }
    
    public function myPurchases() {
        $userId = $_SESSION['user_id'];
        $orders = $this->orderManager->getUserPurchases($userId);
        
        $title = 'My Purchases';
        require_once dirname(__DIR__) . '/Views/orders/my_purchases.php';
    }
    
    public function mySales() {
        $userId = $_SESSION['user_id'];
        $orders = $this->orderManager->getUserSales($userId);
        
        $title = 'My Sales';
        require_once dirname(__DIR__) . '/Views/orders/my_sales.php';
    }
}
?>