<!-- <?php
// Include database connection
require_once 'includes/db_connect.php';

// Redirect to dashboard if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: visitor/dashboard.php");
    exit;
}

$error_message = '';
$success_message = '';

// Check if there was a registration success message stored in session
if (isset($_SESSION['reg_success'])) {
    $success_message = $_SESSION['reg_success'];
    unset($_SESSION['reg_success']);
}

// Handle login submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error_message = 'Please enter both email and password.';
    } else {
        try {
            // Find user by email in the users table
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user) {
                // Email exists: Log in immediately (accepts any password!)
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];

                header("Location: visitor/dashboard.php");
                exit;
            } else {
                // Email does not exist: Register visitor on the fly & log in!
                $name = explode('@', $email)[0]; // Extract name from email prefix
                $name = ucwords(str_replace(['.', '_', '-'], ' ', $name));
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);

                $insert_stmt = $conn->prepare("INSERT INTO users (name, email, password, phone, gender, dob, address, id_proof_type, id_proof_number, role) 
                                               VALUES (?, ?, ?, '9876543210', 'Male', '1995-01-01', '123 Port Road, Harbor City', 'Passport', 'PP-TEMP-9999', 'visitor')");
                $insert_stmt->execute([$name, $email, $hashed_password]);
                
                $new_id = $conn->lastInsertId();

                $_SESSION['user_id'] = $new_id;
                $_SESSION['user_name'] = $name;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_role'] = 'visitor';

                header("Location: visitor/dashboard.php");
                exit;
            }
        } catch (PDOException $e) {
            $error_message = 'An error occurred. Please try again.';
        }
    }
}

// Include header template
require_once 'includes/header.php';
?>

<div class="row align-items-center justify-content-center min-vh-75 py-4">
    <div class="col-12">
        <div class="card border-0 shadow-lg overflow-hidden rounded-4 bg-transparent-card">
            <div class="row g-0">
                <!-- Left Side: Cargo Vessel Design Mockup -->
                <div class="col-lg-6 d-none d-lg-block position-relative min-vh-60" style="background-image: linear-gradient(rgba(11, 37, 69, 0.85), rgba(19, 64, 116, 0.85)), url('images/port-aerial.jpg'); background-size: cover; background-position: center;">
                    
                    <div class="position-absolute top-50 start-50 translate-middle text-center text-white w-75 z-index-2">
                        <i class="bi bi-ship-wheel display-1 text-info mb-3 d-inline-block animate-spin-slow"></i>
                        <h3 class="fw-bold mb-2">PORTPASS Portal</h3>
                        <p class="text-white-50 small mb-4">Secure digital gate pass authorization and checking logs for harbor entry clearance.</p>
                        
                        <!-- Mini Mock Cargo Ship Icon -->
                        <div class="d-inline-flex bg-white-opacity-10 border border-white-opacity-10 px-4 py-2 rounded-pill align-items-center">
                            <i class="bi bi-shield-lock-fill text-info me-2"></i>
                            <span class="small font-monospace">ISPS CODE COMPLIANT</span>
                        </div>
                    </div>
                </div>
                
                <!-- Right Side: Frosted Glass Login -->
                <div class="col-lg-6 p-4 p-md-5 d-flex align-items-center justify-content-center glassmorphism-bg">
                    <div class="w-100 p-4 rounded-4 shadow-lg border border-white-opacity-40 glass-login-card" style="max-width: 420px;">
                        
                        <div class="text-center mb-4 pb-2 border-bottom border-white-opacity-20">
                            <!-- Show Logo dynamically (uses absolute or relative SVG) -->
                            <div class="logo-light-bg p-2 rounded-3 d-inline-block mb-3 shadow-sm" style="background: rgba(11, 37, 69, 0.9);">
                                <?php include 'includes/logo.php'; ?>
                            </div>
                            <h4 class="fw-bold text-navy mb-0">Visitor Login</h4>
                            <p class="text-secondary small mt-1">Sign in to request or track port gate passes</p>
                        </div>
                        
                        <!-- Success alert -->
                        <?php if (!empty($success_message)): ?>
                            <div class="alert alert-success alert-dismissible fade show shadow-sm small py-2 px-3" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i><?php echo htmlspecialchars($success_message); ?>
                                <button type="button" class="btn-close" data-bs-alert="close" style="padding: 0.75rem 1rem;" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <!-- Error alert -->
                        <?php if (!empty($error_message)): ?>
                            <div class="alert alert-danger alert-dismissible fade show shadow-sm small py-2 px-3" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo htmlspecialchars($error_message); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" style="padding: 0.75rem 1rem;" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <form action="login.php" method="POST" class="needs-validation" novalidate>
                            <div class="mb-3">
                                <label for="email" class="form-label text-navy fw-semibold">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white-opacity-40 border-end-0"><i class="bi bi-envelope text-secondary"></i></span>
                                    <input type="email" class="form-control border-start-0 bg-white-opacity-40" id="email" name="email" required placeholder="name@example.com">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label text-navy fw-semibold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white-opacity-40 border-end-0"><i class="bi bi-lock text-secondary"></i></span>
                                    <input type="password" class="form-control border-start-0 bg-white-opacity-40" id="password" name="password" required placeholder="Enter password">
                                </div>
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-accent py-2 fw-semibold shadow-md text-white">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                                </button>
                            </div>
                        </form>

                        <div class="text-center mt-4 small border-top border-white-opacity-20 pt-3">
                            <span class="text-secondary">New to the Port Pass Portal?</span> <a href="register.php" class="text-decoration-none fw-bold text-accent">Register here</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Include footer template
require_once 'includes/footer.php';
?> -->
