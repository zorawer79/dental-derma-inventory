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
    
    if (!isset($data['name'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing supplier name']);
        exit;
    }
    
    $name = $conn->real_escape_string($data['name']);
    $contact_person = isset($data['contactPerson']) ? $conn->real_escape_string($data['contactPerson']) : '';
    $email = isset($data['email']) ? $conn->real_escape_string($data['email']) : '';
    $phone = isset($data['phone']) ? $conn->real_escape_string($data['phone']) : '';
    $address = isset($data['address']) ? $conn->real_escape_string($data['address']) : '';
    $city = isset($data['city']) ? $conn->real_escape_string($data['city']) : '';
    $state = isset($data['state']) ? $conn->real_escape_string($data['state']) : '';
    $zip = isset($data['zipCode']) ? $conn->real_escape_string($data['zipCode']) : '';
    $gst = isset($data['gstNumber']) ? $conn->real_escape_string($data['gstNumber']) : '';
    
    $query = "INSERT INTO suppliers (name, contact_person, email, phone, address, city, state, zip_code, gst_number, is_active, created_at) 
              VALUES ('$name', '$contact_person', '$email', '$phone', '$address', '$city', '$state', '$zip', '$gst', 1, NOW())";
    
    if ($conn->query($query)) {
        $supplier_id = $conn->insert_id;
        $result = $conn->query("SELECT * FROM suppliers WHERE id = $supplier_id");
        $supplier = $result->fetch_assoc();
        
        http_response_code(201);
        echo json_encode($supplier);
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
