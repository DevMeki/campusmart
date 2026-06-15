<?php
require_once '../../config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    // 1. Get stats
    // Active Listings
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM products WHERE seller_id = ? AND status = 'Available'");
    $stmt->execute([$user_id]);
    $active_listings = $stmt->fetch()['count'];

    // Total Sales
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM products WHERE seller_id = ? AND status = 'Sold'");
    $stmt->execute([$user_id]);
    $total_sales = $stmt->fetch()['count'];

    // Total Earnings
    $stmt = $pdo->prepare("SELECT SUM(price) as earnings FROM products WHERE seller_id = ? AND status = 'Sold'");
    $stmt->execute([$user_id]);
    $total_earnings = $stmt->fetch()['earnings'] ?? 0;

    // Balance
    $stmt = $pdo->prepare("SELECT balance FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $balance = $stmt->fetch()['balance'] ?? 0.00;

    // 2. Get active products
    $stmt = $pdo->prepare("
        SELECT p.*, c.name as category_name, 
        (SELECT image_url FROM product_images WHERE product_id = p.id AND is_main = 1 LIMIT 1) as image_url
        FROM products p 
        JOIN categories c ON p.category_id = c.id
        WHERE p.seller_id = ? AND p.status = 'Available'
        ORDER BY p.created_at DESC LIMIT 5
    ");
    $stmt->execute([$user_id]);
    $products = $stmt->fetchAll();

    // 3. Get sold products
    $stmt = $pdo->prepare("
        SELECT p.*, c.name as category_name, 
        (SELECT image_url FROM product_images WHERE product_id = p.id AND is_main = 1 LIMIT 1) as image_url
        FROM products p 
        JOIN categories c ON p.category_id = c.id
        WHERE p.seller_id = ? AND p.status = 'Sold'
        ORDER BY p.created_at DESC LIMIT 5
    ");
    $stmt->execute([$user_id]);
    $sold_products = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'stats' => [
            'active_listings' => $active_listings,
            'total_sales' => $total_sales,
            'total_earnings' => number_format($total_earnings),
            'balance' => number_format($balance, 2)
        ],
        'products' => $products,
        'sold_products' => $sold_products
    ]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
