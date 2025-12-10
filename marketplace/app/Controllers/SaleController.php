<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__) . '/Models/OrderManager.php';
require_once dirname(__DIR__) . '/Models/AuthManager.php';

class SaleController {
    private $orderManager;
    private $authManager;
    
    public function __construct() {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: /marketplace/public/login');
            exit();
        }
        
        $this->orderManager = new OrderManager();
        $this->authManager = new AuthManager();
    }
    
    public function index() {
        $userId = $_SESSION['user_id'];
        $user = $this->authManager->getUserData($userId);
        
        // Get user's sales
        $salesResult = $this->orderManager->getUserSales($userId);
        $sales = [];
        if ($salesResult) {
            while ($row = $salesResult->fetch_assoc()) {
                $sales[] = $row;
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
                    case 'report_buyer_inactivity':
                        $this->orderManager->reportBuyerInactivity($orderId, $userId);
                        $success = 'Buyer inactivity reported. Admin will review.';
                        break;
                        
                    case 'upload_proof':
                        $this->uploadProof($orderId, $userId);
                        $success = 'Proof of delivery uploaded successfully.';
                        break;
                        
                    default:
                        throw new Exception("Invalid action.");
                }
                
                // Refresh sales list
                $salesResult = $this->orderManager->getUserSales($userId);
                $sales = [];
                if ($salesResult) {
                    while ($row = $salesResult->fetch_assoc()) {
                        $sales[] = $row;
                    }
                }
                
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
        
        $data = [
            'title' => 'My Sales - Secure Marketplace',
            'user' => $user,
            'sales' => $sales,
            'error' => $error,
            'success' => $success
        ];
        
        extract($data);
        require_once dirname(__DIR__) . '/Views/sales/index.php';
    }
    
    private function uploadProof($orderId, $userId) {
        // Verify ownership
        $salesResult = $this->orderManager->getUserSales($userId);
        $canUpload = false;
        
        if ($salesResult) {
            while ($row = $salesResult->fetch_assoc()) {
                if ($row['id'] == $orderId && $row['status'] == 'pending') {
                    $canUpload = true;
                    break;
                }
            }
        }
        
        if (!$canUpload) {
            throw new Exception("Cannot upload proof for this order.");
        }
        
        // Handle file upload
        if (isset($_FILES['proof_file']) && $_FILES['proof_file']['error'] === UPLOAD_ERR_OK) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'application/pdf'];
            $fileType = mime_content_type($_FILES['proof_file']['tmp_name']);
            
            if (!in_array($fileType, $allowedTypes)) {
                throw new Exception("Invalid file type. Only JPEG, PNG, and PDF files are allowed.");
            }
            
            $maxSize = 5 * 1024 * 1024; // 5MB
            if ($_FILES['proof_file']['size'] > $maxSize) {
                throw new Exception("File size too large. Maximum size is 5MB.");
            }
            
            // Create uploads directory if it doesn't exist
            $uploadDir = dirname(__DIR__, 2) . '/public/uploads/proofs/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            // Generate unique filename
            $extension = pathinfo($_FILES['proof_file']['name'], PATHINFO_EXTENSION);
            $filename = 'proof_' . $orderId . '_' . time() . '.' . $extension;
            $filepath = $uploadDir . $filename;
            
            if (move_uploaded_file($_FILES['proof_file']['tmp_name'], $filepath)) {
                $this->orderManager->saveProofFile($orderId, $filename);
            } else {
                throw new Exception("Failed to upload file.");
            }
        } else {
            throw new Exception("Please select a valid file.");
        }
    }
}
?>