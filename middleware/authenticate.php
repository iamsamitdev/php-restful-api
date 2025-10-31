<?php

require_once __DIR__ . '/../helpers/auth.php'; // __DIR__ หมายถึงไดเรกทอรีปัจจุบัน
require_once __DIR__ . '/../helpers/response.php';

// ฟังชันสำหรับตรวจสอบ authentication
function authenticate($db) {
    $auth = new Auth($db);
    
    // ดึง token ที่ส่งมาใน header
    $token = $auth->getBearerToken();
    
    // ตรวจสอบว่ามี token หรือไม่
    if (!$token) {
        unauthorized('Access token is missing');
    }
    
    // ตรวจสอบ token และดึงข้อมูล user
    $user = $auth->validateToken($token);
    
    // ตรวจสอบว่า token ถูกต้องหรือไม่
    if (!$user) {
        unauthorized('Invalid or expired token');
    }
    
    return $user;
}

// ฟังชันเสริมสำหรับตรวจสอบสิทธิ์ admin
function requireAdmin($user) {
    if ($user['role'] !== 'admin') {
        error('Admin access required', null, 403);
    }
}