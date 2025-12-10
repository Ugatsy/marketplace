<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__) . '/Models/AuthManager.php';

class DisputeController {
    private $authManager;
    
    public function __construct() {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            header('Location: /marketplace/public/login');
            exit();
        }
        
        $this->authManager = new AuthManager();
    }
    
    public function index() {
        // Get current user data
        $user = $this->authManager->getUserData($_SESSION['user_id']);
        
        // Load the disputes view
        $title = 'Disputes';
        require_once dirname(__DIR__) . '/Views/disputes/index.php';
    }
}
?>