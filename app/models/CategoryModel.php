<?php 
class CategoryModel 
{ 
private $conn; 
private $table_name = "category"; 

public function __construct($db) 
{ 
$this->conn = $db; 
} 
public function getCategories() 
{ 
$query = "SELECT id, name, description FROM " . $this->table_name; 
$stmt = $this->conn->prepare($query); 
$stmt->execute(); 
$result = $stmt->fetchAll(PDO::FETCH_OBJ); 
return $result; 
} 

public function addCategory($name, $description = '') 
{ 
    $errors = [];
    if (empty(trim($name))) {
        $errors[] = 'Tên danh mục không được để trống.';
    }
    if (!empty($errors)) {
        return $errors;
    }

    $query = "INSERT INTO " . $this->table_name . " (name, description) VALUES (:name, :description)";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':name', $name, PDO::PARAM_STR);
    $stmt->bindParam(':description', $description, PDO::PARAM_STR);

    if ($stmt->execute()) {
        return $this->conn->lastInsertId();
    }
    return false;
}

/**
 * Count how many products belong to a category
 */
public function getCategoryProductCount($id)
{
    $query = "SELECT COUNT(*) as total FROM product WHERE category_id = :id";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_OBJ);
    return (int) $row->total;
}

/**
 * Delete a category by ID
 */
public function deleteCategory($id)
{
    $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    return $stmt->execute();
}
} 
?>