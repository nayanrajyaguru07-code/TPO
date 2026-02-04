<?php
require_once __DIR__ . '/../core/ErrorHandler.php';

class Database {
    private $host = 'localhost';
    private $port = 5050; // 👈 IMPORTANT
    private $db_name = 'pms_db';
    private $username = 'root';
    private $password = '';
    public $conn;

    public function connect() {
        $this->conn = null;

        try {
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->db_name};charset=utf8mb4";

            $this->conn = new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);

        } catch (PDOException $e) {
            header('Content-Type: application/json');
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Database Connection Error',
                'error' => $e->getMessage()
            ]);
            exit;
        }

        return $this->conn;
    }
}
