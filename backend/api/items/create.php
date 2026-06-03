<?php
require_once '../../config/CORS.php';
require_once '../../config/Database.php';
require_once '../../config/JWT.php';

$method = $_SERVER['REQUEST_METHOD'];
$database = new Database();
$conn = $database->connect();

if ($method === 'POST') {
    JWT::verify();
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['name']) || !isset($data['category']) || !isset($data['unit'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }
    
    $name = $conn->real_escape_string($data['name']);
    $description = isset($data['description']) ? $conn->real_escape_string($data['description']) : '';
    $category = $conn->real_escape_string($data['category']);
    $unit = $conn->real_escape_string($data['unit']);
    $reorder_level = isset($data['reorderLevel']) ? intval($data['reorderLevel']) : 10;
    $min_price = isset($data['minimumPrice']) ? floatval($data['minimumPrice']) : 0;
    $max_price = isset($data['maximumPrice']) ? floatval($data['maximumPrice']) : 0;
    
    $query = "INSERT INTO items (name, description, category, unit, reorder_level, current_stock, min_price, max_price, is_active, created_at) 
              VALUES ('$name', '$description', '$category', '$unit', $reorder_level, 0, $min_price, $max_price, 1, NOW())";
    
    if ($conn->query($query)) {
        $item_id = $conn->insert_id;
        
        $result = $conn->query("SELECT * FROM items WHERE id = $item_id");
        $item = $result->fetch_assoc();
        
        http_response_code(201);
        echo json_encode($item);
    } else {
        http_response_code(500);
        echo json_encode(['error' => $conn->error]);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}

$conn->close();
?>
