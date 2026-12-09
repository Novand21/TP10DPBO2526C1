<?php

// Handles the PDO MySQL database connection using a singleton-like pattern per instance
class Database
{
    private string $host = 'localhost';
    private string $dbName = 'db_pokemon';
    private string $username = 'root';
    private string $password = '';
    private ?PDO $conn = null;

    // Creates (if not already open) and returns the active PDO connection
    public function getConnection(): PDO
    {
        if ($this->conn === null) {
            try {
                $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset=utf8mb4";
                $this->conn = new PDO($dsn, $this->username, $this->password, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]);
            } catch (PDOException $e) {
                die("Database connection failed: " . $e->getMessage());
            }
        }
        return $this->conn;
    }
}