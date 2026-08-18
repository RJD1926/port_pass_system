<?php
// Include database connection
require_once '../visitor/includes/db_connect.php';

// Redirect to dashboard if already logged in
// if (isset($_SESSION['user_id'])) {
//     header("Location: visitor/dashboard.php");
//     exit;
// }

$error_message = '';
$success_message = '';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate inputs
    // $role = $_POST['role'] ?? '';
    // $full_name = trim($_POST['full_name']);
    // $email = trim($_POST['email']);
    // $phone = trim($_POST['phone']);
    // $gender = $_POST['gender'] ?? '';
    // $dob = $_POST['dob'] ?? '';
    // $address = trim($_POST['address']);
    // $id_proof_type = $_POST['id_proof_type'] ?? '';
    // $id_proof_number = trim($_POST['id_proof_number']);
    // $password = $_POST['password'];
    // $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'] ?? '';
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $address = $_POST['address'] ?? '';
    $id_proof_type = $_POST['id_proof_type'] ?? '';
    $id_proof_number = $_POST['id_proof_number'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';


    // Server-side validation
    if (empty($role) || empty($full_name) || empty($email) || empty($phone) || empty($gender) || empty($dob) || empty($address) || empty($id_proof_type) || empty($id_proof_number) || empty($password)) {
        $error_message = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Invalid email address.';
    } elseif ($password !== $confirm_password) {
        $error_message = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error_message = 'Password must be at least 6 characters long.';
    } else {
        try {
            // Check if email already exists in users table
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error_message = 'This email address is already registered.';
            } else {
                // Hash the password securely
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);

                // Insert new user record
                $insert_query = "INSERT INTO users (role,name, email, password, phone, gender, dob, address, id_proof_type, id_proof_number) 
                                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $insert_stmt = $conn->prepare($insert_query);
                $insert_stmt->execute([
                    $role,
                    $full_name,
                    $email,
                    $hashed_password,
                    $phone,
                    $gender,
                    $dob,
                    $address,
                    $id_proof_type,
                    $id_proof_number
                ]);

                $success_message = 'Registration successful! You can now log in.';
                $_SESSION['reg_success'] = $success_message;

                // Role ke hisaab se redirect
                if ($role === 'visitor') {
                    header("Location: ../visitor/visitor/dashboard.php");
                    exit;
                } elseif ($role === 'guard') {
                    header("Location: ../guard/dashboard1.php");
                    exit;
                } else {
                    header("Location: visitor_register.php"); // fallback
                    exit;
                }

            }
        } catch (PDOException $e) {
            $error_message = 'Error occurred during registration. Please try again: ' . $e->getMessage();
        }
    }
}

// Include header template
require_once '../visitor/includes/header.php';

?>


