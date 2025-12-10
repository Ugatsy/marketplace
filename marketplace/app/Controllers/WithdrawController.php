<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__) . '/Models/AuthManager.php';
require_once dirname(__DIR__) . '/Models/WalletManager.php';

class WithdrawController {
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
        
        // Get transaction history
        $transactionHistoryResult = $this->walletManager->getDepositHistory($userId);
        $withdrawals = [];
        
        if ($transactionHistoryResult && $transactionHistoryResult !== false) {
            // Filter withdrawal transactions and store in array
            while ($trans = $transactionHistoryResult->fetch_assoc()) {
                if ($trans['type'] == 'withdrawal') {
                    $withdrawals[] = $trans;
                }
            }
        }
        
        // Handle form submission
        $error = '';
        $success = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $amount = (float)$_POST['amount'];
                $withdrawalMethod = $_POST['withdrawal_method'] ?? 'bank_transfer';
                
                if ($amount < 10) {
                    throw new Exception("Minimum withdrawal is $10");
                }
                
                if ($amount > $availableDeposit) {
                    throw new Exception("Insufficient available balance for withdrawal.");
                }
                
                // Request withdrawal
                $this->walletManager->requestWithdrawal($userId, $amount);
                $success = 'Withdrawal request of $' . number_format($amount, 2) . ' submitted successfully!';
                
                // Refresh data after withdrawal request
                $availableDeposit = $this->walletManager->getAvailableCollateralForListing($userId);
                
                // Refresh withdrawal history
                $transactionHistoryResult = $this->walletManager->getDepositHistory($userId);
                $withdrawals = [];
                
                if ($transactionHistoryResult && $transactionHistoryResult !== false) {
                    while ($trans = $transactionHistoryResult->fetch_assoc()) {
                        if ($trans['type'] == 'withdrawal') {
                            $withdrawals[] = $trans;
                        }
                    }
                }
                
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
        
        // Set data for view
        $data = [
            'title' => 'Withdraw Funds - Secure Marketplace',
            'user' => $user,
            'availableDeposit' => $availableDeposit,
            'withdrawals' => $withdrawals,
            'error' => $error,
            'success' => $success
        ];
        
        extract($data);
        require_once dirname(__DIR__) . '/Views/wallet/withdraw.php';
    }
}
?>