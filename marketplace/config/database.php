<?php
class Database {
    private static $instance = null;
    private $conn;
    
    // Configuration
    private $host = 'localhost';
    private $user = 'root';
    private $pass = '';
    private $dbname = 'marketplace';
    private $port = 3306;
    
    private function __construct() {
        try {
            // Establish the connection
            $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname, $this->port);
            
            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }
            
            $this->conn->set_charset("utf8mb4");
            
        } catch (Exception $e) {
            error_log("Database Error: " . $e->getMessage());
            die("Database connection error. Please try again later.");
        }
    }
    
    public static function getInstance() {
        if (self::$instance == null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->conn;
    }
    
    public function beginTransaction() {
        return $this->conn->begin_transaction();
    }
    
    public function commit() {
        return $this->conn->commit();
    }
    
    public function rollback() {
        return $this->conn->rollback();
    }
}