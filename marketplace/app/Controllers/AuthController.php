<?php
// Load required files
require_once dirname(__DIR__, 2) . '/config/database.php';
require_once dirname(__DIR__) . '/Models/AuthManager.php';

class AuthController {
    private $authManager;
    
    public function __construct() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
        $this->authManager = new AuthManager();
    }
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $usernameOrEmail = trim($_POST['username_or_email']);
            $password = $_POST['password'];
            
            try {
                $user = $this->authManager->loginUser($usernameOrEmail, $password);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['is_admin'] = $user['is_admin'];
                $_SESSION['username'] = $user['username'];
                
                header('Location: /marketplace/public/dashboard');
                exit();
            } catch (Exception $e) {
                $error = $e->getMessage();
                $this->loadView('auth/login', ['error' => $error]);
            }
        } else {
            // Check if already logged in
            if (isset($_SESSION['user_id'])) {
                header('Location: /marketplace/public/dashboard');
                exit();
            }
            $this->loadView('auth/login');
        }
    }
    
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = trim($_POST['username']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            $fullName = trim($_POST['full_name']);
            
            try {
                $userId = $this->authManager->registerUser($username, $email, $password, $fullName);
                
                // Auto-login after registration
                $user = $this->authManager->getUserData($userId);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['is_admin'] = $user['is_admin'];
                $_SESSION['username'] = $user['username'];
                
                header('Location: /marketplace/public/dashboard');
                exit();
            } catch (Exception $e) {
                $error = $e->getMessage();
                $this->loadView('auth/register', ['error' => $error]);
            }
        } else {
            $this->loadView('auth/register');
        }
    }
    
    public function logout() {
        session_start();
        session_destroy();
        header('Location: /marketplace/public/login');
        exit();
    }
    
    private function loadView($view, $data = []) {
        extract($data);
        require_once dirname(__DIR__) . "/Views/$view.php";
    }
}
?>