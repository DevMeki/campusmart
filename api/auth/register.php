<?php
require_once '../../config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $university_slug = $_POST['university'] ?? '';
    $reg_number = $_POST['reg_number'] ?? '';
    $password = $_POST['password'] ?? '';

    $confirm_password = $_POST['confirm_password'] ?? '';

    // Basic validation
    if (empty($full_name) || empty($email) || empty($university_slug) || empty($reg_number) || empty($password) || empty($confirm_password)) {
        echo json_encode(['success' => false, 'message' => 'Please fill all required fields.']);
        exit;
    }

    if ($password !== $confirm_password) {
        echo json_encode(['success' => false, 'message' => 'Passwords do not match.']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Invalid email format.']);
        exit;
    }

    try {
        // 1. Get university ID from slug
        $stmt = $pdo->prepare("SELECT id FROM universities WHERE slug = ?");
        $stmt->execute([$university_slug]);
        $university = $stmt->fetch();

        if (!$university) {
            echo json_encode(['success' => false, 'message' => 'Invalid university selected.']);
            exit;
        }

        $university_id = $university['id'];

        // 2. Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Email already registered.']);
            exit;
        }

        // 3. Check if registration number already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE registration_number = ?");
        $stmt->execute([$reg_number]);
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Registration number already exists.']);
            exit;
        }

        // 4. Hash password
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // 5. Insert user
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, university_id, registration_number, password_hash) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$full_name, $email, $university_id, $reg_number, $password_hash]);

        $user_id = $pdo->lastInsertId();

        // 6. Set session
        $_SESSION['user_id'] = $user_id;
        $_SESSION['full_name'] = $full_name;

        echo json_encode(['success' => true, 'message' => 'Registration successful!', 'redirect' => 'marketplace.php']);

    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
