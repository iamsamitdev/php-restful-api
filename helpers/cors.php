<?php

/**
 * ตั้งค่า CORS headers
 */
function setCorsHeaders() {
    // อนุญาตทุก origin (ควรระบุ domain ในการใช้งานจริง)
    header('Access-Control-Allow-Origin: *');
    
    // HTTP methods ที่อนุญาต
    // header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
    
    // Headers ที่อนุญาต
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
    
    // อนุญาต credentials
    header('Access-Control-Allow-Credentials: true');
    
    // Max age สำหรับ preflight request
    header('Access-Control-Max-Age: 86400'); // 24 hours
    
    // จัดการ OPTIONS request (preflight)
    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit;
    }
}

// เรียกใช้ทันที
setCorsHeaders();