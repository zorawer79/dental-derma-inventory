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
    
    if (!isset($data['fiscalYear'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing fiscal year']);
        exit;
    }
    
    $fiscal_year = intval($data['fiscalYear']);
    $closed_by = $auth['user_id'];
    $remarks = isset($data['remarks']) ? $conn->real_escape_string($data['remarks']) : '';
    
    // Check if year already closed
    $check = $conn->query("SELECT id FROM year_ends WHERE fiscal_year = $fiscal_year");
    if ($check->num_rows > 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Year already closed']);
        exit;
    }
    
    // Get current stock
    $items_result = $conn->query("SELECT id, current_stock, min_price FROM items WHERE is_active = 1");
    $total_stock_value = 0;
    $closing_stock_data = [];
    
    while ($item = $items_result->fetch_assoc()) {
        $value = $item['current_stock'] * ($item['min_price'] ?: 0);
        $total_stock_value += $value;
        $closing_stock_data[] = [
            'item_id' => $item['id'],
            'quantity' => $item['current_stock'],
            'rate' => $item['min_price'],
            'value' => $value
        ];
    }
    
    // Get statistics
    $purchases = $conn->query("SELECT COUNT(*) as count FROM purchases WHERE YEAR(purchase_date) = $fiscal_year");
    $p_row = $purchases->fetch_assoc();
    $total_purchases = $p_row['count'];
    
    $requests = $conn->query("SELECT COUNT(*) as count FROM requests WHERE YEAR(created_at) = $fiscal_year");
    $r_row = $requests->fetch_assoc();
    $total_requests = $r_row['count'];
    
    $approved = $conn->query("SELECT COUNT(*) as count FROM requests WHERE YEAR(created_at) = $fiscal_year AND status = 'approved'");
    $a_row = $approved->fetch_assoc();
    $approved_requests = $a_row['count'];
    
    $rejected = $conn->query("SELECT COUNT(*) as count FROM requests WHERE YEAR(created_at) = $fiscal_year AND status = 'rejected'");
    $rj_row = $rejected->fetch_assoc();
    $rejected_requests = $rj_row['count'];
    
    // Create year end record
    $query = "INSERT INTO year_ends (fiscal_year, closed_by, total_stock_value, total_purchases, total_requests, approved_requests, rejected_requests, remarks, created_at) 
              VALUES ($fiscal_year, $closed_by, $total_stock_value, $total_purchases, $total_requests, $approved_requests, $rejected_requests, '$remarks', NOW())";
    
    if ($conn->query($query)) {
        $year_end_id = $conn->insert_id;
        
        // Store closing stock
        foreach ($closing_stock_data as $stock) {
            $item_id = $stock['item_id'];
            $quantity = $stock['quantity'];
            $rate = $stock['rate'];
            $value = $stock['value'];
            
            $conn->query("INSERT INTO year_end_stock (year_end_id, item_id, quantity, rate, value) 
                         VALUES ($year_end_id, $item_id, $quantity, $rate, $value)");
        }
        
        // Lock opening balances for this year
        $conn->query("UPDATE opening_balances SET is_locked = 1 WHERE fiscal_year = $fiscal_year");
        
        $result = $conn->query("SELECT ye.*, u.name as closed_by_name FROM year_ends ye 
                               JOIN users u ON ye.closed_by = u.id WHERE ye.id = $year_end_id");
        $year_end = $result->fetch_assoc();
        
        http_response_code(201);
        echo json_encode($year_end);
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
