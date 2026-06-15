<?php
require_once '../../config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $offer_id = $_POST['offer_id'] ?? '';
    $action = $_POST['action'] ?? ''; // 'accept', 'reject', 'complete'

    if (empty($offer_id) || empty($action)) {
        echo json_encode(['success' => false, 'message' => 'Offer ID and action are required.']);
        exit;
    }

    try {
        $pdo->beginTransaction();

        // 1. Get offer details
        $stmt = $pdo->prepare("SELECT o.*, p.name as product_name, p.status as product_status FROM offers o JOIN products p ON o.product_id = p.id WHERE o.id = ? FOR UPDATE");
        $stmt->execute([$offer_id]);
        $offer = $stmt->fetch();

        if (!$offer) {
            echo json_encode(['success' => false, 'message' => 'Offer not found.']);
            $pdo->rollBack();
            exit;
        }

        if ($action === 'accept' || $action === 'reject') {
            // Must be the seller
            if ($offer['seller_id'] != $user_id) {
                echo json_encode(['success' => false, 'message' => 'Unauthorized action.']);
                $pdo->rollBack();
                exit;
            }

            if ($offer['status'] !== 'Pending') {
                echo json_encode(['success' => false, 'message' => 'Only pending offers can be accepted or rejected.']);
                $pdo->rollBack();
                exit;
            }

            $new_status = ($action === 'accept') ? 'Accepted' : 'Rejected';
            $stmt = $pdo->prepare("UPDATE offers SET status = ? WHERE id = ?");
            $stmt->execute([$new_status, $offer_id]);

            // Notify buyer
            $notif_msg = "Your offer for '" . $offer['product_name'] . "' has been " . strtolower($new_status) . "!";
            $stmt = $pdo->prepare("INSERT INTO notifications (user_id, type, message, link) VALUES (?, 'offer', ?, ?)");
            $stmt->execute([$offer['buyer_id'], $notif_msg, 'profile/offers.php']);

            $pdo->commit();
            echo json_encode(['success' => true, 'message' => "Offer $new_status successfully."]);

        } elseif ($action === 'complete') {
            // Must be the buyer
            if ($offer['buyer_id'] != $user_id) {
                echo json_encode(['success' => false, 'message' => 'Unauthorized action.']);
                $pdo->rollBack();
                exit;
            }

            if ($offer['status'] !== 'Accepted') {
                echo json_encode(['success' => false, 'message' => 'Only accepted offers can be completed.']);
                $pdo->rollBack();
                exit;
            }

            if ($offer['product_status'] !== 'Available') {
                echo json_encode(['success' => false, 'message' => 'Product is no longer available.']);
                $pdo->rollBack();
                exit;
            }

            // 2. Mark product as Sold
            $stmt = $pdo->prepare("UPDATE products SET status = 'Sold' WHERE id = ?");
            $stmt->execute([$offer['product_id']]);

            // 3. Mark offer as Completed
            $stmt = $pdo->prepare("UPDATE offers SET status = 'Completed' WHERE id = ?");
            $stmt->execute([$offer_id]);

            // 4. Update seller balance
            $stmt = $pdo->prepare("UPDATE users SET balance = balance + ? WHERE id = ?");
            $stmt->execute([$offer['offer_price'], $offer['seller_id']]);

            // 5. Notify seller
            $notif_msg = "Item '" . $offer['product_name'] . "' has been purchased for ₦" . number_format($offer['offer_price']) . " via your accepted offer!";
            $stmt = $pdo->prepare("INSERT INTO notifications (user_id, type, message) VALUES (?, 'sale', ?)");
            $stmt->execute([$offer['seller_id'], $notif_msg]);

            $pdo->commit();
            echo json_encode(['success' => true, 'message' => 'Purchase completed successfully!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid action.']);
            $pdo->rollBack();
        }

    } catch (PDOException $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
