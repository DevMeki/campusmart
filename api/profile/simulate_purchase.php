<?php
require_once '../../config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to make a purchase.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'] ?? '';

    if (empty($product_id)) {
        echo json_encode(['success' => false, 'message' => 'Product ID is required.']);
        exit;
    }

    try {
        $pdo->beginTransaction();

        // 1. Get product info
        $stmt = $pdo->prepare("SELECT seller_id, price, status, name FROM products WHERE id = ? FOR UPDATE");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();

        if (!$product) {
            echo json_encode(['success' => false, 'message' => 'Product not found.']);
            $pdo->rollBack();
            exit;
        }

        if ($product['status'] !== 'Available') {
            echo json_encode(['success' => false, 'message' => 'Product is no longer available.']);
            $pdo->rollBack();
            exit;
        }

        // 2. Mark as Sold
        $stmt = $pdo->prepare("UPDATE products SET status = 'Sold' WHERE id = ?");
        $stmt->execute([$product_id]);

        // 3. Update seller balance
        $stmt = $pdo->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
        $stmt->execute([$product['price'], $product['seller_id']]);

        // 4. Notify seller
        $notif_msg = "Your item '" . $product['name'] . "' has been purchased for ₦" . number_format($product['price']) . "!";
        $stmt = $pdo->prepare("INSERT INTO notifications (user_id, type, message) VALUES (?, 'sale', ?)");
        $stmt->execute([$product['seller_id'], $notif_msg]);

        $pdo->commit();

        echo json_encode(['success' => true, 'message' => 'Transaction successful! You have purchased this item.']);

    } catch (PDOException $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
