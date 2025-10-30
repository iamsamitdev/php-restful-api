# 🐘 2. พื้นฐาน RESTful API ด้วย PHP

## สารบัญ
1. [แนวคิด REST API](#แนวคิด-rest-api)
2. [HTTP Methods และการใช้งาน](#http-methods-และการใช้งาน)
3. [โครงสร้างโปรเจ็กต์](#โครงสร้างโปรเจ็กต์)
4. [การตั้งค่า .htaccess](#การตั้งค่า-htaccess)
5. [การตอบกลับเป็น JSON](#การตอบกลับเป็น-json)
6. [การเชื่อมต่อฐานข้อมูล](#การเชื่อมต่อฐานข้อมูล)
7. [สร้าง REST API CRUD](#สร้าง-rest-api-crud)
8. [การทดสอบด้วย Postman และ cURL](#การทดสอบด้วย-postman-และ-curl)
9. [Error Handling](#error-handling)
10. [Authentication](#authentication)
11. [Best Practices](#best-practices)

---

## แนวคิด REST API

**REST (Representational State Transfer)** คือสถาปัตยกรรมการออกแบบ Web Services ที่ใช้ HTTP Protocol

### หลักการพื้นฐานของ REST

1. **Stateless** - Server ไม่เก็บ state ของ client
2. **Client-Server** - แยกส่วน client และ server ออกจากกัน
3. **Cacheable** - Response สามารถ cache ได้
4. **Uniform Interface** - ใช้ HTTP methods มาตรฐาน
5. **Layered System** - สามารถมี layer กลางระหว่าง client-server

### ประโยชน์ของ REST API

- ✅ ใช้งานง่าย ตามมาตรฐาน HTTP
- ✅ รองรับหลายแพลตฟอร์ม (Web, Mobile, IoT)
- ✅ Scalable และ Flexible
- ✅ ส่งข้อมูลเป็น JSON (เบา, อ่านง่าย)

---

## HTTP Methods และการใช้งาน

### HTTP Methods ที่ใช้ใน REST API

| Method | การใช้งาน | ตัวอย่าง |
|--------|-----------|----------|
| **GET** | อ่านข้อมูล (Read) | `GET /api/products` - ดึงสินค้าทั้งหมด<br>`GET /api/products/1` - ดึงสินค้า ID 1 |
| **POST** | สร้างข้อมูลใหม่ (Create) | `POST /api/products` - สร้างสินค้าใหม่ |
| **PUT** | แก้ไขข้อมูลทั้งหมด (Update) | `PUT /api/products/1` - แก้ไขสินค้า ID 1 |
| **PATCH** | แก้ไขข้อมูลบางส่วน (Partial Update) | `PATCH /api/products/1` - แก้ไขบางฟิลด์ |
| **DELETE** | ลบข้อมูล (Delete) | `DELETE /api/products/1` - ลบสินค้า ID 1 |

### HTTP Status Codes

| Code | ความหมาย | เมื่อใช้ |
|------|----------|---------|
| **200** | OK | Request สำเร็จ |
| **201** | Created | สร้างข้อมูลสำเร็จ |
| **204** | No Content | ลบข้อมูลสำเร็จ (ไม่มี response body) |
| **400** | Bad Request | ข้อมูลที่ส่งมาไม่ถูกต้อง |
| **401** | Unauthorized | ไม่มีสิทธิ์เข้าถึง (ไม่ได้ login) |
| **403** | Forbidden | ห้ามเข้าถึง |
| **404** | Not Found | ไม่พบข้อมูล |
| **422** | Unprocessable Entity | Validation ไม่ผ่าน |
| **500** | Internal Server Error | เกิด error ที่ server |

---

## โครงสร้างโปรเจ็กต์

### โครงสร้างแบบง่าย

```
php-restful-api/
├── config/
│   └── database.php          # การเชื่อมต่อ database
├── models/
│   └── Product.php           # Model สำหรับ products
├── api/
│   ├── products/
│   │   ├── index.php        # GET all, POST create
│   │   ├── read.php         # GET single
│   │   ├── update.php       # PUT update
│   │   └── delete.php       # DELETE
│   └── .htaccess            # URL rewriting
├── helpers/
│   ├── response.php         # Helper functions
│   └── cors.php             # CORS headers
└── .htaccess                # Redirect to api/
```

### โครงสร้างแบบซับซ้อน (แนะนำ)

```
php-restful-api/
├── public/
│   ├── index.php            # Entry point
│   └── .htaccess
├── config/
│   ├── database.php
│   └── config.php
├── src/
│   ├── Controllers/
│   │   ├── ProductController.php
│   │   └── UserController.php
│   ├── Models/
│   │   ├── Product.php
│   │   └── User.php
│   ├── Middleware/
│   │   ├── AuthMiddleware.php
│   │   └── CorsMiddleware.php
│   └── Helpers/
│       ├── Response.php
│       └── Validator.php
├── routes/
│   └── api.php              # กำหนด routes
└── vendor/                  # ถ้าใช้ Composer
```

---

## การตั้งค่า .htaccess

### ไฟล์ .htaccess หลัก (Root Directory)

สร้างไฟล์ `.htaccess` ที่ root ของโปรเจ็กต์เพื่อ redirect ไปยังโฟลเดอร์ `api/`

**php-restful-api/.htaccess**

```apache
# เปิดใช้งาน Rewrite Engine
RewriteEngine On

# ป้องกันการเข้าถึงไฟล์ที่ซ่อน (.htaccess, .env, .git)
<FilesMatch "^\.">
    Order allow,deny
    Deny from all
</FilesMatch>

# Redirect ทุก request ไปยัง api/ directory
RewriteBase /php-restful-api/
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ api/$1 [L,QSA]

# ป้องกันการแสดง directory listing
Options -Indexes

# เปิดใช้งาน CORS สำหรับทุก origin (ควรระบุเฉพาะ domain ในการใช้งานจริง)
Header always set Access-Control-Allow-Origin "*"
Header always set Access-Control-Allow-Methods "GET, POST, PUT, PATCH, DELETE, OPTIONS"
Header always set Access-Control-Allow-Headers "Content-Type, Authorization, X-Requested-With"

# จัดการ Preflight Request
RewriteCond %{REQUEST_METHOD} OPTIONS
RewriteRule ^(.*)$ $1 [R=200,L]
```

### ไฟล์ .htaccess สำหรับ API Directory

สร้างไฟล์ `.htaccess` ในโฟลเดอร์ `api/` เพื่อจัดการ URL routing

**php-restful-api/api/.htaccess**

```apache
# เปิดใช้งาน Rewrite Engine
RewriteEngine On

# กำหนด Base URL
RewriteBase /php-restful-api/api/

# อนุญาตให้เข้าถึงไฟล์จริง
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d

# Routing สำหรับ Products API
# GET /api/products -> api/products/index.php
# GET /api/products/1 -> api/products/read.php?id=1
# POST /api/products -> api/products/index.php
# PUT /api/products/1 -> api/products/update.php?id=1
# DELETE /api/products/1 -> api/products/delete.php?id=1

# Route: /api/products (GET all, POST create)
RewriteRule ^products/?$ products/index.php [L,QSA]

# Route: /api/products/{id} (GET single)
RewriteCond %{REQUEST_METHOD} GET
RewriteRule ^products/([0-9]+)/?$ products/read.php?id=$1 [L,QSA]

# Route: /api/products/{id} (PUT update)
RewriteCond %{REQUEST_METHOD} PUT
RewriteRule ^products/([0-9]+)/?$ products/update.php?id=$1 [L,QSA]

# Route: /api/products/{id} (PATCH partial update)
RewriteCond %{REQUEST_METHOD} PATCH
RewriteRule ^products/([0-9]+)/?$ products/update.php?id=$1 [L,QSA]

# Route: /api/products/{id} (DELETE)
RewriteCond %{REQUEST_METHOD} DELETE
RewriteRule ^products/([0-9]+)/?$ products/delete.php?id=$1 [L,QSA]

# Route: /api/products/search (GET search)
RewriteCond %{QUERY_STRING} search=
RewriteRule ^products/?$ products/index.php [L,QSA]

# ป้องกันการแสดง directory listing
Options -Indexes

# ตั้งค่า Content-Type เป็น JSON
<FilesMatch "\.(php)$">
    Header set Content-Type "application/json; charset=UTF-8"
</FilesMatch>
```

### ไฟล์ .htaccess สำหรับ Public Directory (โครงสร้างแบบซับซ้อน)

**php-restful-api/public/.htaccess**

```apache
# เปิดใช้งาน Rewrite Engine
RewriteEngine On

# กำหนด Base Directory
RewriteBase /php-restful-api/public/

# Redirect ทุก request ไปยัง index.php
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^ index.php [L]

# ป้องกันการแสดง directory listing
Options -Indexes

# เปิดใช้งาน CORS
Header always set Access-Control-Allow-Origin "*"
Header always set Access-Control-Allow-Methods "GET, POST, PUT, PATCH, DELETE, OPTIONS"
Header always set Access-Control-Allow-Headers "Content-Type, Authorization, X-Requested-With"

# จัดการ Preflight Request
RewriteCond %{REQUEST_METHOD} OPTIONS
RewriteRule ^(.*)$ $1 [R=200,L]

# กำหนด Character Set
AddDefaultCharset UTF-8

# Compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE application/json
    AddOutputFilterByType DEFLATE text/plain
    AddOutputFilterByType DEFLATE text/html
</IfModule>
```

### ตัวอย่าง URL ที่ใช้งานได้หลังจากตั้งค่า .htaccess

```
# ก่อนใช้ .htaccess (URL ยาว)
GET  http://localhost/php-restful-api/api/products/index.php
GET  http://localhost/php-restful-api/api/products/read.php?id=1
POST http://localhost/php-restful-api/api/products/index.php
PUT  http://localhost/php-restful-api/api/products/update.php?id=1
DELETE http://localhost/php-restful-api/api/products/delete.php?id=1

# หลังใช้ .htaccess (URL สะอาด - Clean URL)
GET  http://localhost/php-restful-api/api/products
GET  http://localhost/php-restful-api/api/products/1
POST http://localhost/php-restful-api/api/products
PUT  http://localhost/php-restful-api/api/products/1
DELETE http://localhost/php-restful-api/api/products/1

# Search
GET  http://localhost/php-restful-api/api/products?search=laptop

# Pagination
GET  http://localhost/php-restful-api/api/products?page=2&limit=10
```

### การตรวจสอบว่า mod_rewrite ทำงาน

#### วิธีที่ 1: ตรวจสอบผ่าน PHP

สร้างไฟล์ `check_rewrite.php`:

```php
<?php
// ตรวจสอบว่า mod_rewrite เปิดใช้งานหรือไม่
if (function_exists('apache_get_modules')) {
    $modules = apache_get_modules();
    if (in_array('mod_rewrite', $modules)) {
        echo 'mod_rewrite is enabled ✅';
    } else {
        echo 'mod_rewrite is NOT enabled ❌';
    }
} else {
    // สำหรับ PHP-FPM หรือ Nginx
    echo 'Unable to check (not running Apache or using PHP-FPM)';
}

// ข้อมูลเพิ่มเติม
phpinfo(INFO_MODULES);
```

#### วิธีที่ 2: ตรวจสอบ Apache Config (XAMPP)

**Windows XAMPP:**
```
1. เปิดไฟล์: C:\xampp\apache\conf\httpd.conf
2. ค้นหาบรรทัด: #LoadModule rewrite_module modules/mod_rewrite.so
3. ลบ # ด้านหน้าออก (uncomment)
4. ค้นหา AllowOverride None และเปลี่ยนเป็น AllowOverride All
5. Restart Apache
```

**Linux/Mac:**
```bash
# เปิดใช้งาน mod_rewrite
sudo a2enmod rewrite

# Restart Apache
sudo service apache2 restart
# หรือ
sudo systemctl restart apache2
```

### การแก้ไขปัญหา .htaccess

#### ปัญหา: 404 Not Found

```apache
# ตรวจสอบ RewriteBase ให้ถูกต้อง
RewriteBase /php-restful-api/api/

# ถ้าอยู่ที่ root
RewriteBase /api/

# ถ้าอยู่ใน subdirectory
RewriteBase /myproject/api/
```

#### ปัญหา: 500 Internal Server Error

```apache
# อาจเกิดจาก syntax ผิด หรือ module ไม่เปิด
# ตรวจสอบ error log
# Windows XAMPP: C:\xampp\apache\logs\error.log
# Linux: /var/log/apache2/error.log

# ลอง comment บางส่วนออกทีละส่วนเพื่อหาสาเหตุ
```

#### ปัญหา: CORS Error

```apache
# เพิ่ม CORS headers
Header always set Access-Control-Allow-Origin "*"
Header always set Access-Control-Allow-Methods "GET, POST, PUT, PATCH, DELETE, OPTIONS"
Header always set Access-Control-Allow-Headers "Content-Type, Authorization"

# หรือระบุเฉพาะ domain
Header always set Access-Control-Allow-Origin "https://yourdomain.com"
```

### ตัวอย่าง .htaccess แบบเต็ม (Production Ready)

**php-restful-api/.htaccess (Production)**

```apache
# เปิดใช้งาน Rewrite Engine
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /php-restful-api/
    
    # Force HTTPS (Production)
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
    
    # Redirect www to non-www
    RewriteCond %{HTTP_HOST} ^www\.(.*)$ [NC]
    RewriteRule ^(.*)$ https://%1/$1 [R=301,L]
    
    # Redirect to api/
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ api/$1 [L,QSA]
</IfModule>

# Security Headers
<IfModule mod_headers.c>
    # CORS (ระบุเฉพาะ domain)
    Header always set Access-Control-Allow-Origin "https://yourdomain.com"
    Header always set Access-Control-Allow-Methods "GET, POST, PUT, PATCH, DELETE, OPTIONS"
    Header always set Access-Control-Allow-Headers "Content-Type, Authorization, X-Requested-With"
    Header always set Access-Control-Max-Age "3600"
    
    # Security
    Header always set X-Content-Type-Options "nosniff"
    Header always set X-Frame-Options "SAMEORIGIN"
    Header always set X-XSS-Protection "1; mode=block"
    Header always set Referrer-Policy "strict-origin-when-cross-origin"
    
    # Remove Server Signature
    Header always unset Server
    Header always unset X-Powered-By
</IfModule>

# ป้องกันการเข้าถึงไฟล์สำคัญ
<FilesMatch "^\.">
    Order allow,deny
    Deny from all
</FilesMatch>

<FilesMatch "(^#.*#|\.(bak|conf|dist|fla|in[ci]|log|psd|sh|sql|sw[op])|~)$">
    Order allow,deny
    Deny from all
</FilesMatch>

# ป้องกันการแสดง directory listing
Options -Indexes

# Character Set
AddDefaultCharset UTF-8

# Compression
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE application/json
    AddOutputFilterByType DEFLATE text/plain
    AddOutputFilterByType DEFLATE text/html
    AddOutputFilterByType DEFLATE text/css
    AddOutputFilterByType DEFLATE application/javascript
</IfModule>

# Caching
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType application/json "access plus 0 seconds"
</IfModule>

# PHP Settings (ถ้าต้องการ)
<IfModule mod_php7.c>
    php_value upload_max_filesize 10M
    php_value post_max_size 10M
    php_value memory_limit 128M
    php_value max_execution_time 30
    php_flag display_errors Off
    php_flag log_errors On
</IfModule>
```

---

## การตอบกลับเป็น JSON

### ฟังก์ชันพื้นฐานสำหรับ JSON Response

**helpers/response.php**

```php
<?php

/**
 * ส่ง JSON response พร้อม HTTP status code
 */
function sendJsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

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

/**
 * Response ผิดพลาด
 */
function error($message = '', $errors = null, $statusCode = 400) {
    $response = [
        'success' => false,
        'message' => $message
    ];
    
    if ($errors !== null) {
        $response['errors'] = $errors;
    }
    
    sendJsonResponse($response, $statusCode);
}

/**
 * Response 404 Not Found
 */
function notFound($message = 'Resource not found') {
    error($message, null, 404);
}

/**
 * Response 401 Unauthorized
 */
function unauthorized($message = 'Unauthorized access') {
    error($message, null, 401);
}

/**
 * Response 422 Validation Error
 */
function validationError($errors, $message = 'Validation failed') {
    error($message, $errors, 422);
}
```

### ตัวอย่างการใช้งาน

```php
<?php
require_once '../helpers/response.php';

// Success with data
success('Products retrieved successfully', [
    ['id' => 1, 'name' => 'Product 1'],
    ['id' => 2, 'name' => 'Product 2']
]);

// Success with 201 status
success('Product created successfully', ['id' => 3], 201);

// Error 400
error('Invalid input data');

// Not Found 404
notFound('Product not found');

// Validation Error 422
validationError([
    'name' => 'Name is required',
    'price' => 'Price must be greater than 0'
]);
```

---

## การเชื่อมต่อฐานข้อมูล

### config/database.php

```php
<?php

class Database {
    private $host = 'localhost';
    private $db_name = 'rest_api_db';
    private $username = 'root';
    private $password = '';
    private $charset = 'utf8mb4';
    
    private $conn = null;
    
    /**
     * เชื่อมต่อฐานข้อมูล
     */
    public function connect() {
        if ($this->conn === null) {
            try {
                $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset={$this->charset}";
                
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ];
                
                $this->conn = new PDO($dsn, $this->username, $this->password, $options);
                
            } catch(PDOException $e) {
                echo 'Connection Error: ' . $e->getMessage();
                die();
            }
        }
        
        return $this->conn;
    }
    
    /**
     * ปิดการเชื่อมต่อ
     */
    public function disconnect() {
        $this->conn = null;
    }
}
```

### สร้างตาราง Database

```sql
-- สร้าง database
CREATE DATABASE IF NOT EXISTS rest_api_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE rest_api_db;

-- สร้างตาราง products
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
    category VARCHAR(50),
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert ข้อมูลตัวอย่าง
INSERT INTO products (name, description, price, category, stock) VALUES
('Laptop Dell XPS 13', 'Intel Core i7, 16GB RAM, 512GB SSD', 45900.00, 'Electronics', 10),
('iPhone 15 Pro', 'A17 Pro chip, 256GB', 42900.00, 'Electronics', 25),
('Nike Air Max', 'Running Shoes - Size 42', 4500.00, 'Fashion', 50),
('Coffee Maker', 'Automatic Drip Coffee Machine', 2990.00, 'Home & Kitchen', 15);

-- สร้างตาราง users (สำหรับ authentication)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    role ENUM('admin', 'user') DEFAULT 'user',
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

---

## สร้าง REST API CRUD

### models/Product.php

```php
<?php

class Product {
    private $conn;
    private $table = 'products';
    
    // Properties
    public $id;
    public $name;
    public $description;
    public $price;
    public $category;
    public $stock;
    public $image;
    public $is_active;
    public $created_at;
    public $updated_at;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    /**
     * ดึงข้อมูลสินค้าทั้งหมด
     */
    public function getAll($page = 1, $limit = 10) {
        $offset = ($page - 1) * $limit;
        
        $query = "SELECT * FROM {$this->table} 
                  WHERE is_active = 1 
                  ORDER BY created_at DESC 
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * นับจำนวนสินค้าทั้งหมด
     */
    public function count() {
        $query = "SELECT COUNT(*) as total FROM {$this->table} WHERE is_active = 1";
        $stmt = $this->conn->query($query);
        $row = $stmt->fetch();
        return $row['total'];
    }
    
    /**
     * ดึงข้อมูลสินค้าตาม ID
     */
    public function getById($id) {
        $query = "SELECT * FROM {$this->table} WHERE id = :id AND is_active = 1 LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        $row = $stmt->fetch();
        
        if ($row) {
            $this->id = $row['id'];
            $this->name = $row['name'];
            $this->description = $row['description'];
            $this->price = $row['price'];
            $this->category = $row['category'];
            $this->stock = $row['stock'];
            $this->image = $row['image'];
            $this->is_active = $row['is_active'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            
            return true;
        }
        
        return false;
    }
    
    /**
     * ค้นหาสินค้า
     */
    public function search($keyword) {
        $query = "SELECT * FROM {$this->table} 
                  WHERE is_active = 1 
                  AND (name LIKE :keyword OR description LIKE :keyword OR category LIKE :keyword)
                  ORDER BY created_at DESC";
        
        $keyword = "%{$keyword}%";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':keyword', $keyword);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * สร้างสินค้าใหม่
     */
    public function create() {
        $query = "INSERT INTO {$this->table} 
                  (name, description, price, category, stock, image) 
                  VALUES 
                  (:name, :description, :price, :category, :stock, :image)";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->category = htmlspecialchars(strip_tags($this->category));
        $this->stock = htmlspecialchars(strip_tags($this->stock));
        $this->image = htmlspecialchars(strip_tags($this->image));
        
        // Bind
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':price', $this->price);
        $stmt->bindParam(':category', $this->category);
        $stmt->bindParam(':stock', $this->stock);
        $stmt->bindParam(':image', $this->image);
        
        if ($stmt->execute()) {
            $this->id = $this->conn->lastInsertId();
            return true;
        }
        
        return false;
    }
    
    /**
     * แก้ไขข้อมูลสินค้า
     */
    public function update() {
        $query = "UPDATE {$this->table} SET 
                  name = :name,
                  description = :description,
                  price = :price,
                  category = :category,
                  stock = :stock,
                  image = :image
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->category = htmlspecialchars(strip_tags($this->category));
        $this->stock = htmlspecialchars(strip_tags($this->stock));
        $this->image = htmlspecialchars(strip_tags($this->image));
        
        // Bind
        $stmt->bindParam(':name', $this->name);
        $stmt->bindParam(':description', $this->description);
        $stmt->bindParam(':price', $this->price);
        $stmt->bindParam(':category', $this->category);
        $stmt->bindParam(':stock', $this->stock);
        $stmt->bindParam(':image', $this->image);
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
    
    /**
     * ลบสินค้า (Soft Delete)
     */
    public function delete() {
        $query = "UPDATE {$this->table} SET is_active = 0 WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
    
    /**
     * ลบสินค้าถาวร (Hard Delete)
     */
    public function forceDelete() {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
    
    /**
     * Validate ข้อมูล
     */
    public function validate() {
        $errors = [];
        
        if (empty($this->name) || strlen($this->name) < 3) {
            $errors['name'] = 'Name must be at least 3 characters';
        }
        
        if (empty($this->price) || !is_numeric($this->price) || $this->price < 0) {
            $errors['price'] = 'Price must be a positive number';
        }
        
        if (isset($this->stock) && (!is_numeric($this->stock) || $this->stock < 0)) {
            $errors['stock'] = 'Stock must be a positive number';
        }
        
        return $errors;
    }
}
```

### api/products/index.php (GET all & POST create)

```php
<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../../config/database.php';
require_once '../../models/Product.php';
require_once '../../helpers/response.php';

// เชื่อมต่อ database
$database = new Database();
$db = $database->connect();

// สร้าง object
$product = new Product($db);

// รับ HTTP method
$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // ดึงข้อมูลทั้งหมด
        handleGetAll($product);
        break;
        
    case 'POST':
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
    // รับข้อมูล JSON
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
```

### api/products/read.php (GET single)

```php
<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../../config/database.php';
require_once '../../models/Product.php';
require_once '../../helpers/response.php';

// เชื่อมต่อ database
$database = new Database();
$db = $database->connect();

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
```

### api/products/update.php (PUT/PATCH)

```php
<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: PUT, PATCH');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../../config/database.php';
require_once '../../models/Product.php';
require_once '../../helpers/response.php';

// เชื่อมต่อ database
$database = new Database();
$db = $database->connect();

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
```

### api/products/delete.php (DELETE)

```php
<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../../config/database.php';
require_once '../../models/Product.php';
require_once '../../helpers/response.php';

// เชื่อมต่อ database
$database = new Database();
$db = $database->connect();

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
```

### helpers/cors.php (จัดการ CORS)

```php
<?php

/**
 * ตั้งค่า CORS headers
 */
function setCorsHeaders() {
    // อนุญาตทุก origin (ควรระบุ domain ในการใช้งานจริง)
    header('Access-Control-Allow-Origin: *');
    
    // HTTP methods ที่อนุญาต
    header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
    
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
```

---

## การทดสอบด้วย Postman และ cURL

### ทดสอบด้วย Postman

> **หมายเหตุ:** ตัวอย่างด้านล่างแสดงทั้ง URL แบบเต็ม (ไม่ใช้ .htaccess) และ Clean URL (ใช้ .htaccess)

#### 1. GET - ดึงสินค้าทั้งหมด

**วิธีที่ 1: ไม่ใช้ .htaccess (URL เต็ม)**
```
Method: GET
URL: http://localhost/php-restful-api/api/products/index.php
```

**วิธีที่ 2: ใช้ .htaccess (Clean URL) ✨**
```
Method: GET
URL: http://localhost/php-restful-api/api/products
```

**Response:**
```json
{
    "success": true,
    "message": "Products retrieved successfully",
    "data": {
        "products": [
            {
                "id": 1,
                "name": "Laptop Dell XPS 13",
                "description": "Intel Core i7, 16GB RAM, 512GB SSD",
                "price": "45900.00",
                "category": "Electronics",
                "stock": 10
            }
        ],
        "pagination": {
            "current_page": 1,
            "per_page": 10,
            "total": 4,
            "total_pages": 1
        }
    }
}
```

#### 2. GET - ดึงสินค้าตาม ID

**วิธีที่ 1: ไม่ใช้ .htaccess**
```
Method: GET
URL: http://localhost/php-restful-api/api/products/read.php?id=1
```

**วิธีที่ 2: ใช้ .htaccess (Clean URL) ✨**
```
Method: GET
URL: http://localhost/php-restful-api/api/products/1
```

#### 3. GET - ค้นหาสินค้า

**ค้นหาด้วย keyword:**
```
Method: GET
URL: http://localhost/php-restful-api/api/products?search=laptop
```

**Pagination:**
```
Method: GET
URL: http://localhost/php-restful-api/api/products?page=2&limit=5
```

#### 4. POST - สร้างสินค้าใหม่

**วิธีที่ 1: ไม่ใช้ .htaccess**
```
Method: POST
URL: http://localhost/php-restful-api/api/products/index.php
Headers:
  Content-Type: application/json

Body (raw JSON):
{
    "name": "Samsung Galaxy S24",
    "description": "Latest flagship smartphone",
    "price": 32900,
    "category": "Electronics",
    "stock": 20,
    "image": "samsung-s24.jpg"
}
```

**วิธีที่ 2: ใช้ .htaccess (Clean URL) ✨**
```
Method: POST
URL: http://localhost/php-restful-api/api/products
Headers:
  Content-Type: application/json

Body (raw JSON):
{
    "name": "Samsung Galaxy S24",
    "description": "Latest flagship smartphone",
    "price": 32900,
    "category": "Electronics",
    "stock": 20,
    "image": "samsung-s24.jpg"
}
```

#### 5. PUT - แก้ไขสินค้า

**วิธีที่ 1: ไม่ใช้ .htaccess**
```
Method: PUT
URL: http://localhost/php-restful-api/api/products/update.php?id=1
Headers:
  Content-Type: application/json

Body (raw JSON):
{
    "name": "Laptop Dell XPS 13 (Updated)",
    "price": 42900,
    "stock": 15
}
```

**วิธีที่ 2: ใช้ .htaccess (Clean URL) ✨**
```
Method: PUT
URL: http://localhost/php-restful-api/api/products/1
Headers:
  Content-Type: application/json

Body (raw JSON):
{
    "name": "Laptop Dell XPS 13 (Updated)",
    "price": 42900,
    "stock": 15
}
```

#### 6. DELETE - ลบสินค้า

**วิธีที่ 1: ไม่ใช้ .htaccess**
```
Method: DELETE
URL: http://localhost/php-restful-api/api/products/delete.php?id=1
```

**วิธีที่ 2: ใช้ .htaccess (Clean URL) ✨**
```
Method: DELETE
URL: http://localhost/php-restful-api/api/products/1
```

### ทดสอบด้วย cURL

#### GET - ดึงสินค้าทั้งหมด (Clean URL)

```bash
# ใช้ Clean URL (ต้องมี .htaccess)
curl -X GET "http://localhost/php-restful-api/api/products"

# ไม่ใช้ .htaccess
curl -X GET "http://localhost/php-restful-api/api/products/index.php"
```

#### GET - ดึงสินค้าพร้อม pagination

```bash
# Clean URL
curl -X GET "http://localhost/php-restful-api/api/products?page=1&limit=5"

# ไม่ใช้ .htaccess
curl -X GET "http://localhost/php-restful-api/api/products/index.php?page=1&limit=5"
```

#### GET - ค้นหาสินค้า

```bash
# Clean URL
curl -X GET "http://localhost/php-restful-api/api/products?search=laptop"

# ไม่ใช้ .htaccess
curl -X GET "http://localhost/php-restful-api/api/products/index.php?search=laptop"
```

#### GET - ดึงสินค้าตาม ID

```bash
# Clean URL
curl -X GET "http://localhost/php-restful-api/api/products/1"

# ไม่ใช้ .htaccess
curl -X GET "http://localhost/php-restful-api/api/products/read.php?id=1"
```

#### POST - สร้างสินค้าใหม่

```bash
# Clean URL
curl -X POST "http://localhost/php-restful-api/api/products" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "iPhone 15 Pro Max",
    "description": "A17 Pro chip, 512GB",
    "price": 52900,
    "category": "Electronics",
    "stock": 10
  }'

# ไม่ใช้ .htaccess
curl -X POST "http://localhost/php-restful-api/api/products/index.php" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "iPhone 15 Pro Max",
    "description": "A17 Pro chip, 512GB",
    "price": 52900,
    "category": "Electronics",
    "stock": 10
  }'
```

#### PUT - แก้ไขสินค้า

```bash
# Clean URL
curl -X PUT "http://localhost/php-restful-api/api/products/1" \
  -H "Content-Type: application/json" \
  -d '{
    "price": 39900,
    "stock": 8
  }'

# ไม่ใช้ .htaccess
curl -X PUT "http://localhost/php-restful-api/api/products/update.php?id=1" \
  -H "Content-Type: application/json" \
  -d '{
    "price": 39900,
    "stock": 8
  }'
```

#### DELETE - ลบสินค้า

```bash
# Clean URL
curl -X DELETE "http://localhost/php-restful-api/api/products/1"

# ไม่ใช้ .htaccess
curl -X DELETE "http://localhost/php-restful-api/api/products/delete.php?id=1"
```

### PowerShell (Windows)

```powershell
# GET - Clean URL
Invoke-RestMethod -Uri "http://localhost/php-restful-api/api/products" -Method Get

# GET - ไม่ใช้ .htaccess
Invoke-RestMethod -Uri "http://localhost/php-restful-api/api/products/index.php" -Method Get

# GET single product - Clean URL
Invoke-RestMethod -Uri "http://localhost/php-restful-api/api/products/1" -Method Get

# POST - Clean URL
$body = @{
    name = "Test Product"
    description = "Test Description"
    price = 999
    category = "Test"
    stock = 5
} | ConvertTo-Json

Invoke-RestMethod -Uri "http://localhost/php-restful-api/api/products" `
  -Method Post `
  -ContentType "application/json" `
  -Body $body

# PUT - Clean URL
$updateBody = @{
    price = 1299
    stock = 10
} | ConvertTo-Json

Invoke-RestMethod -Uri "http://localhost/php-restful-api/api/products/1" `
  -Method Put `
  -ContentType "application/json" `
  -Body $updateBody

# DELETE - Clean URL
Invoke-RestMethod -Uri "http://localhost/php-restful-api/api/products/1" -Method Delete
```

### ตาราง URL Mapping (Clean URL vs Full URL)

| HTTP Method | Clean URL (ใช้ .htaccess) | Full URL (ไม่ใช้ .htaccess) | ไฟล์ที่ทำงาน |
|-------------|---------------------------|------------------------------|--------------|
| GET | `/api/products` | `/api/products/index.php` | `products/index.php` |
| GET | `/api/products/1` | `/api/products/read.php?id=1` | `products/read.php` |
| POST | `/api/products` | `/api/products/index.php` | `products/index.php` |
| PUT | `/api/products/1` | `/api/products/update.php?id=1` | `products/update.php` |
| PATCH | `/api/products/1` | `/api/products/update.php?id=1` | `products/update.php` |
| DELETE | `/api/products/1` | `/api/products/delete.php?id=1` | `products/delete.php` |
| GET | `/api/products?search=laptop` | `/api/products/index.php?search=laptop` | `products/index.php` |
| GET | `/api/products?page=2&limit=10` | `/api/products/index.php?page=2&limit=10` | `products/index.php` |

---

## Error Handling

### helpers/error_handler.php

```php
<?php

/**
 * ตั้งค่า Error Handler
 */
function setupErrorHandler() {
    // ปิด error display (ไม่แสดง error ให้ user เห็น)
    ini_set('display_errors', 0);
    
    // เปิด error logging
    ini_set('log_errors', 1);
    ini_set('error_log', __DIR__ . '/../logs/error.log');
    
    // Custom error handler
    set_error_handler(function($errno, $errstr, $errfile, $errline) {
        $error = [
            'type' => $errno,
            'message' => $errstr,
            'file' => $errfile,
            'line' => $errline,
            'time' => date('Y-m-d H:i:s')
        ];
        
        error_log(json_encode($error));
        
        // ส่ง response error แบบ generic
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Internal server error'
        ]);
        
        exit;
    });
    
    // Custom exception handler
    set_exception_handler(function($exception) {
        $error = [
            'message' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'trace' => $exception->getTraceAsString(),
            'time' => date('Y-m-d H:i:s')
        ];
        
        error_log(json_encode($error));
        
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Internal server error'
        ]);
        
        exit;
    });
}

setupErrorHandler();
```

### Try-Catch Pattern

```php
<?php
try {
    // เชื่อมต่อ database
    $database = new Database();
    $db = $database->connect();
    
    // ดำเนินการ
    $product = new Product($db);
    $products = $product->getAll();
    
    success('Success', $products);
    
} catch (PDOException $e) {
    // Database error
    error_log('Database Error: ' . $e->getMessage());
    error('Database connection failed', null, 500);
    
} catch (Exception $e) {
    // General error
    error_log('Error: ' . $e->getMessage());
    error('Something went wrong', null, 500);
}
```

---

## Authentication

### การสร้าง Authentication พื้นฐานด้วย JWT

#### ติดตั้ง JWT Library (ถ้าใช้ Composer)

```bash
composer require firebase/php-jwt
```

#### หรือใช้ Simple Token (ไม่ใช้ JWT)

**helpers/auth.php**

```php
<?php

class Auth {
    private $db;
    private $secret_key = 'your-secret-key-here-change-this';
    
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
```

### api/auth/login.php

```php
<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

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
```

### Middleware สำหรับตรวจสอบ Authentication

**middleware/authenticate.php**

```php
<?php

require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../helpers/response.php';

function authenticate($db) {
    $auth = new Auth($db);
    
    // ดึง token
    $token = $auth->getBearerToken();
    
    if (!$token) {
        unauthorized('Access token is missing');
    }
    
    // ตรวจสอบ token
    $user = $auth->validateToken($token);
    
    if (!$user) {
        unauthorized('Invalid or expired token');
    }
    
    return $user;
}

function requireAdmin($user) {
    if ($user['role'] !== 'admin') {
        error('Admin access required', null, 403);
    }
}
```

### ตัวอย่างการใช้งาน Authentication

```php
<?php
require_once '../../middleware/authenticate.php';
require_once '../../config/database.php';

// เชื่อมต่อ database
$database = new Database();
$db = $database->connect();

// ตรวจสอบ authentication
$user = authenticate($db);

// ตรวจสอบว่าเป็น admin (ถ้าต้องการ)
// requireAdmin($user);

// ดำเนินการต่อ...
// $user['user_id'] คือ ID ของ user ที่ login
```

---

## Best Practices

### 1. ความปลอดภัย (Security)

#### Prepared Statements (ป้องกัน SQL Injection)

```php
// ✅ ถูกต้อง - ใช้ Prepared Statement
$stmt = $db->prepare("SELECT * FROM products WHERE id = :id");
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();

// ❌ ผิด - อันตราย!
$query = "SELECT * FROM products WHERE id = " . $_GET['id'];
$result = $db->query($query);
```

#### Input Validation และ Sanitization

```php
// Sanitize HTML
$name = htmlspecialchars(strip_tags($input['name']));

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    error('Invalid email format');
}

// Validate number
if (!is_numeric($price) || $price < 0) {
    error('Invalid price');
}

// Validate required fields
if (empty($name) || empty($email)) {
    error('Required fields are missing');
}
```

#### HTTPS Only

```php
// บังคับใช้ HTTPS
if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off') {
    header('Location: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
    exit;
}
```

#### Rate Limiting (จำกัดจำนวน request)

```php
// เก็บใน session หรือ database
session_start();

$ip = $_SERVER['REMOTE_ADDR'];
$limit = 100; // จำนวน request ต่อชั่วโมง
$time_window = 3600; // 1 hour

if (!isset($_SESSION['requests'])) {
    $_SESSION['requests'] = [];
}

// นับจำนวน request
$current_time = time();
$_SESSION['requests'] = array_filter($_SESSION['requests'], function($timestamp) use ($current_time, $time_window) {
    return ($current_time - $timestamp) < $time_window;
});

if (count($_SESSION['requests']) >= $limit) {
    error('Too many requests. Please try again later.', null, 429);
}

$_SESSION['requests'][] = $current_time;
```

### 2. Code Organization

#### ใช้ Autoloading

**composer.json**
```json
{
    "autoload": {
        "psr-4": {
            "App\\": "src/"
        }
    }
}
```

**ใช้งาน:**
```php
<?php
require_once __DIR__ . '/vendor/autoload.php';

use App\Models\Product;
use App\Controllers\ProductController;

$product = new Product($db);
```

#### แยก Configuration

**config/config.php**
```php
<?php
return [
    'database' => [
        'host' => getenv('DB_HOST') ?: 'localhost',
        'name' => getenv('DB_NAME') ?: 'rest_api_db',
        'user' => getenv('DB_USER') ?: 'root',
        'pass' => getenv('DB_PASS') ?: ''
    ],
    'jwt' => [
        'secret' => getenv('JWT_SECRET') ?: 'your-secret-key',
        'expiration' => 86400 // 24 hours
    ],
    'app' => [
        'debug' => getenv('APP_DEBUG') === 'true',
        'url' => getenv('APP_URL') ?: 'http://localhost'
    ]
];
```

### 3. API Versioning

```
api/
├── v1/
│   ├── products/
│   └── users/
└── v2/
    ├── products/
    └── users/
```

**URL:**
```
http://localhost/api/v1/products
http://localhost/api/v2/products
```

### 4. Response Format มาตรฐาน

```php
// Success Response
{
    "success": true,
    "message": "Operation successful",
    "data": { /* ข้อมูล */ }
}

// Error Response
{
    "success": false,
    "message": "Error message",
    "errors": { /* รายละเอียด error */ }
}

// Pagination Response
{
    "success": true,
    "message": "Data retrieved",
    "data": [ /* รายการข้อมูล */ ],
    "pagination": {
        "current_page": 1,
        "per_page": 10,
        "total": 100,
        "total_pages": 10
    }
}
```

### 5. Logging

```php
/**
 * บันทึก API logs
 */
function logApiRequest() {
    $log = [
        'timestamp' => date('Y-m-d H:i:s'),
        'method' => $_SERVER['REQUEST_METHOD'],
        'uri' => $_SERVER['REQUEST_URI'],
        'ip' => $_SERVER['REMOTE_ADDR'],
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? ''
    ];
    
    $logFile = __DIR__ . '/../logs/api.log';
    file_put_contents($logFile, json_encode($log) . PHP_EOL, FILE_APPEND);
}
```

### 6. Environment Variables (.env)

**ติดตั้ง vlucas/phpdotenv (ถ้าใช้ Composer)**
```bash
composer require vlucas/phpdotenv
```

**.env**
```
DB_HOST=localhost
DB_NAME=rest_api_db
DB_USER=root
DB_PASS=

JWT_SECRET=your-super-secret-key
APP_DEBUG=true
APP_URL=http://localhost
```

**โหลด .env**
```php
<?php
require 'vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$dbHost = $_ENV['DB_HOST'];
```

### 7. API Documentation

แนะนำให้สร้าง README.md หรือใช้เครื่องมือเช่น:
- **Swagger/OpenAPI**
- **Postman Documentation**
- **API Blueprint**

### 8. URL Rewriting และ .htaccess

#### ข้อดีของการใช้ .htaccess

- ✅ **Clean URL** - URL สั้น สวยงาม เข้าใจง่าย
- ✅ **SEO-friendly** - เป็นมิตรกับ Search Engine
- ✅ **Security** - ซ่อนโครงสร้างไฟล์จริง
- ✅ **Flexible Routing** - จัดการ routing ได้ยืดหยุ่น
- ✅ **CORS Management** - จัดการ CORS ได้ง่าย

#### เปรียบเทียบ URL

| ประเภท | URL | ข้อดี | ข้อเสีย |
|--------|-----|-------|---------|
| **Full URL** | `/api/products/index.php` | ไม่ต้องตั้งค่า .htaccess | URL ยาว, เปิดเผยโครงสร้าง |
| **Clean URL** | `/api/products` | URL สั้น, สวยงาม | ต้องตั้งค่า .htaccess |

#### Checklist การใช้งาน .htaccess

- [ ] เปิดใช้งาน `mod_rewrite` ใน Apache
- [ ] ตั้งค่า `AllowOverride All` ใน Apache config
- [ ] สร้างไฟล์ `.htaccess` ที่ root directory
- [ ] สร้างไฟล์ `.htaccess` ใน `api/` directory
- [ ] ตรวจสอบ `RewriteBase` ให้ตรงกับโครงสร้างโปรเจ็กต์
- [ ] ทดสอบ URL ด้วย Postman หรือ cURL
- [ ] ตรวจสอบ Apache error log หากเกิดปัญหา

---

## สรุป

### สิ่งที่ได้เรียนรู้

1. ✅ **แนวคิด REST API** - หลักการและ HTTP Methods
2. ✅ **โครงสร้างโปรเจ็กต์** - การจัดระเบียบไฟล์
3. ✅ **การตั้งค่า .htaccess** - URL Rewriting และ Clean URLs
4. ✅ **JSON Response** - การส่งข้อมูลกลับแบบมาตรฐาน
5. ✅ **Database Connection** - PDO และ Prepared Statements
6. ✅ **CRUD Operations** - Create, Read, Update, Delete
7. ✅ **Error Handling** - จัดการ errors อย่างเป็นระบบ
8. ✅ **Authentication** - JWT และ Token-based auth
9. ✅ **Security** - SQL Injection, XSS, CSRF protection
10. ✅ **Testing** - Postman และ cURL
11. ✅ **Best Practices** - Code organization, Validation, Logging

### เปรียบเทียบ Vanilla PHP vs Framework

| Feature | Vanilla PHP | Slim/Laravel |
|---------|-------------|--------------|
| Setup | เร็ว, ง่าย | ต้องติดตั้ง dependencies |
| Learning Curve | ต่ำ | กลาง-สูง |
| Routing | Manual (.htaccess) | Built-in, elegant |
| Security | ต้องทำเอง | มี built-in features |
| Scalability | จำกัด | ดีกว่า |
| Community | กว้าง | เฉพาะ framework |

### แนวทางการพัฒนาต่อ

1. **ใช้ Framework** - Slim, Laravel, Symfony
2. **Database ORM** - Eloquent, Doctrine
3. **Testing** - PHPUnit, Pest
4. **API Documentation** - Swagger, OpenAPI
5. **Containerization** - Docker
6. **CI/CD** - GitHub Actions, GitLab CI
7. **Monitoring** - New Relic, Sentry

### Resources

- 📖 [PHP Manual](https://www.php.net/manual/)
- 📖 [RESTful API Design](https://restfulapi.net/)
- 📖 [HTTP Status Codes](https://httpstatuses.com/)
- 📖 [JWT.io](https://jwt.io/)
- 📖 [OWASP Security](https://owasp.org/)
- 📖 [Apache mod_rewrite](https://httpd.apache.org/docs/current/mod/mod_rewrite.html)

### Quick Reference - .htaccess Commands

```apache
# เปิดใช้งาน Rewrite Engine
RewriteEngine On

# กำหนด Base URL
RewriteBase /path/to/project/

# Redirect ทุก request ไป index.php
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [L,QSA]

# Route specific pattern
RewriteRule ^products/([0-9]+)/?$ products/read.php?id=$1 [L,QSA]

# CORS Headers
Header always set Access-Control-Allow-Origin "*"
Header always set Access-Control-Allow-Methods "GET, POST, PUT, DELETE"

# Force HTTPS
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

---

**สร้างโดย:** คู่มือ REST API ด้วย Vanilla PHP
**อัพเดทล่าสุด:** 2024
**เพิ่มเติม:** การตั้งค่า .htaccess และ Clean URLs
