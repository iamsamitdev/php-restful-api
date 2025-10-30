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

        // คำนวณค่า offset สำหรับการแบ่งหน้า
        $offset = ($page - 1) * $limit;
        
        $query = "SELECT * FROM {$this->table} 
                  WHERE is_active = 1 
                  ORDER BY id DESC 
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
                  AND (name LIKE ? OR description LIKE ? OR category LIKE ?)
                  ORDER BY created_at DESC";
        
        // เตรียม keyword สำหรับการค้นหาแบบ LIKE
        $searchTerm = "%{$keyword}%";
        
        $stmt = $this->conn->prepare($query);
        
        // ใช้ positional parameters (?) แทน named parameters (:keyword)
        // เพราะใช้ค่าเดียวกันหลายจุด ต้อง bind แต่ละตำแหน่ง
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
        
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
        
        // Sanitize คือการลบโค้ดที่ไม่ปลอดภัยออกจากข้อมูลที่รับมา
        // เช่น การลบแท็ก HTML หรือสัญลักษณ์พิเศษ
        // เพื่อป้องกันการโจมตีแบบ XSS (Cross-Site Scripting)
        // และ SQL Injection
        // ตัวอย่างเช่น: <script>alert('XSS');</script>
        // จะถูกแปลงเป็น &lt;script&gt;alert('XSS');&lt;/script&gt; ซึ่งไม่สามารถทำงานได้ ในเบราว์เซอร์
        // strip_tags() ลบแท็ก HTML ออก
        // htmlspecialchars() แปลงสัญลักษณ์พิเศษเป็น HTML entities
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
        
        // ตรวจสอบชื่อสินค้า
        // ชื่อสินค้าต้องไม่ว่างเปล่าและมีความยาวอย่างน้อย 3 ตัวอักษร
        if (empty($this->name) || strlen($this->name) < 3) {
            $errors['name'] = 'Name must be at least 3 characters';
        }
        
        // ตรวจสอบราคาสินค้า
        // ราคาสินค้าต้องเป็นตัวเลขบวกเท่านั้น
        if (empty($this->price) || !is_numeric($this->price) || $this->price < 0) {
            $errors['price'] = 'Price must be a positive number';
        }
        
        // ตรวจสอบสต็อกสินค้า
        // สต็อกสินค้าต้องเป็นตัวเลขบวกเท่านั้น
        if (isset($this->stock) && (!is_numeric($this->stock) || $this->stock < 0)) {
            $errors['stock'] = 'Stock must be a positive number';
        }
        
        return $errors;
    }
}

// ทดสอบการใช้งานคลาส Product
// $db = new PDO(
//     'mysql:host=localhost;dbname=rest_api_db', 'root', '', [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
// $product = new Product($db);
// $products = $product->getAll(1, 5);
// echo json_encode($products);