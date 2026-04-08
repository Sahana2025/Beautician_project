<?php
require_once 'config.php';
class Database {
    private static $instance = null;
    private $pdo;
    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,      // Critical for performance
                PDO::ATTR_PERSISTENT => true,             // Reuse connections
                PDO::ATTR_STRINGIFY_FETCHES => false,     // Keep native types
                PDO::ATTR_TIMEOUT => 5,                   // 5 second timeout
                PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => false, // Faster for multiple requests
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4",
                PDO::MYSQL_ATTR_COMPRESS => true,         // Compress data
                PDO::MYSQL_ATTR_DIRECT_QUERY => false,
                PDO::MYSQL_ATTR_FOUND_ROWS => true,
                PDO::MYSQL_ATTR_IGNORE_SPACE => false,
            ]);
            // Additional performance settings
            $this->pdo->exec("SET SESSION wait_timeout=300");
            $this->pdo->exec("SET SESSION interactive_timeout=300");
            
        } catch (PDOException $e) {
            // Log error instead of showing to user in production
            error_log("Database Connection Error: " . $e->getMessage());
            throw new Exception("Database connection failed. Please try again later.");
        }
    }
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }
    public function getConnection() {
        return $this->pdo;
    }
    // Fast query methods
    public function fetchAll($sql, $params = []) {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Query Error: " . $e->getMessage() . " - SQL: " . $sql);
            throw $e;
        }
    }
    public function fetchOne($sql, $params = []) {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Query Error: " . $e->getMessage() . " - SQL: " . $sql);
            throw $e;
        }
    }
    public function rowcount($sql, $params = []) {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->rowCount();
        } catch (PDOException $e) {
            error_log("Query Error: " . $e->getMessage() . " - SQL: " . $sql);
            throw $e;
        }
    }
    public function query($sql, $params = []) {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return 1;
        } catch (PDOException $e) {
            error_log("Query Error: " . $e->getMessage() . " - SQL: " . $sql);
            throw $e;
        }
    }
    // Get last insert ID
    public function lastInsertId() {
        return $this->pdo->lastInsertId();
    }
}
?>
