<?php
// Include database connection
require_once '../includes/db_connect.php';

// Check if user is logged in and is a visitor
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'visitor') {
    $_SESSION['reg_success'] = "Please log in to apply for a gate pass.";
    header("Location: ../login.php");
    exit;
}

$error_message = '';
$success_message = '';
$visitor_id = $_SESSION['user_id'];

try {
    $stmt = $conn->prepare("SELECT name, email FROM users WHERE id = ?");
    $stmt->execute([$visitor_id]);
    $visitor = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error loading visitor details.");
}
// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $destination = $_POST['destination'] ?? '';
    $purpose = trim($_POST['purpose']);
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';
    $vehicle_number = trim($_POST['vehicle_number']);

    // Server-side validation
    if (empty($destination) || empty($purpose) || empty($start_date) || empty($end_date)) {
        $error_message = 'Please fill out all required fields.';
    } elseif ($start_date < date('Y-m-d')) {
        $error_message = 'Start date cannot be in the past.';
    } elseif ($end_date < $start_date) {
        $error_message = 'End date cannot be prior to start date.';
    } else {
        try {
            // Generate unique Pass Number: PP-YYYYMMDD-[4-digit-random]
            $date_str = date('Ymd');
            $is_unique = false;
            $pass_number = '';
            
            while (!$is_unique) {
                $rand_num = str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);
                $pass_number = 'PP-' . $date_str . '-' . $rand_num;
                
                // Verify uniqueness
                $check_stmt = $conn->prepare("SELECT id FROM passes WHERE pass_number = ?");
                $check_stmt->execute([$pass_number]);
                if (!$check_stmt->fetch()) {
                    $is_unique = true;
                }
            }

            // Insert pass request
            $query = "INSERT INTO passes (visitor_id, pass_number, purpose, destination, start_date, end_date, vehicle_number, status) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')";
            $stmt = $conn->prepare($query);
            $stmt->execute([
                $visitor_id,
                $pass_number,
                $purpose,
                $destination,
                $start_date,
                $end_date,
                empty($vehicle_number) ? null : $vehicle_number
            ]);

            $_SESSION['pass_success'] = "Pass application submitted successfully! Reference Number: " . htmlspecialchars($pass_number);
            header("Location: my-pass.php");
            exit;

        } catch (PDOException $e) {
            $error_message = 'An error occurred while submitting your application: ' . $e->getMessage();
        }
    }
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
                    <a class="nav-link text-white active d-flex align-items-center" href="apply-pass.php">
                        <i class="bi bi-file-earmark-plus me-2"></i>Apply Pass
                    </a>
                    <a class="nav-link text-white d-flex align-items-center" href="my-pass.php">
                        <i class="bi bi-journal-text me-2"></i>My Passes
                    </a>
                    <a class="nav-link text-white d-flex align-items-center" href="pass-status.php">
                        <i class="bi bi-search me-2"></i>Pass Status
                    </a>
                    <a class="nav-link text-white d-flex align-items-center" href="profile.php">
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
        <div class="card custom-card">
            <div class="card-header card-header-navy">
                <h5 class="mb-0 fw-bold"><i class="bi bi-file-earmark-plus-fill me-2 text-info"></i>Apply for Port Pass</h5>
                <p class="mb-0 text-white-50 small mt-1">Please fill in details accurately. Your pass will be reviewed by Port Administration.</p>
            </div>
            <div class="card-body p-4">
                
                <?php if (!empty($error_message)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo $error_message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="apply-pass.php" method="POST" id="applyPassForm" class="needs-validation" novalidate>
                    <!-- Read-only visitor info -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Applicant Name</label>
                            <input type="text" class="form-control bg-light" value="<?php echo htmlspecialchars($_SESSION['user_name']); ?>" readonly>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small">Email Address</label>
                            <input type="text" class="form-control bg-light" value="<?php echo htmlspecialchars($visitor['email']); ?>" readonly>
                        </div>
                    </div>

                    <hr class="my-4 text-muted">

                    <div class="row">
                        <!-- Port Destination Dropdown -->
                        <div class="col-md-6 mb-3">
                            <label for="destination" class="form-label text-navy fw-semibold">Destination Port Area <span class="text-danger">*</span></label>
                            <select class="form-select" id="destination" name="destination" required>
                                <option value="" disabled selected>Select destination area</option>
                                <option value="Main Harbor Gate">Main Harbor Gate</option>
                                <option value="Terminal 1 (Passenger/Cruise)">Terminal 1 (Passenger/Cruise)</option>
                                <option value="Terminal 2 (Cargo/Berth)">Terminal 2 (Cargo/Berth)</option>
                                <option value="Warehousing & Logistics Zone A">Warehousing & Logistics Zone A</option>
                                <option value="Dry Dock Operations Yard">Dry Dock Operations Yard</option>
                                <option value="Port Administrative Headquarters">Port Administrative Headquarters</option>
                            </select>
                        </div>

                        <!-- Vehicle Number (Optional) -->
                        <div class="col-md-6 mb-3">
                            <label for="vehicle_number" class="form-label text-navy fw-semibold">Vehicle Number <span class="text-muted">(Optional)</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-truck text-secondary"></i></span>
                                <input type="text" class="form-control" id="vehicle_number" name="vehicle_number" placeholder="e.g. MH-12-AB-1234">
                            </div>
                            <small class="text-muted" style="font-size: 0.8rem;">Leave blank if visiting as a pedestrian.</small>
                        </div>
                    </div>

                    <!-- <div class="row"> -->
                        <!-- Start Date -->
                        <!-- <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label text-navy fw-semibold">Pass Start Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="start_date" name="start_date" required>
                        </div> -->

                        <!-- End Date -->
                        <!-- <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label text-navy fw-semibold">Pass End Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="end_date" name="end_date" required>
                        </div>
                    </div> -->

                    <!-- Purpose of Visit -->
                    <div class="mb-3">
                        <label for="purpose" class="form-label text-navy fw-semibold">Purpose of Visit <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="purpose" name="purpose" rows="3" required placeholder="Describe the reason for entering secure port facilities in detail..."></textarea>
                    </div>

                    <!-- Guidelines Consent -->
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="consentCheck" required>
                            <label class="form-check-label text-muted small" for="consentCheck">
                                I declare that the details provided are true. I agree to abide by the Port Security Guidelines and understand that this pass can be revoked at any time by Port Administration.
                            </label>
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-accent text-white py-2 fw-semibold"><i class="bi bi-file-earmark-check-fill me-2"></i>Submit Pass Application</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
// Include footer template
require_once '../includes/footer.php';
?>
