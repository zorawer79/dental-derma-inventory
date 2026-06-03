<?php
require_once '../../config/CORS.php';
require_once '../../config/Database.php';
require_once '../../config/JWT.php';

$method = $_SERVER['REQUEST_METHOD'];
$database = new Database();
$conn = $database->connect();

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['name']) || !isset($data['email']) || !isset($data['password']) || !isset($data['role'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields']);
        exit;
    }
    
    $name = $conn->real_escape_string($data['name']);
    $email = $conn->real_escape_string($data['email']);
    $password = password_hash($data['password'], PASSWORD_BCRYPT);
    $role = $conn->real_escape_string($data['role']);
    $department = isset($data['department']) ? $conn->real_escape_string($data['department']) : '';
    
    // Check if user exists
    $check = $conn->query("SELECT id FROM users WHERE email = '$email'");
    if ($check->num_rows > 0) {
        http_response_code(400);
        echo json_encode(['error' => 'User already exists']);
        exit;
    }
    
    $query = "INSERT INTO users (name, email, password, role, department, is_active, created_at) 
              VALUES ('$name', '$email', '$password', '$role', '$department', 1, NOW())";
    
    if ($conn->query($query)) {
        $user_id = $conn->insert_id;
        
        $token_data = [
            'user_id' => $user_id,
            'email' => $email,
            'role' => $role,
            'exp' => time() + 604800 // 7 days
        ];
        
        $token = JWT::encode($token_data);
        
        http_response_code(201);
        echo json_encode([
            'message' => 'User registered successfully',
            'token' => $token,
            'user' => [
                'id' => $user_id,
                'name' => $name,
                'email' => $email,
                'role' => $role
            ]
        ]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Registration failed: ' . $conn->error]);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}

$conn->close();
?>
