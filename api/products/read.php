<?php

header('Access-Control-Allow-Methods: GET, OPTIONS');

require_once '../../helpers/cors.php';
require_once '../../config/database.php';
require_once '../../models/Product.php';
require_once '../../helpers/response.php';
require_once '../../middleware/authenticate.php';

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

// ดึงข้อมูล
if ($product->getById($id)) {
    success('Product retrieved successfully', [
        'id' => $product->id,
        'name' => $product->name,
        'description' => $product->description,
        'price' => $product->price,
        'category' => $product->category,
        'stock' => $product->stock,
        'image' => $product->image,
        'created_at' => $product->created_at,
        'updated_at' => $product->updated_at
    ]);
} else {
    notFound('Product not found');
}