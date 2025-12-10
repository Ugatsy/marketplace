<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__) . '/Models/OrderManager.php';
require_once dirname(__DIR__) . '/Models/AuthManager.php';
require_once dirname(__DIR__) . '/Models/ItemManager.php';

class PurchaseController {
    private $orderManager;
    private $authManager;
    private $itemManager;
    
    public function __construct() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: /marketplace/public/login');
            exit();
        }
        
        $this->orderManager = new OrderManager();
        $this->authManager = new AuthManager();
        $this->itemManager = new ItemManager();
    }
    
    public function index() {
        $userId = $_SESSION['user_id'];
        $user = $this->authManager->getUserData($userId);
        
        // Get user's purchases
        $purchasesResult = $this->orderManager->getUserPurchases($userId);
        $purchases = [];
        if ($purchasesResult) {
            while ($row = $purchasesResult->fetch_assoc()) {
                $purchases[] = $row;
            }
        }
        
        // Handle actions
        $error = '';
        $success = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';
            $orderId = (int)($_POST['order_id'] ?? 0);
            
            try {
                switch ($action) {
                    case 'confirm_delivery':
                        $this->confirmDelivery($orderId, $userId);
                        $success = 'Delivery confirmed! Transaction completed.';
                        break;
                        
                    case 'report_seller_inactivity':
                        $this->orderManager->reportSellerInactivity($orderId, $userId);
                        $success = 'Seller inactivity reported. Admin will review.';
                        break;
                        
                    default:
                        throw new Exception("Invalid action.");
                }
                
                // Refresh purchases list
                $purchasesResult = $this->orderManager->getUserPurchases($userId);
                $purchases = [];
                if ($purchasesResult) {
                    while ($row = $purchasesResult->fetch_assoc()) {
                        $purchases[] = $row;
                    }
                }
                
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
        
        $data = [
            'title' => 'My Purchases - Secure Marketplace',
            'user' => $user,
            'purchases' => $purchases,
            'error' => $error,
            'success' => $success
        ];
        
        extract($data);
        require_once dirname(__DIR__) . '/Views/purchases/index.php';
    }
    
    public function buy() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /marketplace/public/marketplace');
            exit();
        }
        
        $userId = $_SESSION['user_id'];
        $itemId = (int)$_POST['item_id'];
        
        try {
            $orderId = $this->orderManager->createOrder($itemId, $userId);
            $_SESSION['success'] = 'Purchase successful! Order #' . $orderId . ' created.';
            header('Location: /marketplace/public/my-purchases');
            exit();
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /marketplace/public/marketplace');
            exit();
        }
    }
    
    private function confirmDelivery($orderId, $userId) {
        // Verify ownership
        $purchasesResult = $this->orderManager->getUserPurchases($userId);
        $canConfirm = false;
        
        if ($purchasesResult) {
            while ($row = $purchasesResult->fetch_assoc()) {
                if ($row['id'] == $orderId && $row['status'] == 'pending') {
                    $canConfirm = true;
                    break;
                }
            }
        }
        
        if (!$canConfirm) {
            throw new Exception("Cannot confirm delivery for this order.");
        }
        
        // Update order status
        $this->orderManager->confirmDelivery($orderId, $userId);
    }
}
?>