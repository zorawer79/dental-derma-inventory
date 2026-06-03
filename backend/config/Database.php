<?php

class Database {
    // InfinityFree Database Credentials
    private $host = 'mysql.infinityfree.com';
    private $db_name = 'your_database_name'; // Change to your InfinityFree database
    private $user = 'your_database_user';     // Change to your InfinityFree user
    private $password = 'your_database_password'; // Change to your InfinityFree password
    private $port = 3306;
    
    private $conn;
    
    public function connect() {
        $this->conn = null;
        
        try {
            $this->conn = new mysqli($this->host, $this->user, $this->password, $this->db_name, $this->port);
            
            if ($this->conn->connect_error) {
                throw new Exception('Connection Error: ' . $this->conn->connect_error);
            }
            
            // Set charset to UTF-8
            $this->conn->set_charset('utf8');
            
            return $this->conn;
        } catch (Exception $e) {
            echo json_encode(['error' => $e->getMessage()]);
            exit;
        }
    }
    
    public function getConnection() {
        if ($this->conn === null) {
            return $this->connect();
        }
        return $this->conn;
    }
}
?>
