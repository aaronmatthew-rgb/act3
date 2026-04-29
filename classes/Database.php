<?php
/**
 * Database.php
 * OOP Database Connection Class using Singleton Pattern
 * Smart Order Management System
 */
class Database {
    private static $instance = null;
    private $connection;

    // DB Config - change these for your host
     private $host     = 'sql211.infinityfree.com.com';  
    private $dbname   = 'if0_41715836_smart_oms';
    private $username = 'if0_41715836'; 
    private $password = 'aaronmatthew03';

    private function __construct() {
        try {
            $this->connection = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            die("<div style='font-family:monospace;padding:20px;background:#fee;border:1px solid red;margin:20px'>
                <strong>Database Connection Error:</strong><br>" . htmlspecialchars($e->getMessage()) . "
                <br><br>Please check your database credentials in <code>classes/Database.php</code>
                </div>");
        }
    }

    /**
     * Get singleton instance
     */
    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Get PDO connection
     */
    public function getConnection(): PDO {
        return $this->connection;
    }

    /**
     * Execute a query and return statement
     */
    public function query(string $sql, array $params = []): PDOStatement {
        $stmt = $this->connection->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Fetch all rows
     */
    public function fetchAll(string $sql, array $params = []): array {
        return $this->query($sql, $params)->fetchAll();
    }

    /**
     * Fetch single row
     */
    public function fetch(string $sql, array $params = []): ?array {
        $result = $this->query($sql, $params)->fetch();
        return $result ?: null;
    }

    /**
     * Get last inserted ID
     */
    public function lastInsertId(): string {
        return $this->connection->lastInsertId();
    }

    // Prevent cloning
    private function __clone() {}
}
