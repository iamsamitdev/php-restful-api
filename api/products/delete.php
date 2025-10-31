<?php

header('Access-Control-Allow-Methods: DELETE');

require_once '../../helpers/cors.php';
require_once '../../config/database.php';
require_once '../../models/Product.php';
require_once '../../helpers/response.php';
require_once '../../middleware/authenticate.php';

// ตรวจสอบ HTTP method - ต้องเป็น DELETE เท่านั้น
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    error('Method not allowed', null, 405);
}

// เชื่อมต่อ database
$database = new Database();
$db = $database->connect();

// ✅ ตรวจสอบ Authentication (ต้อง login)
$user = authenticate($db);

// 🔒 ถ้าต้องการให้เฉพาะ admin ลบได้ เพิ่มบรรทัดนี้
requireAdmin($user);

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

// ลบ (Soft Delete)
if ($product->delete()) {
    success('Product deleted successfully', null, 200);
} else {
    error('Failed to delete product', null, 500);
}