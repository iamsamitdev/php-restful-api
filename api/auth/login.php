<?php
header('Access-Control-Allow-Methods: POST');

require_once '../../helpers/cors.php';
require_once '../../config/database.php';
require_once '../../helpers/auth.php';
require_once '../../helpers/response.php';

// รับข้อมูล
$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['username']) || !isset($data['password'])) {
    error('Username and password are required');
}

try {
    // เชื่อมต่อ database
    $database = new Database();
    $db = $database->connect();
    
    // Login
    $auth = new Auth($db);
    $result = $auth->login($data['username'], $data['password']);
    
    if (!$result) {
        error('Invalid credentials', null, 401);
    }
    
    success('Login successful', $result);
    
} catch (Exception $e) {
    error('Login failed', null, 500);
}