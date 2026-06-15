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

    if (empty($product_id)) {
        echo json_encode(['success' => false, 'message' => 'Product ID is required.']);
        exit;
    }

    try {
        $pdo->beginTransaction();

        // 1. Get product price and ensure it belongs to the user and is Available
        $stmt = $pdo->prepare("SELECT price, status FROM products WHERE id = ? AND seller_id = ? FOR UPDATE");
        $stmt->execute([$product_id, $user_id]);
        $product = $stmt->fetch();

        if (!$product) {
            echo json_encode(['success' => false, 'message' => 'Product not found or access denied.']);
            $pdo->rollBack();
            exit;
        }

        if ($product['status'] !== 'Available') {
            echo json_encode(['success' => false, 'message' => 'Product is already ' . $product['status'] . '.']);
            $pdo->rollBack();
            exit;
        }

        $price = $product['price'];

        // 2. Update product status to Sold
        $stmt = $pdo->prepare("UPDATE products SET status = 'Sold' WHERE id = ?");
        $stmt->execute([$product_id]);

        // 3. Update user balance
        $stmt = $pdo->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
        $stmt->execute([$price, $user_id]);

        $pdo->commit();

        echo json_encode(['success' => true, 'message' => 'Product marked as sold and balance updated!']);

    } catch (PDOException $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
