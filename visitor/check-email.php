<?php
// Include database connection
require_once 'includes/db_connect.php';

header('Content-Type: application/json');

if (isset($_GET['email'])) {
    $email = trim($_GET['email']);
    
    if (empty($email)) {
        echo json_encode(['status' => 'empty', 'message' => 'Email address is required.']);
        exit;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'invalid', 'message' => 'Please enter a valid email address.']);
        exit;
    }

    try {
        // Query the users table for email
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            echo json_encode(['status' => 'taken', 'message' => 'This email address is already registered.']);
        } else {
            echo json_encode(['status' => 'available', 'message' => 'Email address is available.']);
        }
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Database error occurred. Please try again.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Email parameters missing.']);
}
?>
