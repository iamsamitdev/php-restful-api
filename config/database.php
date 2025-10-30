<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'rest_api_db';
    private $username = 'root';
    private $password = '';
    private $charset = 'utf8mb4';
    
    private $conn = null;
    
    /**
     * เชื่อมต่อฐานข้อมูล
     */
    public function connect() {
        if ($this->conn === null) {
            try {
                $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset={$this->charset}";
                
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ];
                
                $this->conn = new PDO($dsn, $this->username, $this->password, $options);
                
            } catch(PDOException $e) {
                echo 'Connection Error: ' . $e->getMessage();
                exit;
            }
        }
        
        return $this->conn;
    }
    
    /**
     * ปิดการเชื่อมต่อ
     */
    public function disconnect() {
        $this->conn = null;
    }
}

// ทดสอบการเชื่อมต่อฐานข้อมูล
// $database = new Database();
// $db = $database->connect();

// อ่านข้อมูลตัวอย่าง
// $query = 'SELECT * FROM products';
// $stmt = $db->prepare($query);
// $stmt->execute();
// $results = $stmt->fetchAll();

// แสดงผลข้อมูลตัวอย่าง
// echo json_encode($results);

// ปิดการเชื่อมต่อ
// $database->disconnect();