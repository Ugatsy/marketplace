<?php
require_once dirname(__DIR__, 2) . '/config/database.php';
class AuthManager {
    private $db;
    private $conn;
    
    public function __construct() {
        $this->db = Database::getInstance();
        $this->conn = $this->db->getConnection();
    }
    
    public function registerUser($username, $email, $password, $fullName) {
        if (empty($username) || empty($email) || empty($password)) {
            throw new Exception("All required fields must be filled.");
        }
        
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO users (username, email, password_hash, full_name) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssss", $username, $email, $passwordHash, $fullName);
        
        if ($stmt->execute()) {
            return $this->conn->insert_id;
        } else {
            if ($this->conn->errno == 1062) { // Duplicate entry error
                throw new Exception("Username or Email already exists.");
            }
            throw new Exception("Registration failed: " . $this->conn->error);
        }
    }
    
    public function loginUser($username, $password) {
        $sql = "SELECT id, password_hash, account_status, is_admin FROM users WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            if ($row['account_status'] != 'active') {
                 throw new Exception("Your account is {$row['account_status']}. Please contact support.");
            }
            
            if (password_verify($password, $row['password_hash'])) {
                // Update last_login
                $updateSql = "UPDATE users SET last_login = NOW() WHERE id = ?";
                $updateStmt = $this->conn->prepare($updateSql);
                $updateStmt->bind_param("i", $row['id']);
                $updateStmt->execute();
                
                return $row; // Return user array including is_admin status
            }
        }
        
        throw new Exception("Invalid username or password.");
    }
    
    public function getUserData($userId) {
        $sql = "SELECT id, username, email, full_name, is_admin,
                security_deposit as balance, trust_score, account_status,
                email_notifications, order_updates, marketing_emails,
                last_login, created_at 
                FROM users WHERE id = ?";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            return null;
        }
        
        $user = $result->fetch_assoc();
        
        // Set defaults if columns don't exist
        if (!isset($user['email_notifications'])) {
            $user['email_notifications'] = 1;
        }
        if (!isset($user['order_updates'])) {
            $user['order_updates'] = 1;
        }
        if (!isset($user['marketing_emails'])) {
            $user['marketing_emails'] = 0;
        }
        
        return $user;
    }

    public function isAdmin($userId) {
        $sql = "SELECT is_admin FROM users WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            return $row['is_admin'] == 1;
        }
        return false;
    }

    // NEW METHOD: Updates user's name and email
    public function updateProfile($userId, $fullName, $email) {
        // 1. Check if the new email is already in use by another user
        $checkSql = "SELECT id FROM users WHERE email = ? AND id != ?";
        $checkStmt = $this->conn->prepare($checkSql);
        $checkStmt->bind_param("si", $email, $userId);
        $checkStmt->execute();
        if ($checkStmt->get_result()->num_rows > 0) {
            throw new Exception("This email address is already in use by another account.");
        }
        
        // 2. Update the user's profile
        $sql = "UPDATE users SET full_name = ?, email = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssi", $fullName, $email, $userId);
        
        if (!$stmt->execute()) {
            throw new Exception("Profile update failed: " . $this->conn->error);
        }
        return true;
    }
    
    // NEW METHOD: Changes user's password
    public function changePassword($userId, $currentPassword, $newPassword) {
        // 1. Get current password hash
        $sql = "SELECT password_hash FROM users WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        
        if (!$user) {
            throw new Exception("User not found.");
        }
        
        // 2. Verify current password
        if (!password_verify($currentPassword, $user['password_hash'])) {
            throw new Exception("The current password you entered is incorrect.");
        }
        
        // 3. Update to new password
        $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $updateSql = "UPDATE users SET password_hash = ? WHERE id = ?";
        $updateStmt = $this->conn->prepare($updateSql);
        $updateStmt->bind_param("si", $newPasswordHash, $userId);
        
        if (!$updateStmt->execute()) {
            throw new Exception("Password change failed: " . $this->conn->error);
        }
        return true;
    }

    // NEW METHOD: Add notification columns if they don't exist
    public function ensureNotificationColumns() {
        // Check if columns exist, add them if not
        $columns = ['email_notifications', 'order_updates', 'marketing_emails'];
        
        foreach ($columns as $column) {
            $checkSql = "SHOW COLUMNS FROM users LIKE '$column'";
            $result = $this->conn->query($checkSql);
            
            if ($result->num_rows == 0) {
                $alterSql = "ALTER TABLE users ADD $column TINYINT(1) DEFAULT 1";
                $this->conn->query($alterSql);
            }
        }
    }

    public function updateNotifications($userId, $emailNotifications, $orderUpdates, $marketingEmails) {
        try {
            // First, check if columns exist and add them if not
            $columns = ['email_notifications', 'order_updates', 'marketing_emails'];
            
            foreach ($columns as $column) {
                $checkSql = "SHOW COLUMNS FROM users LIKE '$column'";
                $result = $this->conn->query($checkSql);
                
                if ($result->num_rows == 0) {
                    $alterSql = "ALTER TABLE users ADD $column TINYINT(1) DEFAULT 1";
                    $this->conn->query($alterSql);
                }
            }
            
            // Update the notification preferences
            $sql = "UPDATE users SET 
                    email_notifications = ?, 
                    order_updates = ?, 
                    marketing_emails = ? 
                    WHERE id = ?";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("iiii", $emailNotifications, $orderUpdates, $marketingEmails, $userId);
            
            if (!$stmt->execute()) {
                throw new Exception("Notification update failed: " . $this->conn->error);
            }
            
            return true;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
}