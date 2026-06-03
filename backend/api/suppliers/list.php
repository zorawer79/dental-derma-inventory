<?php
require_once '../../config/CORS.php';
require_once '../../config/Database.php';
require_once '../../config/JWT.php';

$method = $_SERVER['REQUEST_METHOD'];
$database = new Database();
$conn = $database->connect();

if ($method === 'GET') {
    JWT::verify();
    
    $query = "SELECT * FROM suppliers WHERE is_active = 1 ORDER BY name ASC";
    $result = $conn->query($query);
    
    $suppliers = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $suppliers[] = $row;
        }
    }
    
    echo json_encode($suppliers);
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}

$conn->close();
?>
