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
        // 1. Get image paths before deleting
        $stmt = $pdo->prepare("SELECT image_url FROM product_images WHERE product_id = ?");
        $stmt->execute([$product_id]);
        $images = $stmt->fetchAll(PDO::FETCH_COLUMN);

        // 2. Ensure the product belongs to the user and delete it
        // (This will automatically delete rows in product_images due to ON DELETE CASCADE)
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ? AND seller_id = ?");
        $stmt->execute([$product_id, $user_id]);

        if ($stmt->rowCount() > 0) {
            // 3. Delete physical files
            foreach ($images as $img_path) {
                $full_path = '../../' . $img_path;
                if (file_exists($full_path)) {
                    unlink($full_path);
                }
            }
            echo json_encode(['success' => true, 'message' => 'Product and associated images deleted successfully!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Product not found or unauthorized.']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
