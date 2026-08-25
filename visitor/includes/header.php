<?php
// Header file containing navigation and Bootstrap assets
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Detect subfolder nesting depth
$path_prefix = '';
$dir = basename(dirname($_SERVER['PHP_SELF']));
if (in_array($dir, ['visitor'])) {
    $path_prefix = '../';
}

// Helper function to check if the current page is active
function isActive($pageName) {
    $current_page = basename($_SERVER['PHP_SELF']);
    return ($current_page === $pageName) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Port Pass Management System - Visitor Portal</title>
    <!-- SEO Meta Tags -->
    <meta name="description" content="Secure, streamlined Visitor Pass registration, tracking, and authorization system for harbor and port security management.">
    <meta name="author" content="BCA Student final year project">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?php echo $path_prefix; ?>css/style.css" rel="stylesheet">
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark no-print">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?php echo isset($_SESSION['user_id']) ? $path_prefix . 'visitor/dashboard.php' : $path_prefix . 'login.php'; ?>">
            <?php include $path_prefix . 'includes/logo.php'; ?>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                <!-- <li class="nav-item">
                    <a class="nav-link <?php echo isActive('about.php'); ?>" href="<?php echo $path_prefix; ?>about.php">
                        <i class="bi bi-info-circle me-1"></i> About Us
                    </a>
                </li> -->
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- Logged In Visitor Links -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('dashboard.php'); ?>" href="<?php echo $path_prefix; ?>visitor/dashboard.php">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('apply-pass.php'); ?>" href="<?php echo $path_prefix; ?>visitor/apply-pass.php">
                            <i class="bi bi-file-earmark-plus me-1"></i> Apply Pass
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('my-pass.php'); ?>" href="<?php echo $path_prefix; ?>visitor/my-pass.php">
                            <i class="bi bi-journal-text me-1"></i> My Passes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('pass-status.php'); ?>" href="<?php echo $path_prefix; ?>visitor/pass-status.php">
                            <i class="bi bi-search me-1"></i> Pass Status
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('profile.php'); ?>" href="<?php echo $path_prefix; ?>visitor/profile.php">
                            <i class="bi bi-person-circle me-1"></i> Profile
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <span class="navbar-text me-3 d-inline-block text-white-50">
                            Welcome, <strong class="text-white"><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light btn-sm px-3 py-1 mt-2 mt-lg-0" href="<?php echo $path_prefix; ?>logout.php">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </a>
                    </li>
                <?php else: ?>
                    <!-- Logged Out Links -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo isActive('login.php'); ?>" href="<?php echo $path_prefix; ?>login.php">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-info btn-sm text-white px-3 py-1 fw-semibold mt-2 mt-lg-0" href="<?php echo $path_prefix; ?>register.php">
                            <i class="bi bi-person-plus me-1"></i> Register
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Page Content Container -->
<main class="py-4">
    <div class="container">
