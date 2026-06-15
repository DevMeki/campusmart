<?php
require_once '../../config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'] ?? '';
    $department = $_POST['department'] ?? '';
    $level = $_POST['level'] ?? '';

    if (empty($full_name)) {
        echo json_encode(['success' => false, 'message' => 'Full name is required.']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("UPDATE users SET full_name = ?, department = ?, level = ? WHERE id = ?");
        $stmt->execute([$full_name, $department, $level, $user_id]);

        // Update session name
        $_SESSION['full_name'] = $full_name;

        echo json_encode(['success' => true, 'message' => 'Profile updated successfully!']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
