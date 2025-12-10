<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__) . '/Models/AuthManager.php';

class SettingsController {
    private $authManager;
    
    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /marketplace/public/login');
            exit();
        }
        
        $this->authManager = new AuthManager();
        $this->handleFormSubmissions();
    }
    
    private function handleFormSubmissions() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Profile Update
                if (isset($_POST['update_profile'])) {
                    $fullName = trim($_POST['fullName']);
                    $email = trim($_POST['email']);
                    
                    // Basic validation
                    if (empty($fullName) || empty($email)) {
                        throw new Exception("All fields are required.");
                    }
                    
                    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        throw new Exception("Invalid email format.");
                    }
                    
                    if (strlen($fullName) < 2) {
                        throw new Exception("Full name must be at least 2 characters.");
                    }
                    
                    // Update profile using AuthManager method
                    $this->authManager->updateProfile($_SESSION['user_id'], $fullName, $email);
                    
                    // Update session data
                    $_SESSION['user_email'] = $email;
                    
                    $_SESSION['success_message'] = "Profile updated successfully!";
                    header('Location: /marketplace/public/settings');
                    exit();
                }
                
                // Password Change
                if (isset($_POST['change_password'])) {
                    $currentPassword = $_POST['currentPassword'];
                    $newPassword = $_POST['newPassword'];
                    $confirmPassword = $_POST['confirmPassword'];
                    
                    // Validation
                    if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
                        throw new Exception("All password fields are required.");
                    }
                    
                    if ($newPassword !== $confirmPassword) {
                        throw new Exception("New passwords do not match.");
                    }
                    
                    if (strlen($newPassword) < 6) {
                        throw new Exception("Password must be at least 6 characters.");
                    }
                    
                    // Change password using AuthManager method
                    $this->authManager->changePassword($_SESSION['user_id'], $currentPassword, $newPassword);
                    
                    $_SESSION['success_message'] = "Password changed successfully!";
                    header('Location: /marketplace/public/settings');
                    exit();
                }
                
                // Notification Updates - use AuthManager method
                if (isset($_POST['update_notifications'])) {
                    $emailNotifications = isset($_POST['email_notifications']) ? 1 : 0;
                    $orderUpdates = isset($_POST['order_updates']) ? 1 : 0;
                    $marketingEmails = isset($_POST['marketing_emails']) ? 1 : 0;
                    
                    // Use the AuthManager's updateNotifications method
                    $this->authManager->updateNotifications($_SESSION['user_id'], $emailNotifications, $orderUpdates, $marketingEmails);
                    
                    $_SESSION['success_message'] = "Notification preferences updated!";
                    header('Location: /marketplace/public/settings');
                    exit();
                }
                
                // Delete Account
                if (isset($_POST['delete_account'])) {
                    throw new Exception("Account deletion feature is coming soon. Contact admin for assistance.");
                }
                
                // Deactivate Account
                if (isset($_POST['deactivate_account'])) {
                    throw new Exception("Account deactivation feature is coming soon.");
                }
                
            } catch (Exception $e) {
                $_SESSION['error_message'] = $e->getMessage();
                header('Location: /marketplace/public/settings');
                exit();
            }
        }
    }
    
    public function index() {
        $user = $this->authManager->getUserData($_SESSION['user_id']);
        $title = 'Settings';
        require_once dirname(__DIR__) . '/Views/settings/index.php';
    }
}
?>