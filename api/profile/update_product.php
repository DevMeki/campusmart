<?php
require_once '../../config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'] ?? '';
    $name = $_POST['name'] ?? '';
    $category_id = $_POST['category_id'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? '';
    $condition = $_POST['condition'] ?? '';
    $is_negotiable = isset($_POST['is_negotiable']) ? 1 : 0;
    $landmark_id = !empty($_POST['landmark_id']) ? $_POST['landmark_id'] : null;

    if (empty($product_id) || empty($name) || empty($category_id) || empty($price) || empty($condition)) {
        echo json_encode(['success' => false, 'message' => 'Please fill all required fields.']);
        exit;
    }

    try {
        $pdo->beginTransaction();

        // 1. Verify ownership and update product
        $stmt = $pdo->prepare("
            UPDATE products 
            SET name = ?, category_id = ?, description = ?, price = ?, `condition` = ?, is_negotiable = ?, landmark_id = ?
            WHERE id = ? AND seller_id = ?
        ");
        $stmt->execute([$name, $category_id, $description, $price, $condition, $is_negotiable, $landmark_id, $product_id, $user_id]);

        if ($stmt->rowCount() === 0) {
            // It's possible rowCount is 0 if nothing changed, but we should check if product exists
            $check = $pdo->prepare("SELECT id FROM products WHERE id = ? AND seller_id = ?");
            $check->execute([$product_id, $user_id]);
            if (!$check->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Product not found or unauthorized.']);
                $pdo->rollBack();
                exit;
            }
        }

        // 2. Handle New Image Uploads (Optional for edit)
        if (isset($_FILES['images'])) {
            $uploaded_images = [];
            $upload_dir = '../../uploads/products/';
            $files = $_FILES['images'];
            $count = is_array($files['name']) ? count($files['name']) : 0;

            for ($i = 0; $i < $count; $i++) {
                if ($files['error'][$i] === 0) {
                    $ext = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));
                    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
                    if (in_array($ext, $allowed)) {
                        $filename = uniqid('prod_') . '_' . time() . '.' . $ext;
                        if (move_uploaded_file($files['tmp_name'][$i], $upload_dir . $filename)) {
                            $image_url = 'uploads/products/' . $filename;
                            $stmt = $pdo->prepare("INSERT INTO product_images (product_id, image_url, is_main) VALUES (?, ?, 0)");
                            $stmt->execute([$product_id, $image_url]);
                        }
                    }
                }
            }
        }

        $pdo->commit();

        echo json_encode(['success' => true, 'message' => 'Product updated successfully!', 'redirect' => 'dashboard.php']);

    } catch (PDOException $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
