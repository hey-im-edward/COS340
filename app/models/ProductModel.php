<?php 
class ProductModel 
{ 
private $conn; 
private $table_name = "product"; 
public function __construct($db) 
{ 
$this->conn = $db; 
} 
public function getProducts() 
{ 
$query = "SELECT p.id, p.name, p.description, p.price, p.image, p.video, c.name as 
category_name 
FROM " . $this->table_name . " p 
LEFT JOIN category c ON p.category_id = c.id"; 
$stmt = $this->conn->prepare($query); 
$stmt->execute(); 
$result = $stmt->fetchAll(PDO::FETCH_OBJ); 
return $result; 
} 
public function getProductById($id) 
{ 
$query = "SELECT p.*, c.name as category_name  
FROM " . $this->table_name . " p  
LEFT JOIN category c ON p.category_id = c.id  
WHERE p.id = :id"; 
$stmt = $this->conn->prepare($query); 
$stmt->bindParam(':id', $id); 
$stmt->execute(); 
$result = $stmt->fetch(PDO::FETCH_OBJ); 
return $result; 
} 
public function addProduct($name, $description, $price, $category_id, $image, $video = '') 
{ 
$errors = []; 
if (empty($name)) { 
$errors['name'] = 'Tên sản phẩm không được để trống'; 
} 
if (empty($description)) { 
$errors['description'] = 'Mô tả không được để trống'; 
} 
if (!is_numeric($price) || $price < 0) { 
$errors['price'] = 'Giá sản phẩm không hợp lệ'; 
} 
if (count($errors) > 0) { 
return $errors; 
} 
$query = "INSERT INTO " . $this->table_name . " (name, description, price, 
category_id, image, video) VALUES (:name, :description, :price, :category_id, :image, :video)"; 
$stmt = $this->conn->prepare($query); 
$name = htmlspecialchars(strip_tags($name)); 
$description = htmlspecialchars(strip_tags($description)); 
$price = htmlspecialchars(strip_tags($price)); 
$category_id = htmlspecialchars(strip_tags($category_id)); 
$image = htmlspecialchars(strip_tags($image)); 
$stmt->bindParam(':name', $name); 
$stmt->bindParam(':description', $description); 
$stmt->bindParam(':price', $price); 
$stmt->bindParam(':category_id', $category_id); 
$stmt->bindParam(':image', $image); 
$stmt->bindParam(':video', $video); 
if ($stmt->execute()) { 
return $this->conn->lastInsertId(); 
} 
 
        return false; 
    } 
    public function updateProduct( 
        $id, 
        $name, 
        $description, 
        $price, 
        $category_id, 
        $image,
        $video = ''
    ) { 
        $query = "UPDATE " . $this->table_name . " SET name=:name, 
description=:description, price=:price, category_id=:category_id, image=:image, video=:video WHERE 
id=:id"; 
        $stmt = $this->conn->prepare($query); 
        $name = htmlspecialchars(strip_tags($name)); 
        $description = htmlspecialchars(strip_tags($description)); 
        $price = htmlspecialchars(strip_tags($price)); 
        $category_id = htmlspecialchars(strip_tags($category_id)); 
        $image = htmlspecialchars(strip_tags($image)); 
        $stmt->bindParam(':id', $id); 
        $stmt->bindParam(':name', $name); 
        $stmt->bindParam(':description', $description); 
        $stmt->bindParam(':price', $price); 
        $stmt->bindParam(':category_id', $category_id); 
        $stmt->bindParam(':image', $image); 
        $stmt->bindParam(':video', $video);
        if ($stmt->execute()) { 
            return true; 
        } 
        return false; 
    } 
    public function deleteProduct($id) 
    { 
        $query = "DELETE FROM " . $this->table_name . " WHERE id=:id"; 
        $stmt = $this->conn->prepare($query); 
        $stmt->bindParam(':id', $id); 
        if ($stmt->execute()) { 
            return true; 
        } 
        return false; 
    }

    // ===== Product Images (multi-image) =====

    /**
     * Lấy tất cả ảnh của một sản phẩm, sắp xếp theo sort_order
     */
    public function getImagesByProductId($productId)
    {
        $stmt = $this->conn->prepare(
            "SELECT * FROM product_images WHERE product_id = :pid ORDER BY sort_order ASC, id ASC"
        );
        $stmt->bindParam(':pid', $productId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    /**
     * Thêm một ảnh vào bảng product_images
     */
    public function addImage($productId, $imagePath, $sortOrder = 0)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO product_images (product_id, image_path, sort_order) VALUES (:pid, :path, :sort)"
        );
        $stmt->bindParam(':pid', $productId, PDO::PARAM_INT);
        $stmt->bindParam(':path', $imagePath);
        $stmt->bindParam(':sort', $sortOrder, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Thêm nhiều ảnh cùng lúc
     */
    public function addImages($productId, array $imagePaths)
    {
        $sort = 0;
        // Lấy sort_order hiện tại cao nhất
        $stmt = $this->conn->prepare(
            "SELECT COALESCE(MAX(sort_order), -1) FROM product_images WHERE product_id = :pid"
        );
        $stmt->bindParam(':pid', $productId, PDO::PARAM_INT);
        $stmt->execute();
        $sort = (int) $stmt->fetchColumn() + 1;

        foreach ($imagePaths as $path) {
            $this->addImage($productId, $path, $sort++);
        }
    }

    /**
     * Xóa một ảnh theo id
     */
    public function deleteImage($imageId)
    {
        $stmt = $this->conn->prepare("SELECT image_path FROM product_images WHERE id = :id");
        $stmt->bindParam(':id', $imageId, PDO::PARAM_INT);
        $stmt->execute();
        $img = $stmt->fetch(PDO::FETCH_OBJ);

        $stmt = $this->conn->prepare("DELETE FROM product_images WHERE id = :id");
        $stmt->bindParam(':id', $imageId, PDO::PARAM_INT);
        $stmt->execute();

        // Trả về path để controller xóa file vật lý nếu muốn
        return $img ? $img->image_path : null;
    }

    /**
     * Xóa tất cả ảnh của một sản phẩm
     */
    public function deleteAllImages($productId)
    {
        $images = $this->getImagesByProductId($productId);
        $stmt = $this->conn->prepare("DELETE FROM product_images WHERE product_id = :pid");
        $stmt->bindParam(':pid', $productId, PDO::PARAM_INT);
        $stmt->execute();
        return $images; // Trả về list ảnh cũ để xóa file
    }

    /**
     * Lấy ảnh đầu tiên (thumbnail) của sản phẩm
     */
    public function getFirstImage($productId)
    {
        $stmt = $this->conn->prepare(
            "SELECT image_path FROM product_images WHERE product_id = :pid ORDER BY sort_order ASC, id ASC LIMIT 1"
        );
        $stmt->bindParam(':pid', $productId, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_OBJ);
        return $row ? $row->image_path : null;
    }
} 