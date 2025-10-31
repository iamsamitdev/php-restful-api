<?php

header('Access-Control-Allow-Methods: PUT, PATCH');

require_once '../../helpers/cors.php';
require_once '../../config/database.php';
require_once '../../models/Product.php';
require_once '../../helpers/response.php';
require_once '../../middleware/authenticate.php';

// ตรวจสอบ HTTP method - ต้องเป็น PUT หรือ PATCH เท่านั้น
if ($_SERVER['REQUEST_METHOD'] !== 'PUT' && $_SERVER['REQUEST_METHOD'] !== 'PATCH') {
    error('Method not allowed', null, 405);
}

// เชื่อมต่อ database
$database = new Database();
$db = $database->connect();

// ✅ ตรวจสอบ Authentication (ต้อง login)
$user = authenticate($db);

// สร้าง object
$product = new Product($db);

// รับ ID จาก query string
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    error('Invalid product ID');
}

// ตรวจสอบว่ามีสินค้าหรือไม่
if (!$product->getById($id)) {
    notFound('Product not found');
}

// รับข้อมูล JSON
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    error('Invalid JSON data');
}

// กำหนดค่า
$product->name = $data['name'] ?? $product->name;
$product->description = $data['description'] ?? $product->description;
$product->price = $data['price'] ?? $product->price;
$product->category = $data['category'] ?? $product->category;
$product->stock = $data['stock'] ?? $product->stock;
$product->image = $data['image'] ?? $product->image;

// Validate
$errors = $product->validate();
if (!empty($errors)) {
    validationError($errors);
}

// แก้ไข
if ($product->update()) {
    success('Product updated successfully', [
        'id' => $product->id,
        'name' => $product->name,
        'price' => $product->price
    ]);
} else {
    error('Failed to update product', null, 500);
}

// ตัวอย่าง Payload สำหรับทดสอบผ่าน Postman หรือ curl
/*
{
    "name": "Updated Product Name",
    "description": "Updated description",
    "price": 29.99,
    "category": "Updated Category",
    "stock": 50,
    "image": "updated_image.jpg"
}
*/