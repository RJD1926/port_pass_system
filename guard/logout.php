<?php
// Start PHP session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Unset all session variables
$_SESSION = array();

// Destroy session cookie if set
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy session
session_destroy();

// Restart a temporary session to provide a success log-out message
session_start();
$_SESSION['reg_success'] = "You have been logged out successfully.";

// Redirect to login page
header("Location: ../home/login.php");
exit;
?>
