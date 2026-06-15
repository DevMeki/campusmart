<?php
require_once '../config.php';

header('Content-Type: application/json');

try {
    // Get categories
    $categories = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC")->fetchAll();

    // Get landmarks for the user's university if logged in
    $landmarks = [];
    if (isset($_SESSION['university_id'])) {
        $stmt = $pdo->prepare("SELECT id, name FROM university_landmarks WHERE university_id = ? ORDER BY name ASC");
        $stmt->execute([$_SESSION['university_id']]);
        $landmarks = $stmt->fetchAll();
    }

    echo json_encode([
        'success' => true,
        'categories' => $categories,
        'landmarks' => $landmarks
    ]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
