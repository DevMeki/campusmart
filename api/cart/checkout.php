<?php
require_once '../../config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to checkout.']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    $pdo->beginTransaction();

    // 1. Get all items in the user's cart
    $stmt = $pdo->prepare("
        SELECT c.product_id, p.price, p.seller_id, p.name 
        FROM cart c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = ? AND p.status = 'Available'
    ");
    $stmt->execute([$user_id]);
    $items = $stmt->fetchAll();

    if (empty($items)) {
        echo json_encode(['success' => false, 'message' => 'Your cart is empty or items are no longer available.']);
        $pdo->rollBack();
        exit;
    }

    foreach ($items as $item) {
        // 2. Mark product as Sold
        $stmt = $pdo->prepare("UPDATE products SET status = 'Sold' WHERE id = ?");
        $stmt->execute([$item['product_id']]);

        // 3. Update seller balance
        $stmt = $pdo->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
        $stmt->execute([$item['price'], $item['seller_id']]);

        // 4. Notify seller
        $notif_msg = "Your item '" . $item['name'] . "' has been purchased for ₦" . number_format($item['price']) . "!";
        $stmt = $pdo->prepare("INSERT INTO notifications (user_id, type, message) VALUES (?, 'sale', ?)");
        $stmt->execute([$item['seller_id'], $notif_msg]);
    }

    // 5. Clear the user's cart
    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->execute([$user_id]);

    $pdo->commit();

    echo json_encode(['success' => true, 'message' => 'Checkout successful! All items in your cart have been purchased.']);

} catch (PDOException $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
