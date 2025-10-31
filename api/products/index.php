<?php

header('Access-Control-Allow-Methods: GET, POST');

require_once '../../helpers/cors.php';
require_once '../../config/database.php';
require_once '../../models/Product.php';
require_once '../../helpers/response.php';
require_once '../../middleware/authenticate.php';

// เชื่อมต่อ database
$database = new Database();
$db = $database->connect();

// สร้าง object
$product = new Product($db);

// รับ HTTP method
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // เรียกใช้ authentication
        $user = authenticate($db);
        // ดึงข้อมูลทั้งหมด
        handleGetAll($product);
        break;
        
    case 'POST':
        // เรียกใช้ authentication
        $user = authenticate($db);
        // สร้างข้อมูลใหม่
        handleCreate($product);
        break;
        
    default:
        error('Method not allowed', null, 405);
}

/**
 * GET - ดึงสินค้าทั้งหมด
 */
function handleGetAll($product) {
    // รับ query parameters
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
    $search = isset($_GET['search']) ? $_GET['search'] : '';
    
    // ถ้ามีการค้นหา
    if (!empty($search)) {
        $products = $product->search($search);
        success('Products found', [
            'products' => $products,
            'total' => count($products)
        ]);
        return;
    }
    
    // ดึงข้อมูลแบบแบ่งหน้า
    $products = $product->getAll($page, $limit);
    $total = $product->count();
    
    success('Products retrieved successfully', [
        'products' => $products,
        'pagination' => [
            'current_page' => $page,
            'per_page' => $limit,
            'total' => $total,
            'total_pages' => ceil($total / $limit)
        ]
    ]);
}

/**
 * POST - สร้างสินค้าใหม่
 */
function handleCreate($product) {

    // รับข้อมูล JSON จาก body ของ request 
    // file_get_contents('php://input') จะอ่านข้อมูลดิบทั้งหมดที่ส่งมา
    // true ใน json_decode() จะทำให้ได้ array แทนที่จะเป็น object 
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        error('Invalid JSON data');
        return;
    }
    
    // กำหนดค่า
    $product->name = $data['name'] ?? '';
    $product->description = $data['description'] ?? '';
    $product->price = $data['price'] ?? 0;
    $product->category = $data['category'] ?? '';
    $product->stock = $data['stock'] ?? 0;
    $product->image = $data['image'] ?? '';
    
    // Validate
    $errors = $product->validate();
    if (!empty($errors)) {
        validationError($errors);
        return;
    }
    
    // สร้าง
    if ($product->create()) {
        success('Product created successfully', [
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price
        ], 201);
    } else {
        error('Failed to create product', null, 500);
    }
}

// ตัวอย่าง Payload สำหรับสร้างสินค้าใหม่
// {
//     "name": "JBL Speaker",
//     "description": "High quality portable speaker",
//     "price": 29.99,
//     "category": "Electronics",
//     "stock": 12,
//     "image": "http://example.com/images/sample-product.jpg"
// }