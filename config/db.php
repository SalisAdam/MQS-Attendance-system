<?php
/**
 * Database Configuration
 * MQS-ATT: Primary School Attendance Management System
 */

// Detect base path dynamically (works on both XAMPP and InfinityFree)
if (!defined('BASE_PATH')) {
    $scriptPath = $_SERVER['SCRIPT_NAME'] ?? '/';
    
    // Get the base directory (remove script name)
    $detectedBase = dirname($scriptPath);
    
    // If we're inside admin/ or teacher/ folder, go up one level
    $pathParts = explode('/', trim($scriptPath, '/'));
    if (count($pathParts) > 1 && in_array($pathParts[1], ['admin', 'teacher', 'config', 'includes', 'assets'])) {
        $detectedBase = '/' . $pathParts[0];
    }
    
    // Handle root case
    if ($detectedBase === '/' || $detectedBase === '.' || $detectedBase === '\\' || $detectedBase === '') {
        $detectedBase = '';
    }

    define('BASE_PATH', $detectedBase);
}

class Database {
    private $host = 'localhost';
    private $db_name = 'mqs_att';
    private $username = 'root';
    private $password = '';
    private $conn;

    private static $instance = null;

    private function __construct() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
        } catch (PDOException $e) {
            error_log("Database Connection Error: " . $e->getMessage());
            throw new Exception("Database connection failed. Please contact administrator.");
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->conn;
    }

    public function query($sql, $params = []) {
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            error_log("Query Error: " . $e->getMessage());
            throw new Exception("Database query failed.");
        }
    }

    public function fetchOne($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetch();
    }

    public function fetchAll($sql, $params = []) {
        $stmt = $this->query($sql, $params);
        return $stmt->fetchAll();
    }

    public function lastInsertId() {
        return $this->conn->lastInsertId();
    }

    public function beginTransaction() {
        return $this->conn->beginTransaction();
    }

    public function commit() {
        return $this->conn->commit();
    }

    public function rollBack() {
        return $this->conn->rollBack();
    }

    private function __clone() {}

    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}

function getDB() {
    return Database::getInstance()->getConnection();
}