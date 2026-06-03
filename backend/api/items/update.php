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
    
    if (!isset($data['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing item id']);
        exit;
    }
    
    $id = intval($data['id']);
    $updates = [];
    
    if (isset($data['name'])) $updates[] = "name = '" . $conn->real_escape_string($data['name']) . "'";
    if (isset($data['description'])) $updates[] = "description = '" . $conn->real_escape_string($data['description']) . "'";
    if (isset($data['category'])) $updates[] = "category = '" . $conn->real_escape_string($data['category']) . "'";
    if (isset($data['reorderLevel'])) $updates[] = "reorder_level = " . intval($data['reorderLevel']);
    if (isset($data['minimumPrice'])) $updates[] = "min_price = " . floatval($data['minimumPrice']);
    if (isset($data['maximumPrice'])) $updates[] = "max_price = " . floatval($data['maximumPrice']);
    
    if (empty($updates)) {
        http_response_code(400);
        echo json_encode(['error' => 'No fields to update']);
        exit;
    }
    
    $update_str = implode(', ', $updates);
    $query = "UPDATE items SET $update_str, updated_at = NOW() WHERE id = $id";
    
    if ($conn->query($query)) {
        $result = $conn->query("SELECT * FROM items WHERE id = $id");
        $item = $result->fetch_assoc();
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
