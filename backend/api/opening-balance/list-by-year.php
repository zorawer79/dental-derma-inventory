<?php
require_once '../../config/CORS.php';
require_once '../../config/Database.php';
require_once '../../config/JWT.php';

$method = $_SERVER['REQUEST_METHOD'];
$database = new Database();
$conn = $database->connect();

if ($method === 'GET') {
    JWT::verify();
    
    $fiscal_year = isset($_GET['year']) ? intval($_GET['year']) : date('Y');
    
    $query = "SELECT ob.*, i.name as item_name, u.name as created_by_name 
              FROM opening_balances ob 
              JOIN items i ON ob.item_id = i.id 
              JOIN users u ON ob.created_by = u.id 
              WHERE ob.fiscal_year = $fiscal_year 
              ORDER BY ob.created_at DESC";
    
    $result = $conn->query($query);
    
    $balances = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $balances[] = $row;
        }
    }
    
    echo json_encode($balances);
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}

$conn->close();
?>
