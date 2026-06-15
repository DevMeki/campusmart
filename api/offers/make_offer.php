<?php
require_once '../../config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to make an offer.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'] ?? '';
    $offer_price = $_POST['offer_price'] ?? '';
    $buyer_id = $_SESSION['user_id'];

    if (empty($product_id) || empty($offer_price)) {
        echo json_encode(['success' => false, 'message' => 'Product ID and Offer Price are required.']);
        exit;
    }

    try {
        // 1. Get product info and seller_id
        $stmt = $pdo->prepare("SELECT seller_id, name, is_negotiable FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();

        if (!$product) {
            echo json_encode(['success' => false, 'message' => 'Product not found.']);
            exit;
        }

        if (!$product['is_negotiable']) {
            echo json_encode(['success' => false, 'message' => 'This product is not negotiable.']);
            exit;
        }

        if ($product['seller_id'] == $buyer_id) {
            echo json_encode(['success' => false, 'message' => 'You cannot make an offer on your own product.']);
            exit;
        }

        // 2. Create the offer
        $stmt = $pdo->prepare("INSERT INTO offers (product_id, buyer_id, seller_id, offer_price, status) VALUES (?, ?, ?, ?, 'Pending')");
        $stmt->execute([$product_id, $buyer_id, $product['seller_id'], $offer_price]);

        // 3. Notify the seller
        $notif_msg = "You have a new offer of ₦" . number_format($offer_price) . " for your item '" . $product['name'] . "'.";
        $stmt = $pdo->prepare("INSERT INTO notifications (user_id, type, message, link) VALUES (?, 'offer', ?, ?)");
        $stmt->execute([$product['seller_id'], $notif_msg, 'profile/offers.php']);

        echo json_encode(['success' => true, 'message' => 'Offer sent successfully!']);

    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
