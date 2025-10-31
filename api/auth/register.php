<?php

header('Access-Control-Allow-Methods: POST');

require_once '../../helpers/cors.php';
require_once '../../config/database.php';
require_once '../../helpers/auth.php';
require_once '../../helpers/response.php';

// ตรวจสอบ HTTP Method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    error('Method Not Allowed. Use POST method.', null, 405);
}

// รับข้อมูล JSON
$data = json_decode(file_get_contents('php://input'), true);

// Validate ข้อมูลที่จำเป็น
if (!$data || !isset($data['username']) || !isset($data['password']) || !isset($data['email'])) {
    error('Username, email and password are required');
}

// Validate email format
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    error('Invalid email format');
}

// Validate password length
if (strlen($data['password']) < 6) {
    error('Password must be at least 6 characters');
}

try {
    // เชื่อมต่อ database
    $database = new Database();
    $db = $database->connect();
    
    // ตรวจสอบว่า username หรือ email ซ้ำหรือไม่
    $checkQuery = "SELECT id FROM users WHERE username = :username OR email = :email LIMIT 1";
    $checkStmt = $db->prepare($checkQuery);
    $checkStmt->bindParam(':username', $data['username']);
    $checkStmt->bindParam(':email', $data['email']);
    $checkStmt->execute();
    
    if ($checkStmt->fetch()) {
        error('Username or email already exists', null, 409);
    }
    
    // Hash password
    $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
    
    // กำหนด role (default: user)
    $role = isset($data['role']) && in_array($data['role'], ['user', 'admin']) ? $data['role'] : 'user';
    
    // Insert user ใหม่
    $insertQuery = "INSERT INTO users (username, email, password, full_name, role) 
                    VALUES (:username, :email, :password, :full_name, :role)";

    $insertStmt = $db->prepare($insertQuery);
    $insertStmt->bindParam(':username', $data['username']);
    $insertStmt->bindParam(':email', $data['email']);
    $insertStmt->bindParam(':password', $hashedPassword);
    $insertStmt->bindParam(':full_name', $data['full_name']);
    $insertStmt->bindParam(':role', $role);
    
    if ($insertStmt->execute()) {
        $userId = $db->lastInsertId();
        
        // สร้าง token สำหรับ user ใหม่
        $auth = new Auth($db);
        $loginResult = $auth->login($data['username'], $data['password']);
        
        success('User registered successfully', [
            'user' => [
                'id' => $userId,
                'username' => $data['username'],
                'email' => $data['email'],
                'full_name' => $data['full_name'],
                'role' => $role
            ],
            'token' => $loginResult['token']
        ], 201);
    } else {
        error('Failed to register user', null, 500);
    }
    
} catch (Exception $e) {
    error('Registration failed: ' . $e->getMessage(), null, 500);
}

// ตัวอย่าง Payload สำหรับลงทะเบียน
/*
{
    "username": "newuser",
    "email": "newuser@example.com",
    "password": "password123",
    "full_name": "New User",
    "role": "user"
}
*/