<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__) . '/Models/AuthManager.php';

class AdminController {
    private $authManager;
    
    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /marketplace/public/login');
            exit();
        }
        
        $this->authManager = new AuthManager();
        $user = $this->authManager->getUserData($_SESSION['user_id']);
        
        // Check if user is admin
        if (!$user['is_admin']) {
            header('Location: /marketplace/public/dashboard');
            exit();
        }
    }
    
    public function index() {
        $title = 'Admin Dashboard';
        require_once dirname(__DIR__) . '/Views/admin/index.php';
    }
}
?>