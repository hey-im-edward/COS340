<?php 
require_once('app/config/database.php'); 
require_once('app/models/ProductModel.php'); 
require_once('app/models/CategoryModel.php'); 
class ProductController { 
private $productModel; 
private $db; 
public function __construct() { 
$this->db = (new Database())->getConnection(); 
$this->productModel = new ProductModel($this->db); 
} 
public function index() { 
$products = $this->productModel->getProducts();
// Preload images cho mỗi sản phẩm
foreach ($products as $product) {
    $product->images = $this->productModel->getImagesByProductId($product->id);
}
include 'app/views/product/list.php'; 
} 
public function show($id) { 
$product = $this->productModel->getProductById($id);
$productImages = $this->productModel->getImagesByProductId($id);
if ($product) { 
include 'app/views/product/show.php'; 
} else { 
echo "Không thấy sản phẩm."; 
} 
} 
public function add() { 
$categories = (new CategoryModel($this->db))->getCategories(); 
include_once 'app/views/product/add.php'; 
} 
public function save() { 
if ($_SERVER['REQUEST_METHOD'] == 'POST') { 
$name = $_POST['name'] ?? ''; 
$description = $_POST['description'] ?? ''; 
$price = str_replace('.', '', $_POST['price'] ?? ''); 
$price = (int) $price;
$category_id = $_POST['category_id'] ?? null; 

// Ảnh đại diện (giữ tương thích cột image cũ — lấy ảnh đầu tiên)
$image = "";

if (isset($_FILES['video']) && $_FILES['video']['error'] == 0) { 
$video = $this->uploadVideo($_FILES['video']); 
} else { 
$video = ""; 
} 

// Upload nhiều ảnh
$uploadedImages = [];
if (isset($_FILES['images']) && is_array($_FILES['images']['name'])) {
    $fileCount = count($_FILES['images']['name']);
    for ($i = 0; $i < $fileCount; $i++) {
        if ($_FILES['images']['error'][$i] == 0) {
            $singleFile = [
                'name'     => $_FILES['images']['name'][$i],
                'type'     => $_FILES['images']['type'][$i],
                'tmp_name' => $_FILES['images']['tmp_name'][$i],
                'error'    => $_FILES['images']['error'][$i],
                'size'     => $_FILES['images']['size'][$i],
            ];
            $uploadedImages[] = $this->uploadImage($singleFile);
        }
    }
}

// Ảnh đại diện = ảnh đầu tiên được upload
if (!empty($uploadedImages)) {
    $image = $uploadedImages[0];
}

$result = $this->productModel->addProduct($name, $description, $price, 
$category_id, $image, $video); 
if (is_array($result)) { 
$errors = $result; 
$categories = (new CategoryModel($this->db))->getCategories(); 
include 'app/views/product/add.php'; 
} else { 
// $result = lastInsertId (product id)
$productId = $result;
if (!empty($uploadedImages)) {
    $this->productModel->addImages($productId, $uploadedImages);
}
header('Location: /Product'); 
} 
} 
} 
public function edit($id) { 
$product = $this->productModel->getProductById($id); 
$categories = (new CategoryModel($this->db))->getCategories();
$productImages = $this->productModel->getImagesByProductId($id);
if ($product) { 
include 'app/views/product/edit.php'; 
} else { 
echo "Không thấy sản phẩm."; 
} 
} 
public function update() { 
if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
$id = $_POST['id']; 
$name = $_POST['name']; 
$description = $_POST['description']; 
$price = str_replace('.', '', $_POST['price'] ?? '');
$price = (int) $price;
$category_id = $_POST['category_id']; 

// Giữ ảnh đại diện cũ
$image = $_POST['existing_image'] ?? '';

// --- Xử lý xóa ảnh (deferred delete) ---
if (!empty($_POST['deleted_ids']) && is_array($_POST['deleted_ids'])) {
    foreach ($_POST['deleted_ids'] as $imgId) {
        $imgPath = $this->productModel->deleteImage((int) $imgId);
        if ($imgPath && file_exists($imgPath)) {
            unlink($imgPath);
        }
    }
}

// --- Xử lý xóa video ---
if (!empty($_POST['delete_video']) && $_POST['delete_video'] === '1') {
    $oldVideo = $_POST['existing_video'] ?? '';
    if ($oldVideo && file_exists($oldVideo)) {
        unlink($oldVideo);
    }
    $video = '';
} else if (isset($_FILES['video']) && $_FILES['video']['error'] == 0) { 
    $video = $this->uploadVideo($_FILES['video']); 
} else { 
    $video = $_POST['existing_video'] ?? ''; 
}

// Upload nhiều ảnh mới
$uploadedImages = [];
if (isset($_FILES['images']) && is_array($_FILES['images']['name'])) {
    $fileCount = count($_FILES['images']['name']);
    for ($i = 0; $i < $fileCount; $i++) {
        if ($_FILES['images']['error'][$i] == 0) {
            $singleFile = [
                'name'     => $_FILES['images']['name'][$i],
                'type'     => $_FILES['images']['type'][$i],
                'tmp_name' => $_FILES['images']['tmp_name'][$i],
                'error'    => $_FILES['images']['error'][$i],
                'size'     => $_FILES['images']['size'][$i],
            ];
            $uploadedImages[] = $this->uploadImage($singleFile);
        }
    }
}

// Lưu ảnh mới vào product_images
if (!empty($uploadedImages)) {
    $this->productModel->addImages($id, $uploadedImages);
}

// Cập nhật ảnh đại diện = ảnh đầu tiên trong product_images
$firstImg = $this->productModel->getFirstImage($id);
if ($firstImg) {
    $image = $firstImg;
} else if (!empty($uploadedImages)) {
    $image = $uploadedImages[0];
} else {
    $image = '';
}

$edit = $this->productModel->updateProduct($id, $name, $description, 
$price, $category_id, $image, $video); 
if ($edit) { 
header('Location: /Product'); 
} else { 
echo "Đã xảy ra lỗi khi lưu sản phẩm."; 
} 
} 
} 
public function delete($id) { 
if ($this->productModel->deleteProduct($id)) { 
header('Location: /Product'); 
} else { 
echo "Đã xảy ra lỗi khi xóa sản phẩm."; 
} 
}

