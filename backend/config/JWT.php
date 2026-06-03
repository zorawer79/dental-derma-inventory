<?php

class JWT {
    private static $secret = 'your_jwt_secret_key_change_this';
    
    public static function encode($data) {
        $header = base64_encode(json_encode(['typ' => 'JWT', 'alg' => 'HS256']));
        $payload = base64_encode(json_encode($data));
        $signature = base64_encode(hash_hmac('sha256', "$header.$payload", self::$secret, true));
        
        return "$header.$payload.$signature";
    }
    
    public static function decode($token) {
        $parts = explode('.', $token);
        
        if (count($parts) !== 3) {
            return null;
        }
        
        list($header, $payload, $signature) = $parts;
        
        $data = json_decode(base64_decode($payload), true);
        $hash = base64_encode(hash_hmac('sha256', "$header.$payload", self::$secret, true));
        
        if ($signature !== $hash) {
            return null;
        }
        
        return $data;
    }
    
    public static function verify() {
        $headers = getallheaders();
        $token = null;
        
        if (isset($headers['Authorization'])) {
            $parts = explode(' ', $headers['Authorization']);
            if (count($parts) === 2 && $parts[0] === 'Bearer') {
                $token = $parts[1];
            }
        }
        
        if (!$token) {
            http_response_code(401);
            echo json_encode(['error' => 'No token provided']);
            exit;
        }
        
        $data = self::decode($token);
        if (!$data) {
            http_response_code(401);
            echo json_encode(['error' => 'Invalid token']);
            exit;
        }
        
        return $data;
    }
}
?>
