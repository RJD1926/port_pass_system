<?php
// Include database connection
require_once '../includes/db_connect.php';

// Check if user is logged in and is a visitor
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'visitor') {
    $_SESSION['reg_success'] = "Please log in to manage your profile.";
    header("Location: ../login.php");
    exit;
}

$visitor_id = $_SESSION['user_id'];
$error_message = '';
$success_message = '';
$pwd_error = '';
$pwd_success = '';

// Handle Profile Updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $id_proof_type = $_POST['id_proof_type'] ?? '';
    $id_proof_number = trim($_POST['id_proof_number']);
    $dob = $_POST['dob'] ?? '';

    if (empty($phone) || empty($address) || empty($id_proof_type) || empty($id_proof_number) || empty($dob)) {
        $error_message = 'Please fill out all profile fields.';
    } else {
        try {
            $update_stmt = $conn->prepare("UPDATE users SET phone = ?, address = ?, id_proof_type = ?, id_proof_number = ?, dob = ? WHERE id = ?");
            $update_stmt->execute([$phone, $address, $id_proof_type, $id_proof_number, $dob, $visitor_id]);
            $success_message = 'Profile details updated successfully!';
        } catch (PDOException $e) {
            $error_message = 'Failed to update profile details.';
        }
    }
}

// Handle Password Change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_pwd = $_POST['current_password'];
    $new_pwd = $_POST['new_password'];
    $confirm_pwd = $_POST['confirm_password'];

    if (empty($current_pwd) || empty($new_pwd) || empty($confirm_pwd)) {
        $pwd_error = 'All password fields are required.';
    } elseif ($new_pwd !== $confirm_pwd) {
        $pwd_error = 'New passwords do not match.';
    } elseif (strlen($new_pwd) < 6) {
        $pwd_error = 'New password must be at least 6 characters long.';
    } else {
        try {
            // Retrieve current password hash
            $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
            $stmt->execute([$visitor_id]);
            $user = $stmt->fetch();

            if ($user && password_verify($current_pwd, $user['password'])) {
                // Verify new password isn't identical
                if (password_verify($new_pwd, $user['password'])) {
                    $pwd_error = 'New password cannot be the same as current password.';
                } else {
                    $new_hashed = password_hash($new_pwd, PASSWORD_BCRYPT);
                    $update_pwd = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
                    $update_pwd->execute([$new_hashed, $visitor_id]);
                    $pwd_success = 'Password changed successfully!';
                }
            } else {
                $pwd_error = 'Current password is incorrect.';
            }
        } catch (PDOException $e) {
            $pwd_error = 'Failed to change password. Try again.';
        }
    }
}

// Fetch current user details
try {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$visitor_id]);
    $visitor = $stmt->fetch();
} catch (PDOException $e) {
    die("Error loading user profile details.");
}

// Include header template
require_once '../includes/header.php';
?>

