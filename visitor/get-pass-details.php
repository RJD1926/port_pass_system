<?php
// Include database connection
require_once 'includes/db_connect.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'unauthorized', 'message' => 'Session expired. Please log in again.']);
    exit;
}

$visitor_id = $_SESSION['user_id'];

if (isset($_GET['pass_number'])) {
    $pass_number = trim($_GET['pass_number']);
    
    if (empty($pass_number)) {
        echo json_encode(['status' => 'error', 'message' => 'Please enter a pass number.']);
        exit;
    }

    try {
        // Query the passes table and join the users table
        $query = "SELECT p.*, v.name as full_name, v.email, v.phone, v.id_proof_type, v.id_proof_number 
                  FROM passes p 
                  JOIN users v ON p.visitor_id = v.id 
                  WHERE p.pass_number = ? AND p.visitor_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$pass_number, $visitor_id]);
        $pass = $stmt->fetch();

        if ($pass) {
            // Format dates for display
            $pass['start_date_formatted'] = date('d-m-Y', strtotime($pass['start_date']));
            $pass['end_date_formatted'] = date('d-m-Y', strtotime($pass['end_date']));
            $pass['applied_at_formatted'] = date('d-m-Y H:i', strtotime($pass['applied_at']));
            $pass['status_lower'] = strtolower($pass['status']);
            
            echo json_encode([
                'status' => 'success',
                'pass' => $pass
            ]);
        } else {
            echo json_encode([
                'status' => 'not_found',
                'message' => 'No pass found with reference number "' . htmlspecialchars($pass_number) . '" matching your account.'
            ]);
        }
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Database error occurred. Please try again.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Pass number parameter missing.']);
}
?>
