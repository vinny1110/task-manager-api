<?php
class Database {
    private $host = "127.0.0.1";
    private $db_name = "task_manager"; // your DB name
    private $username = "root";
    private $password = "";
    private $port = "3307";

    public $conn;

    public function connect() {
        $this->conn = null;

        try {
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->db_name};charset=utf8mb4";

            $this->conn = new PDO($dsn, $this->username, $this->password);

            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch(PDOException $e) {
            echo json_encode([
                "error" => "Database connection failed",
                "message" => $e->getMessage()
            ]);
            exit;
        }

        return $this->conn;
    }
}