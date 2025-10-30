<?php

/**
 * ส่ง JSON response พร้อม HTTP status code
 */
function sendJsonResponse($data, $statusCode = 200) {
    // ตั้งค่า HTTP status code
    http_response_code($statusCode);

    // ตั้งค่า Content-Type เป็น application/json
    header('Content-Type: application/json');

    // ส่งข้อมูลในรูปแบบ JSON ที่อ่านง่ายและรองรับ Unicode เต็มรูปแบบ
    // ใช้ json_encode() เพื่อแปลงข้อมูลเป็น JSON
    // ใช้ JSON_PRETTY_PRINT เพื่อให้อ่านง่าย และ JSON_UNESCAPED_UNICODE เพื่อรองรับ Unicode
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    // หยุดการทำงานของสคริปต์หลังจากส่ง response
    exit;
}

// ทดสอบการทำงานของฟังก์ชัน
// $responseData = [
//     'status' => 'success',
//     'message' => 'Data retrieved successfully',
//     'data' => null,
// ];

// sendJsonResponse($responseData, 200);

/**
 * Response สำเร็จ
 */
function success($message = '', $data = null, $statusCode = 200) {
    $response = [
        'success' => true,
        'message' => $message
    ];
    
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    sendJsonResponse($response, $statusCode);
}

// ทดสอบการทำงานของฟังก์ชัน success
// success(
//     'Data retrieved successfully', 
//     ['id' => 1, 'name' => 'John Doe'],
//     200
// );

/**
 * Response ผิดพลาด
 */
function error($message = '', $errors = null, $statusCode = 400) {
    $response = [
        'success' => false,
        'message' => $message
    ];
    
    // เพิ่มรายละเอียดข้อผิดพลาดถ้ามี
    if ($errors !== null) {
        $response['errors'] = $errors;
    }
    
    sendJsonResponse($response, $statusCode);
}

// ทดสอบการทำงานของฟังก์ชัน error
// error(
//     'Invalid request', 
//     ['field' => 'This field is required'], 
//     422
// );

/**
 * Response 404 Not Found
 */
function notFound($message = 'Resource not found') {
    error($message, null, 404);
}

// ทดสอบการทำงานของฟังก์ชัน notFound
// notFound('The requested item does not exist');

/**
 * Response 401 Unauthorized
 */
function unauthorized($message = 'Unauthorized access') {
    error($message, null, 401);
}

// ทดสอบการทำงานของฟังก์ชัน unauthorized
// unauthorized('You must be logged in to access this resource');

/**
 * Response 422 Validation Error
 */
function validationError($errors, $message = 'Validation failed') {
    error($message, $errors, 422);
}

// ทดสอบการทำงานของฟังก์ชัน validationError
// validationError(
//     ['email' => 'Invalid email address'],
//     'Please correct the errors'
// );
