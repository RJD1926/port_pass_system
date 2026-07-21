<?php
session_start();
include("includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $name = $_POST['name'];
    $company_name = $_POST['company_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $sql = "SELECT * FROM users WHERE email='$email' AND role='$role'";
    $result = mysqli_query($conn, $sql);

    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = $row['role'];

            if ($role == "visitor") {
                header("Location: visitor/dashboard.php");
            } elseif ($role == "guard") {
                header("Location: guard/dashboard.php");
            }
            //  elseif ($role == "admin") {
            //     header("Location: admin/dashboard.php");
            // }
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "No user found with this email and role.";
    }
}
?>