<div class="row align-items-center justify-content-center min-vh-75 py-4">
    <div class="col-12">
        <div class="card border-0 shadow-lg overflow-hidden rounded-4 bg-transparent-card">
            <div class="row g-0">
                <!-- Left Side Info - Hidden on mobile -->
                <div class="col-lg-4 d-none d-lg-block position-relative" style="background-image: linear-gradient(rgba(11, 37, 69, 0.85), rgba(19, 64, 116, 0.85)), url('images/port-container-ship.jpg'); background-size: cover; background-position: center;">
                    
                    <div class="position-absolute top-50 start-50 translate-middle text-center text-white w-75 z-index-2">
                         <div class="logo-light-bg p-2 rounded-3 d-inline-block mb-3 shadow-sm" style="background: rgba(11, 37, 69, 0.9);">
                                <?php include '../admin/assets/logo.svg'; ?>
                            </div>
                    
                        <i class="bi bi-person-plus-fill display-1 text-info mb-3"></i>
                        <h4 class="fw-bold mb-2">Create Account</h4>
                        <p class="text-white-50 small mb-4">Register in the PORTPASS portal <!--to submit gate clearance requests and print your security passes.--></p>
                        
                        <div class="border border-white-opacity-20 p-3 rounded-3 text-start bg-white-opacity-5">
                            <h6 class="fw-bold text-info"><i class="bi bi-info-circle me-1"></i>Requirements</h6>
                            <ul class="small text-white-50 ps-3 mb-0">
                                <li>Valid email and mobile number</li>
                                <li>Official Government identification (Aadhaar, Passport, Voter ID, etc.)</li>
                                <li>Permanent residential address details</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Right Side Form: Glassmorphism layout -->
                <div class="col-lg-8 p-4 p-md-5 d-flex align-items-center justify-content-center glassmorphism-bg">
                    <div class="w-100 p-4 rounded-4 shadow-lg border border-white-opacity-40 glass-login-card" style="max-width: 720px;">
                        
                        <div class="text-center mb-4 pb-2 border-bottom border-white-opacity-20">
                           
                            <h4 class="fw-bold text-navy mb-0">Registration</h4>
                            <p class="text-secondary small mt-1">Create your portal account </p>
                        </div>
                        
                        <!-- Error Alert -->
                        <?php if (!empty($error_message)): ?>
                            <div class="alert alert-danger alert-dismissible fade show shadow-sm small py-2 px-3 mb-4" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo $error_message; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" style="padding: 0.75rem 1rem;" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <form action="visitor_register.php" method="POST" id="registerForm" class="needs-validation" novalidate>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="register" class="form-label text-navy fw-semibold">Register AS <span class="text-danger">*</span></label>
                                    <select class="form-select" id="role" name="role" required>
                                        <option value="" disabled selected>Select</option>
                                        <option value="visitor" <?php echo (isset($role) && $role === 'visitor') ? 'selected' : ''; ?>>Visitor</option>
                                        <option value="guard" <?php echo (isset($role) && $role === 'guard') ? 'selected' : ''; ?>>Security Guard</option>
                                    </select>
  
                                </div>
                            <!-- Column 1 -->
                                <div class="col-md-6 mb-3">
                                    <label for="full_name" class="form-label text-navy fw-semibold">Full Name <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white-opacity-40"><i class="bi bi-person text-secondary"></i></span>
                                        <input type="text" class="form-control bg-white-opacity-40" id="full_name" name="full_name" required value="<?php echo isset($full_name) ? htmlspecialchars($full_name) : ''; ?>" placeholder="Enter your full name">
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label text-navy fw-semibold">Email Address <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white-opacity-40"><i class="bi bi-envelope text-secondary"></i></span>
                                        <input type="email" class="form-control bg-white-opacity-40" id="email" name="email" required value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>" placeholder="name@example.com">
                                    </div>
                                    <div id="email-feedback" class="small mt-1 d-none"></div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Column 2 -->
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label text-navy fw-semibold">Mobile Number <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white-opacity-40"><i class="bi bi-telephone text-secondary"></i></span>
                                        <input type="tel" class="form-control bg-white-opacity-40" id="phone" name="phone" required pattern="[0-9]{10,15}" value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>" placeholder="Enter contact number">
                                    </div>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="gender" class="form-label text-navy fw-semibold">Gender <span class="text-danger">*</span></label>
                                    <select class="form-select bg-white-opacity-40" id="gender" name="gender" required>
                                        <option value="" disabled selected>Select</option>
                                        <option value="Male" <?php echo (isset($gender) && $gender === 'Male') ? 'selected' : ''; ?>>Male</option>
                                        <option value="Female" <?php echo (isset($gender) && $gender === 'Female') ? 'selected' : ''; ?>>Female</option>
                                        <option value="Other" <?php echo (isset($gender) && $gender === 'Other') ? 'selected' : ''; ?>>Other</option>
                                    </select>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="dob" class="form-label text-navy fw-semibold">Date of Birth <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control bg-white-opacity-40" id="dob" name="dob" required value="<?php echo isset($dob) ? htmlspecialchars($dob) : ''; ?>">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="id_proof_type" class="form-label text-navy fw-semibold">ID Proof Type <span class="text-danger">*</span></label>
                                    <select class="form-select bg-white-opacity-40" id="id_proof_type" name="id_proof_type" required>
                                        <option value="" disabled selected>Select document type</option>
                                        <option value="Aadhaar Card" <?php echo (isset($id_proof_type) && $id_proof_type === 'Aadhaar Card') ? 'selected' : ''; ?>>Aadhaar Card</option>
                                        <option value="Passport" <?php echo (isset($id_proof_type) && $id_proof_type === 'Passport') ? 'selected' : ''; ?>>Passport</option>
                                        <option value="Driving License" <?php echo (isset($id_proof_type) && $id_proof_type === 'Driving License') ? 'selected' : ''; ?>>Driving License</option>
                                        <option value="Voter ID" <?php echo (isset($id_proof_type) && $id_proof_type === 'Voter ID') ? 'selected' : ''; ?>>Voter ID</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="id_proof_number" class="form-label text-navy fw-semibold">ID Proof Number <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white-opacity-40"><i class="bi bi-card-heading text-secondary"></i></span>
                                        <input type="text" class="form-control bg-white-opacity-40" id="id_proof_number" name="id_proof_number" required value="<?php echo isset($id_proof_number) ? htmlspecialchars($id_proof_number) : ''; ?>" placeholder="Enter ID card/proof number">
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="address" class="form-label text-navy fw-semibold">Address <span class="text-danger">*</span></label>
                                <textarea class="form-control bg-white-opacity-40" id="address" name="address" rows="2" required placeholder="Enter your full home or office address"><?php echo isset($address) ? htmlspecialchars($address) : ''; ?></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label text-navy fw-semibold">Password <span class="text-danger">*</span> (min 6 chars)</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white-opacity-40"><i class="bi bi-lock text-secondary"></i></span>
                                        <input type="password" class="form-control bg-white-opacity-40" id="password" name="password" minlength="6" required placeholder="Choose password">
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="confirm_password" class="form-label text-navy fw-semibold">Confirm Password <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white-opacity-40"><i class="bi bi-lock-fill text-secondary"></i></span>
                                        <input type="password" class="form-control bg-white-opacity-40" id="confirm_password" name="confirm_password" required placeholder="Re-type password">
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary text-white py-2 fw-semibold shadow-md"><i class="bi bi-check-circle-fill me-2"></i>Submit & Register</button>
                            </div>
                        </form>

                        <div class="text-center mt-3 small border-top border-white-opacity-20 pt-3">
                            <span class="text-secondary">Already have a portal account?</span> <a href="login.php" class="text-decoration-none fw-bold text-accent">Login here</a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- <?php
// Include footer template
require_once 'includes/footer.php';
?> -->
