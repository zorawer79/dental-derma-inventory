<?php
require_once '../../config/CORS.php';
require_once '../../config/Database.php';
require_once '../../config/JWT.php';

$method = $_SERVER['REQUEST_METHOD'];
$database = new Database();
$conn = $database->connect();

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['email']) || !isset($data['password'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing email or password']);
        exit;
    }
    
    $email = $conn->real_escape_string($data['email']);
    $password = $data['password'];
    
    $query = "SELECT id, name, email, password, role FROM users WHERE email = '$email' AND is_active = 1";
    $result = $conn->query($query);
    
    if ($result->num_rows === 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid credentials']);
        exit;
    }
    
    $user = $result->fetch_assoc();
    
    if (!password_verify($password, $user['password'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid credentials']);
        exit;
    }
    
    $token_data = [
        'user_id' => $user['id'],
        'email' => $user['email'],
        'role' => $user['role'],
        'exp' => time() + 604800
    ];
    
    $token = JWT::encode($token_data);
    
    echo json_encode([
        'message' => 'Login successful',
        'token' => $token,
        'user' => [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role']
        ]
    ]);
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}

$conn->close();
?>
