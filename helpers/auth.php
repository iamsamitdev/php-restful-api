<?php
// require_once '../config/database.php';

class Auth {
    private $db;
    private $secret_key = 'this_is_a_secret_key_12345';
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    /**
     * Login และสร้าง token
     */
    public function login($username, $password) {
        $query = "SELECT id, username, email, password, role 
                  FROM users 
                  WHERE username = :username AND is_active = 1 
                  LIMIT 1";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        $user = $stmt->fetch();
        
        if (!$user) {
            return false;
        }
        
        // ตรวจสอบ password
        if (!password_verify($password, $user['password'])) {
            return false;
        }
        
        // สร้าง token
        $token = $this->generateToken([
            'user_id' => $user['id'],
            'username' => $user['username'],
            'role' => $user['role']
        ]);
        
        return [
            'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'role' => $user['role']
            ],
            'token' => $token
        ];
    }
    
    /**
     * สร้าง token
     */
    private function generateToken($data) {
        $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
        
        $payload = json_encode([
            'iss' => 'localhost',
            'iat' => time(),
            'exp' => time() + (60 * 60 * 24), // 24 hours
            'data' => $data
        ]);
        
        $base64UrlHeader = $this->base64UrlEncode($header);
        $base64UrlPayload = $this->base64UrlEncode($payload);
        
        $signature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, $this->secret_key, true);
        $base64UrlSignature = $this->base64UrlEncode($signature);
        
        return $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;
    }
    
    /**
     * ตรวจสอบ token
     */
    public function validateToken($token) {
        if (empty($token)) {
            return false;
        }
        
        $parts = explode('.', $token);
        
        if (count($parts) !== 3) {
            return false;
        }
        
        list($header, $payload, $signature) = $parts;
        
        // ตรวจสอบ signature
        $validSignature = $this->base64UrlEncode(
            hash_hmac('sha256', $header . "." . $payload, $this->secret_key, true)
        );
        
        if ($signature !== $validSignature) {
            return false;
        }
        
        // ถอดรหัส payload
        $payloadData = json_decode($this->base64UrlDecode($payload), true);
        
        // ตรวจสอบ expiration
        if (isset($payloadData['exp']) && time() > $payloadData['exp']) {
            return false;
        }
        
        return $payloadData['data'] ?? false;
    }
    
    /**
     * ดึง token จาก header
     */
    public function getBearerToken() {
        $headers = $this->getAuthorizationHeader();
        
        if (!empty($headers) && preg_match('/Bearer\s(\S+)/', $headers, $matches)) {
            return $matches[1];
        }
        
        return null;
    }
    
    /**
     * ดึง Authorization header
     */
    private function getAuthorizationHeader() {
        $headers = null;
        
        if (isset($_SERVER['Authorization'])) {
            $headers = trim($_SERVER['Authorization']);
        } elseif (isset($_SERVER['HTTP_AUTHORIZATION'])) {
            $headers = trim($_SERVER['HTTP_AUTHORIZATION']);
        } elseif (function_exists('apache_request_headers')) {
            $requestHeaders = apache_request_headers();
            $requestHeaders = array_combine(
                array_map('ucwords', array_keys($requestHeaders)), 
                array_values($requestHeaders)
            );
            
            if (isset($requestHeaders['Authorization'])) {
                $headers = trim($requestHeaders['Authorization']);
            }
        }
        
        return $headers;
    }
    
    private function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
    
    private function base64UrlDecode($data) {
        return base64_decode(strtr($data, '-_', '+/'));
    }
}

// สร้างรหัสผ่านด้วย password_hash
// $password = '123456';
// $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
// echo $hashedPassword;

// ทดสอบการทำงานของคลาส Auth
// $database = new Database();
// $db =$database->connect();
// $auth = new Auth($db);

// $user = $auth->login('samit', '123456');

// if ($user) {
//     echo "Login successful!<br>";
//     echo "Token: " . $user['token'];
// } else {
//     echo "Login failed!";
// }
