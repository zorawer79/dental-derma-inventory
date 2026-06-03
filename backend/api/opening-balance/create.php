<?php
require_once '../../config/CORS.php';
require_once '../../config/Database.php';
require_once '../../config/JWT.php';

$method = $_SERVER['REQUEST_METHOD'];
$database = new Database();
$conn = $database->connect();

if ($method === 'POST') {
    $auth = JWT::verify();
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['fiscalYear']) || !isset($data['item']) || !isset($data['openingQuantity']) || !isset($data['rate'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }
    
    $fiscal_year = intval($data['fiscalYear']);
    $item_id = intval($data['item']);
    $opening_qty = intval($data['openingQuantity']);
    $rate = floatval($data['rate']);
    $total_value = $opening_qty * $rate;
    $remarks = isset($data['remarks']) ? $conn->real_escape_string($data['remarks']) : '';
    $created_by = $auth['user_id'];
    
    $query = "INSERT INTO opening_balances (fiscal_year, item_id, opening_quantity, rate, total_value, remarks, created_by, created_at) 
              VALUES ($fiscal_year, $item_id, $opening_qty, $rate, $total_value, '$remarks', $created_by, NOW())";
    
    if ($conn->query($query)) {
        $balance_id = $conn->insert_id;
        
        // Update item current stock
        $conn->query("UPDATE items SET current_stock = $opening_qty WHERE id = $item_id");
        
        // Create stock movement
        $conn->query("INSERT INTO stock_movements (item_id, movement_type, reference, quantity_in, balance_quantity, rate, value, created_by, created_at) 
                      VALUES ($item_id, 'opening_balance', 'Opening Balance FY $fiscal_year', $opening_qty, $opening_qty, $rate, $total_value, $created_by, NOW())");
        
        $result = $conn->query("SELECT ob.*, i.name as item_name FROM opening_balances ob 
                               JOIN items i ON ob.item_id = i.id WHERE ob.id = $balance_id");
        $balance = $result->fetch_assoc();
        
        http_response_code(201);
        echo json_encode($balance);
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
