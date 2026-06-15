<?php
require_once '../../config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

$user_id = $_SESSION['user_id'];
$type = $_GET['type'] ?? 'received'; // 'received' (as seller) or 'sent' (as buyer)

try {
    if ($type === 'received') {
        $stmt = $pdo->prepare("
            SELECT o.*, p.name as product_name, u.full_name as buyer_name, pi.image_url
            FROM offers o
            JOIN products p ON o.product_id = p.id
            JOIN users u ON o.buyer_id = u.id
            LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_main = 1
            WHERE o.seller_id = ?
            ORDER BY o.created_at DESC
        ");
    } else {
        $stmt = $pdo->prepare("
            SELECT o.*, p.name as product_name, u.full_name as seller_name, pi.image_url
            FROM offers o
            JOIN products p ON o.product_id = p.id
            JOIN users u ON o.seller_id = u.id
            LEFT JOIN product_images pi ON p.id = pi.product_id AND pi.is_main = 1
            WHERE o.buyer_id = ?
            ORDER BY o.created_at DESC
        ");
    }

    $stmt->execute([$user_id]);
    $offers = $stmt->fetchAll();

    echo json_encode(['success' => true, 'offers' => $offers]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
