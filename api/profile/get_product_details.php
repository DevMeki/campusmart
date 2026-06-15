<?php
require_once '../../config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = $_GET['id'] ?? '';

if (empty($product_id)) {
    echo json_encode(['success' => false, 'message' => 'Product ID is required.']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT p.*, 
        (SELECT GROUP_CONCAT(image_url) FROM product_images WHERE product_id = p.id) as images
        FROM products p 
        WHERE p.id = ? AND p.seller_id = ?
    ");
    $stmt->execute([$product_id, $user_id]);
    $product = $stmt->fetch();

    if ($product) {
        $product['images'] = $product['images'] ? explode(',', $product['images']) : [];
        echo json_encode(['success' => true, 'product' => $product]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Product not found.']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
