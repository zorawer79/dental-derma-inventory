<?php
require_once '../../config/CORS.php';
require_once '../../config/Database.php';
require_once '../../config/JWT.php';

$method = $_SERVER['REQUEST_METHOD'];
$database = new Database();
$conn = $database->connect();

if ($method === 'GET') {
    JWT::verify();
    
    $date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
    $next_date = date('Y-m-d', strtotime($date . ' +1 day'));
    
    $query = "SELECT sm.*, i.name as item_name, u.name as created_by_name 
              FROM stock_movements sm 
              JOIN items i ON sm.item_id = i.id 
              LEFT JOIN users u ON sm.created_by = u.id 
              WHERE DATE(sm.created_at) = '$date' 
              ORDER BY sm.created_at DESC";
    
    $result = $conn->query($query);
    
    $movements = [];
    $total_in = 0;
    $total_out = 0;
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $movements[] = $row;
            $total_in += $row['quantity_in'];
            $total_out += $row['quantity_out'];
        }
    }
    
    echo json_encode([
        'date' => $date,
        'movements' => $movements,
        'summary' => [
            'total_movements' => count($movements),
            'total_in' => $total_in,
            'total_out' => $total_out
        ]
    ]);
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}

$conn->close();
?>
