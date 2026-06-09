<?php
/**
 * Database Class - PDO-based Database Connection
 * Handles all database operations with prepared statements
 */

class Database {
    private $pdo;
    private $stmt;
    private $connection_error = null;

    public function __construct() {
        $this->connect();
    }

    /**
     * Establish PDO connection to database
     */
    public function connect() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            $this->connection_error = $e->getMessage();
            if (APP_DEBUG) {
                die("Database Connection Error: " . $e->getMessage());
            } else {
                die("Database connection failed. Please try again later.");
            }
        }
    }

    /**
     * Execute a prepared statement
     * @param string $sql SQL query with placeholders
     * @param array $params Parameters to bind
     * @return bool Success status
     */
    public function query($sql, $params = []) {
        try {
            $this->stmt = $this->pdo->prepare($sql);
            return $this->stmt->execute($params);
        } catch (PDOException $e) {
            if (APP_DEBUG) {
                die("Query Error: " . $e->getMessage());
            }
            return false;
        }
    }

    /**
     * Get single record from query result
     * @return array|null Record or null if not found
     */
    public function fetch() {
        return $this->stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Get all records from query result
     * @return array Array of records
     */
    public function fetchAll() {
        return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get last inserted ID
     * @return string Last insert ID
     */
    public function lastInsertId() {
        return $this->pdo->lastInsertId();
    }

    /**
     * Get row count from last query
     * @return int Number of affected rows
     */
    public function rowCount() {
        return $this->stmt->rowCount();
    }

    /**
     * Begin a transaction
     */
    public function beginTransaction() {
        return $this->pdo->beginTransaction();
    }

    /**
     * Commit a transaction
     */
    public function commit() {
        return $this->pdo->commit();
    }

    /**
     * Rollback a transaction
     */
    public function rollBack() {
        return $this->pdo->rollBack();
    }

    /**
     * Get connection error
     */
    public function getConnectionError() {
        return $this->connection_error;
    }

    /**
     * Close connection
     */
    public function closeConnection() {
        $this->pdo = null;
    }
}
?>
