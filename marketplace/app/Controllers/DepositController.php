<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__) . '/Models/AuthManager.php';
require_once dirname(__DIR__) . '/Models/WalletManager.php';

class DepositController {
    private $authManager;
    private $walletManager;
    
    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /marketplace/public/login');
            exit();
        }
        
        $this->authManager = new AuthManager();
        $this->walletManager = new WalletManager();
    }
    
    public function index() {
        $userId = $_SESSION['user_id'];
        $user = $this->authManager->getUserData($userId);
        
        // Get available balance (for withdrawal/collateral)
        $availableDeposit = $this->walletManager->getAvailableCollateralForListing($userId);
        
        // Get deposit history
        $depositHistoryResult = $this->walletManager->getDepositHistory($userId);
        $depositHistoryRows = 0;
        $depositHistory = [];
        
        if ($depositHistoryResult && $depositHistoryResult !== false) {
            $depositHistoryRows = $depositHistoryResult->num_rows;
            // Store results in array for multiple use
            while ($row = $depositHistoryResult->fetch_assoc()) {
                $depositHistory[] = $row;
            }
        }
        
        // Handle form submission
        $error = '';
        $success = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $amount = (float)$_POST['amount'];
                $paymentMethod = $_POST['payment_method'] ?? 'manual';
                
                if ($amount < 10) {
                    throw new Exception("Minimum deposit is $10");
                }
                
                // Add deposit to user's wallet
                $this->walletManager->addDeposit($userId, $amount, $paymentMethod);
                $success = 'Deposit of $' . number_format($amount, 2) . ' added successfully!';
                
                // Refresh data after deposit
                $availableDeposit = $this->walletManager->getAvailableCollateralForListing($userId);
                $depositHistoryResult = $this->walletManager->getDepositHistory($userId);
                $depositHistory = [];
                $depositHistoryRows = 0;
                
                if ($depositHistoryResult && $depositHistoryResult !== false) {
                    $depositHistoryRows = $depositHistoryResult->num_rows;
                    while ($row = $depositHistoryResult->fetch_assoc()) {
                        $depositHistory[] = $row;
                    }
                }
                
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
        
        // Set data for view
        $data = [
            'title' => 'Add Deposit - Secure Marketplace',
            'user' => $user,
            'availableDeposit' => $availableDeposit,
            'depositHistory' => $depositHistory,
            'depositHistoryRows' => $depositHistoryRows,
            'error' => $error,
            'success' => $success
        ];
        
        extract($data);
        require_once dirname(__DIR__) . '/Views/wallet/deposit.php';
    }
}
?>