<div class="row g-4">
    <!-- Sidebar Menu -->
    <div class="col-lg-3 no-print">
        <div class="card custom-card border-0 p-3 bg-dark-navy text-white shadow-sm mb-4">
            <div class="card-body p-2">
                <h5 class="fw-bold mb-4 border-bottom border-secondary pb-3 text-info">
                    <i class="bi bi-shield-lock-fill me-2"></i>PORTPASS
                </h5>
                <div class="nav flex-column nav-pills gap-2">
                    <a class="nav-link text-white d-flex align-items-center" href="dashboard.php">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                    <a class="nav-link text-white d-flex align-items-center" href="apply-pass.php">
                        <i class="bi bi-file-earmark-plus me-2"></i>Apply Pass
                    </a>
                    <a class="nav-link text-white d-flex align-items-center" href="my-pass.php">
                        <i class="bi bi-journal-text me-2"></i>My Passes
                    </a>
                    <a class="nav-link text-white d-flex align-items-center" href="pass-status.php">
                        <i class="bi bi-search me-2"></i>Pass Status
                    </a>
                    <a class="nav-link text-white active d-flex align-items-center" href="profile.php">
                        <i class="bi bi-person-gear me-2"></i>Profile Settings
                    </a>
                    <hr class="border-secondary my-3">
                    <a class="nav-link text-danger d-flex align-items-center" href="../logout.php">
                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="col-lg-9">
        <div class="row g-4">
            <!-- Profile Info Card -->
            <div class="col-md-7">
                <div class="card custom-card">
                    <div class="card-header card-header-navy">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-person-lines-fill me-2"></i>Personal Details</h5>
                    </div>
                    <div class="card-body p-4">
                        
                        <?php if (!empty($success_message)): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i><?php echo $success_message; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($error_message)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo $error_message; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <form action="profile.php" method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted small">Full Name</label>
                                    <input type="text" class="form-control bg-light" value="<?php echo htmlspecialchars($visitor['name']); ?>" readonly disabled>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted small">Email Address</label>
                                    <input type="text" class="form-control bg-light" value="<?php echo htmlspecialchars($visitor['email']); ?>" readonly disabled>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted small">Gender</label>
                                    <input type="text" class="form-control bg-light" value="<?php echo htmlspecialchars($visitor['gender']); ?>" readonly disabled>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label text-navy fw-semibold">Phone Number <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($visitor['phone']); ?>" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="dob" class="form-label text-navy fw-semibold">Date of Birth <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="dob" name="dob" value="<?php echo htmlspecialchars($visitor['dob']); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="id_proof_type" class="form-label text-navy fw-semibold">ID Proof Type <span class="text-danger">*</span></label>
                                    <select class="form-select" id="id_proof_type" name="id_proof_type" required>
                                        <option value="Aadhaar Card" <?php echo ($visitor['id_proof_type'] === 'Aadhaar Card') ? 'selected' : ''; ?>>Aadhaar Card</option>
                                        <option value="Passport" <?php echo ($visitor['id_proof_type'] === 'Passport') ? 'selected' : ''; ?>>Passport</option>
                                        <option value="Driving License" <?php echo ($visitor['id_proof_type'] === 'Driving License') ? 'selected' : ''; ?>>Driving License</option>
                                        <option value="Voter ID" <?php echo ($visitor['id_proof_type'] === 'Voter ID') ? 'selected' : ''; ?>>Voter ID</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="id_proof_number" class="form-label text-navy fw-semibold">ID Proof Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control font-monospace" id="id_proof_number" name="id_proof_number" value="<?php echo htmlspecialchars($visitor['id_proof_number']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="address" class="form-label text-navy fw-semibold">Address <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="address" name="address" rows="3" required><?php echo htmlspecialchars($visitor['address']); ?></textarea>
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" name="update_profile" class="btn btn-primary"><i class="bi bi-save me-2"></i>Save Details</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Password Card -->
            <div class="col-md-5">
                <div class="card custom-card">
                    <div class="card-header card-header-navy">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-shield-lock me-2"></i>Change Password</h5>
                    </div>
                    <div class="card-body p-4">
                        
                        <?php if (!empty($pwd_success)): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i><?php echo $pwd_success; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($pwd_error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo $pwd_error; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <form action="profile.php" method="POST">
                            <div class="mb-3">
    <label for="current_password" class="form-label text-navy fw-semibold">
        Current Password <span class="text-danger">*</span>
    </label>

    <div class="input-group password-group">
        <span class="input-group-text">
            <i class="bi bi-lock text-secondary"></i>
        </span>

        <input 
            type="password" 
            class="form-control password-input" 
            id="current_password" 
            name="current_password" 
            required 
            placeholder="Enter current password"
        >

        <button 
            type="button" 
            class="btn btn-outline-secondary toggle-password"
            data-target="current_password"
            title="Show Password"
        >
            <i class="bi bi-eye"></i>
        </button>
    </div>
</div>


<div class="mb-3">
    <label for="new_password" class="form-label text-navy fw-semibold">
        New Password <span class="text-danger">*</span> (min 6 chars)
    </label>

    <div class="input-group password-group">
        <span class="input-group-text">
            <i class="bi bi-lock-fill text-secondary"></i>
        </span>

        <input 
            type="password" 
            class="form-control password-input" 
            id="new_password" 
            name="new_password" 
            minlength="6" 
            required 
            placeholder="Enter new password"
        >

        <button 
            type="button" 
            class="btn btn-outline-secondary toggle-password"
            data-target="new_password"
            title="Show Password"
        >
            <i class="bi bi-eye"></i>
        </button>
    </div>
</div>


<div class="mb-3">
    <label for="confirm_password_new" class="form-label text-navy fw-semibold">
        Confirm New Password <span class="text-danger">*</span>
    </label>

    <div class="input-group password-group">
        <span class="input-group-text">
            <i class="bi bi-lock-fill text-secondary"></i>
        </span>

        <input 
            type="password" 
            class="form-control password-input" 
            id="confirm_password_new" 
            name="confirm_password" 
            required 
            placeholder="Confirm new password"
        >

        <button 
            type="button" 
            class="btn btn-outline-secondary toggle-password"
            data-target="confirm_password_new"
            title="Show Password"
        >
            <i class="bi bi-eye"></i>
        </button>
    </div>
</div>

                            <div class="d-grid mt-4">
                                <button type="submit" name="change_password" class="btn btn-accent text-white"><i class="bi bi-key me-2"></i>Change Password</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Include footer template
require_once '../includes/footer.php';
?>
