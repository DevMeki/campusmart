<?php
require_once '../../config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $category_id = $_POST['category_id'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? '';
    $condition = $_POST['condition'] ?? '';
    $is_negotiable = isset($_POST['is_negotiable']) ? 1 : 0;
    $landmark_id = !empty($_POST['landmark_id']) ? $_POST['landmark_id'] : null;
    $university_id = $_SESSION['university_id'] ?? null;

    if (!$university_id) {
        echo json_encode(['success' => false, 'message' => 'University context missing. Please log in again.']);
        exit;
    }

    if (empty($name) || empty($category_id) || empty($price) || empty($condition)) {
        echo json_encode(['success' => false, 'message' => 'Please fill all required fields.']);
        exit;
    }

    // Handle Image Uploads
    $uploaded_images = [];
    $upload_dir = '../../uploads/products/';
    
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    if (isset($_FILES['images'])) {
        $files = $_FILES['images'];
        // In PHP, if multiple files are uploaded with name="images[]", 
        // $_FILES['images']['name'] is an array.
        $count = is_array($files['name']) ? count($files['name']) : 0;

        for ($i = 0; $i < $count; $i++) {
            if ($files['error'][$i] === 0) {
                $ext = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'webp'];
                
                if (!in_array($ext, $allowed)) {
                    continue; // Skip invalid types
                }

                $filename = uniqid('prod_') . '_' . time() . '.' . $ext;
                $target = $upload_dir . $filename;

                if (move_uploaded_file($files['tmp_name'][$i], $target)) {
                    $uploaded_images[] = 'uploads/products/' . $filename;
                }
            }
        }
    }

    if (empty($uploaded_images)) {
        echo json_encode(['success' => false, 'message' => 'At least one valid image is required.']);
        exit;
    }

    try {
        $pdo->beginTransaction();

        // 1. Insert product
        $stmt = $pdo->prepare("INSERT INTO products (seller_id, category_id, university_id, landmark_id, name, description, price, `condition`, is_negotiable) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $category_id, $university_id, $landmark_id, $name, $description, $price, $condition, $is_negotiable]);
        
        $product_id = $pdo->lastInsertId();

        // 2. Insert images
        foreach ($uploaded_images as $index => $image_url) {
            $is_main = ($index === 0) ? 1 : 0;
            $stmt = $pdo->prepare("INSERT INTO product_images (product_id, image_url, is_main) VALUES (?, ?, ?)");
            $stmt->execute([$product_id, $image_url, $is_main]);
        }

        $pdo->commit();

        echo json_encode(['success' => true, 'message' => 'Product listed successfully!', 'redirect' => 'dashboard.php']);

    } catch (PDOException $e) {
        $pdo->rollBack();
        // Clean up uploaded files on failure
        foreach ($uploaded_images as $img) {
            @unlink('../../' . $img);
        }
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
