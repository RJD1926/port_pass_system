<?php
// Database connection configuration using PDO
// Suitable for XAMPP default settings

$host = 'localhost';
$db_name = 'port_pass_db';
$username = 'root';
$password = ''; // Default XAMPP password is empty

try {
    // Create PDO connection
    $conn = new PDO("mysql:host=$host;dbname=$db_name;charset=utf8mb4", $username, $password);
    
    // Set error mode to exception to catch errors easily
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Set default fetch mode to associative array
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    // In case of connection failure, show a user-friendly message
    // You should create the database 'port_pass_db' in phpMyAdmin first
    die("<div style='padding: 20px; font-family: sans-serif; background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 5px; margin: 20px;'>
            <strong>Database Connection Error:</strong> " . htmlspecialchars($e->getMessage()) . "<br><br>
            <em>Please make sure your XAMPP MySQL server is running and the database 'port_pass_db' has been imported using the <code>database.sql</code> file.</em>
         </div>");
}

// Start PHP session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
