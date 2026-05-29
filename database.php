<?php
class Database {
    private $host = "localhost";
    private $db_name = "rico_api_db";
    private $username = "root";
    private $password = "";
    private $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("CREATE DATABASE IF NOT EXISTS `$this->db_name` CHARACTER SET utf8 COLLATE utf8_general_ci");
            $this->conn->exec("USE `$this->db_name`");

            $this->conn->exec("CREATE TABLE IF NOT EXISTS students (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                email VARCHAR(100) NOT NULL UNIQUE,
                phone VARCHAR(20) NOT NULL,
                course VARCHAR(100) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )");

            $check = $this->conn->query("SELECT COUNT(*) as c FROM students")->fetch(PDO::FETCH_ASSOC);
            if ($check["c"] == 0) {
                $this->conn->exec("INSERT INTO students (name, email, phone, course) VALUES
                    ('Juan Dela Cruz', 'juan@example.com', '09171234567', 'Computer Science'),
                    ('Maria Santos', 'maria@example.com', '09179876543', 'Information Technology'),
                    ('Pedro Reyes', 'pedro@example.com', '09175678901', 'Computer Engineering')
                ");
            }

            $this->conn->exec("set names utf8");
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(["message" => "Database connection error: " . $e->getMessage()]);
            exit;
        }
        return $this->conn;
    }
}
