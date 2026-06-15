<?php
require_once '../../config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    // Fetch sold products
    $stmt = $pdo->prepare("
        SELECT p.*, c.name as category_name,
        (SELECT image_url FROM product_images WHERE product_id = p.id AND is_main = 1 LIMIT 1) as image_url
        FROM products p
        JOIN categories c ON p.category_id = c.id
        WHERE p.seller_id = ? AND p.status = 'Sold'
        ORDER BY p.created_at DESC
    ");
    $stmt->execute([$user_id]);
    $sales = $stmt->fetchAll();

    // Calculate total revenue
    $rev_stmt = $pdo->prepare("SELECT SUM(price) FROM products WHERE seller_id = ? AND status = 'Sold'");
    $rev_stmt->execute([$user_id]);
    $total_revenue = $rev_stmt->fetchColumn() ?: 0;

    echo json_encode([
        'success' => true, 
        'sales' => $sales,
        'total_revenue' => $total_revenue,
        'total_count' => count($sales)
    ]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