public function deleteImage($imageId) {
    $imagePath = $this->productModel->deleteImage($imageId);
    // Xóa file vật lý
    if ($imagePath && file_exists($imagePath)) {
        unlink($imagePath);
    }
    // Redirect hoặc JSON response
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => true]);
    } else {
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/Product'));
    }
} 
private function uploadImage($file) { 
$target_dir = "uploads/images/"; 
if (!is_dir($target_dir)) { 
mkdir($target_dir, 0777, true); 
} 
$imageFileType = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
$target_file = $target_dir . time() . '_' . uniqid() . '.' . $imageFileType; 
$check = getimagesize($file["tmp_name"]); 
if ($check === false) { 
throw new Exception("File không phải là hình ảnh."); 
} 
if ($file["size"] > 10 * 1024 * 1024) { 
throw new Exception("Hình ảnh có kích thước quá lớn."); 
} 
if (!in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) { 
throw new Exception("Chỉ cho phép các định dạng JPG, JPEG, PNG và GIF."); 
} 
if (!move_uploaded_file($file["tmp_name"], $target_file)) { 
throw new Exception("Có lỗi xảy ra khi tải lên hình ảnh."); 
} 
return $target_file; 
} 
private function uploadVideo($file) { 
$target_dir = "uploads/videos/"; 
if (!is_dir($target_dir)) { 
mkdir($target_dir, 0777, true); 
} 
$target_file = $target_dir . time() . '_' . basename($file["name"]); 
$videoFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION)); 
if ($file["size"] > 50 * 1024 * 1024) { 
throw new Exception("Video có kích thước quá lớn (tối đa 50MB)."); 
} 
if (!in_array($videoFileType, ["mp4", "webm", "ogg"])) { 
throw new Exception("Chỉ cho phép các định dạng MP4, WEBM và OGG."); 
} 
if (!move_uploaded_file($file["tmp_name"], $target_file)) { 
throw new Exception("Có lỗi xảy ra khi tải lên video."); 
} 
return $target_file; 
} 
public function addToCart($id) { 
$product = $this->productModel->getProductById($id); 
if (!$product) { 
echo "Không tìm thấy sản phẩm."; 
return; 
} 
if (!isset($_SESSION['cart'])) { 
$_SESSION['cart'] = []; 
} 
if (isset($_SESSION['cart'][$id])) { 
$_SESSION['cart'][$id]['quantity']++; 
} else { 
} 
$_SESSION['cart'][$id] = [ 
'name' => $product->name, 
'price' => $product->price, 
'quantity' => 1, 
'image' => $product->image 
]; 
header('Location: /Product/cart'); 
} 
public function list() { 
$products = $this->productModel->getProducts();
foreach ($products as $product) {
    $product->images = $this->productModel->getImagesByProductId($product->id);
}
require_once 'app/views/product/list.php'; 
} 
} 
?> 