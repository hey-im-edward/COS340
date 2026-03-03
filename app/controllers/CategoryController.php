<?php 
// Require SessionHelper and other necessary files 
require_once('app/config/database.php'); 
require_once('app/models/CategoryModel.php'); 
class CategoryController 
{ 
private $categoryModel; 
private $db; 

public function __construct() 
{ 
$this->db = (new Database())->getConnection(); 
$this->categoryModel = new CategoryModel($this->db); 
} 
public function list() 
{ 
$categories = $this->categoryModel->getCategories(); 
include 'app/views/category/list.php'; 
} 

public function store()
{
    // Chỉ chấp nhận POST request
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        return;
    }

    header('Content-Type: application/json; charset=utf-8');

    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (empty($name)) {
        echo json_encode(['success' => false, 'message' => 'Tên danh mục không được để trống.']);
        return;
    }

    $result = $this->categoryModel->addCategory($name, $description);

    if (is_array($result)) {
        // Validation errors
        echo json_encode(['success' => false, 'message' => implode(', ', $result)]);
    } elseif ($result !== false) {
        // $result = lastInsertId
        echo json_encode([
            'success' => true,
            'message' => 'Thêm danh mục thành công!',
            'category' => [
                'id' => (int)$result,
                'name' => $name
            ]
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra khi thêm danh mục.']);
    }
}

public function destroy()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        return;
    }

    header('Content-Type: application/json; charset=utf-8');

    $id = (int) ($_POST['id'] ?? 0);

    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID danh mục không hợp lệ.']);
        return;
    }

    // Check if category has products
    $productCount = $this->categoryModel->getCategoryProductCount($id);
    if ($productCount > 0) {
        echo json_encode([
            'success' => false,
            'message' => "Không thể xóa! Danh mục này đang chứa {$productCount} sản phẩm. Hãy chuyển hoặc xóa các sản phẩm trước."
        ]);
        return;
    }

    $result = $this->categoryModel->deleteCategory($id);

    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'Đã xóa danh mục thành công!'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Có lỗi xảy ra khi xóa danh mục.']);
    }
}
} 
?> 