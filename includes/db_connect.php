<?php
// includes/db_connect.php
require_once 'config.php';

class Database {
    private static $instance = null;
    private $conn = null;
    private static $connectionCount = 0;
    
    private function __construct() {
        $this->establishConnection();
    }
    
    private function establishConnection() {
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($this->conn->connect_error) {
            error_log("[DB ERROR] Connection failed: " . $this->conn->connect_error);
            throw new RuntimeException("Database connection error");
        }
        
        $this->conn->set_charset("utf8mb4");
        $this->conn->query("SET time_zone = '+3:00'");
        self::$connectionCount++;
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        // If connection doesn't exist or is closed
        if ($this->conn === null || !$this->conn->ping()) {
            if ($this->conn !== null) {
                @$this->conn->close(); // Silently attempt to close
            }
            $this->establishConnection();
        }
        return $this->conn;
    }
    
    public function sanitize($data) {
        if (is_array($data)) {
            return array_map([$this, 'sanitize'], $data);
        }
        
        $conn = $this->getConnection();
        return $conn->real_escape_string(
            htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8')
        );
    }
    
    private function __clone() {}
    
    public function __destruct() {
        // Only close connection if we're the last reference
        if (--self::$connectionCount <= 0 && $this->conn !== null) {
            try {
                if ($this->conn->ping()) {
                    $this->conn->close();
                }
            } catch (Exception $e) {
                // Ignore any errors during closure
            }
            $this->conn = null;
        }
    }
}

function db() {
    return Database::getInstance()->getConnection();
}