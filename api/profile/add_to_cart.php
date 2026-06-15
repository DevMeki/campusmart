<?php
require_once '../../config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to add items to cart.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'] ?? 0;

    if (!$product_id) {
        echo json_encode(['success' => false, 'message' => 'Invalid product.']);
        exit;
    }

    try {
        // Check if product exists and is available
        $check = $pdo->prepare("SELECT id FROM products WHERE id = ? AND status = 'Available'");
        $check->execute([$product_id]);
        if (!$check->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Product is no longer available.']);
            exit;
        }

        // Insert or update quantity
        $stmt = $pdo->prepare("
            INSERT INTO cart (user_id, product_id, quantity) 
            VALUES (?, ?, 1) 
            ON DUPLICATE KEY UPDATE quantity = quantity + 1
        ");
        $stmt->execute([$user_id, $product_id]);

        echo json_encode(['success' => true, 'message' => 'Added to cart successfully!']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
