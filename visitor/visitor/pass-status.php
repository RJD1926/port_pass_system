<?php
// Include database connection
require_once '../includes/db_connect.php';

// Check if user is logged in and is a visitor
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'visitor') {
    $_SESSION['reg_success'] = "Please log in to track pass status.";
    header("Location: ../login.php");
    exit;
}

$visitor_id = $_SESSION['user_id'];
$search_pass_number = '';
$pass_details = null;
$error_message = '';

// Check if pass number is provided in GET or POST
if (isset($_GET['pass_number'])) {
    $search_pass_number = trim($_GET['pass_number']);
} elseif (isset($_POST['pass_number'])) {
    $search_pass_number = trim($_POST['pass_number']);
}

// Fetch pass details if search number is entered
if (!empty($search_pass_number)) {
    try {
        $query = "SELECT p.*, v.name as full_name, v.email, v.phone, v.id_proof_type, v.id_proof_number 
                  FROM passes p 
                  JOIN users v ON p.visitor_id = v.id 
                  WHERE p.pass_number = ? AND p.visitor_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$search_pass_number, $visitor_id]);
        $pass_details = $stmt->fetch();
        
        if (!$pass_details) {
            $error_message = 'No pass found with reference number "' . htmlspecialchars($search_pass_number) . '" matching your account.';
        }
    } catch (PDOException $e) {
        $error_message = 'Database error occurred while fetching pass status.';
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
                    <a class="nav-link text-white d-flex align-items-center" href="apply-pass.php">
                        <i class="bi bi-file-earmark-plus me-2"></i>Apply Pass
                    </a>
                    <a class="nav-link text-white d-flex align-items-center" href="my-pass.php">
                        <i class="bi bi-journal-text me-2"></i>My Passes
                    </a>
                    <a class="nav-link text-white active d-flex align-items-center" href="pass-status.php">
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
        <!-- Search bar layout -->
        <div class="card custom-card mb-4 no-print">
            <div class="card-header card-header-navy">
                <h5 class="mb-0 fw-bold"><i class="bi bi-search me-2 text-info"></i>Track Pass Status</h5>
                <p class="mb-0 text-white-50 small mt-1">Enter your unique reference number to track its current approval state or print the pass.</p>
            </div>
            <div class="card-body p-4">
                <form action="pass-status.php" method="POST" class="row g-3" id="trackingForm">
                    <div class="col-md-9">
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-hash"></i></span>
                            <input type="text" class="form-control" name="pass_number" id="pass_number_search" placeholder="e.g. PP-20260714-1234" value="<?php echo htmlspecialchars($search_pass_number); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100 fw-bold"><i class="bi bi-compass me-2"></i>Track Status</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Alert messages -->
        <div id="alert-placeholder" class="no-print">
            <?php if (!empty($error_message)): ?>
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo $error_message; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pass Detail View Container -->
        <div id="pass-result-container">
            <?php if ($pass_details): ?>
                <div class="row justify-content-center">
                    <div class="col-12">
                        <!-- Progress Tracker -->
                        <div class="card custom-card mb-4 no-print">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-4 text-navy">Application Progress Tracker</h5>
                                <div class="row text-center position-relative">
                                    <div class="position-absolute top-50 start-0 translate-middle-y w-100 bg-light" style="height: 4px; z-index: 1;"></div>
                                    
                                    <div class="col-4 position-relative" style="z-index: 2;">
                                        <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle fs-5 mb-2" style="width: 45px; height: 45px;">
                                            <i class="bi bi-file-earmark-arrow-up-fill"></i>
                                        </div>
                                        <h6 class="fw-bold text-navy mb-0">Submitted</h6>
                                        <small class="text-muted"><?php echo date('d-m-Y H:i', strtotime($pass_details['applied_at'])); ?></small>
                                    </div>

                                    <div class="col-4 position-relative" style="z-index: 2;">
                                        <?php $step2_bg = ($pass_details['status'] === 'Pending') ? 'bg-warning text-white' : 'bg-success text-white'; ?>
                                        <div class="d-inline-flex align-items-center justify-content-center <?php echo $step2_bg; ?> rounded-circle fs-5 mb-2" style="width: 45px; height: 45px;">
                                            <i class="bi bi-clock-history"></i>
                                        </div>
                                        <h6 class="fw-bold text-navy mb-0">Under Review</h6>
                                        <small class="text-muted">Port Administration</small>
                                    </div>

                                    <div class="col-4 position-relative" style="z-index: 2;">
                                        <?php 
                                        $step3_bg = 'bg-light text-secondary';
                                        $step3_icon = 'bi-patch-check';
                                        $step3_label = 'Approved / Rejected';
                                        
                                        if ($pass_details['status'] === 'Approved' || $pass_details['status'] === 'Used') {
                                            $step3_bg = 'bg-success text-white';
                                            $step3_icon = 'bi-patch-check-fill';
                                            $step3_label = 'Approved';
                                        } elseif ($pass_details['status'] === 'Rejected') {
                                            $step3_bg = 'bg-danger text-white';
                                            $step3_icon = 'bi-x-octagon-fill';
                                            $step3_label = 'Rejected';
                                        }
                                        ?>
                                        <div class="d-inline-flex align-items-center justify-content-center <?php echo $step3_bg; ?> rounded-circle fs-5 mb-2" style="width: 45px; height: 45px;">
                                            <i class="bi <?php echo $step3_icon; ?>"></i>
                                        </div>
                                        <h6 class="fw-bold text-navy mb-0"><?php echo $step3_label; ?></h6>
                                        <small class="text-muted">Final status</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pass ID Card -->
                        <div class="card custom-card pass-id-card <?php echo strtolower($pass_details['status']); ?> position-relative mb-4" id="print-pass-card">
                            <div class="watermark <?php echo strtolower($pass_details['status']); ?>">
                                <?php echo htmlspecialchars($pass_details['status']); ?>
                            </div>

                            <div class="card-body">
                                <div class="row align-items-center mb-4 border-bottom pb-3">
                                    <div class="col-8">
                                        <h4 class="fw-bold text-navy mb-0"><i class="bi bi-ship-wheel me-2 text-info"></i>PORT ENTRY PASS</h4>
                                        <small class="text-muted">PORT TRUST AUTHORITY SECURITY DIVISION</small>
                                    </div>
                                    <div class="col-4 text-end">
                                        <span class="fs-6 font-monospace fw-bold px-3 py-1 border rounded-3 <?php echo ($pass_details['status'] === 'Approved' || $pass_details['status'] === 'Used') ? 'text-success border-success bg-light' : (($pass_details['status'] === 'Rejected') ? 'text-danger border-danger bg-light' : 'text-warning border-warning bg-light'); ?>">
                                            <?php echo htmlspecialchars($pass_details['status']); ?>
                                        </span>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-5 mb-3 mb-md-0 border-end">
                                        <h6 class="text-info fw-bold text-uppercase mb-3" style="letter-spacing: 1px;">Visitor Details</h6>
                                        <table class="table table-borderless table-sm small mb-0">
                                            <tr>
                                                <td class="text-secondary fw-semibold py-1" style="width: 38%;">Name:</td>
                                                <td class="text-dark fw-bold py-1"><?php echo htmlspecialchars($pass_details['full_name']); ?></td>
                                            </tr>
                                            <tr>
                                                <td class="text-secondary fw-semibold py-1">Email:</td>
                                                <td class="text-dark py-1" style="word-break: break-all;"><?php echo htmlspecialchars($pass_details['email']); ?></td>
                                            </tr>
                                            <tr>
                                                <td class="text-secondary fw-semibold py-1">Phone:</td>
                                                <td class="text-dark py-1"><?php echo htmlspecialchars($pass_details['phone']); ?></td>
                                            </tr>
                                            <tr>
                                                <td class="text-secondary fw-semibold py-1">ID Proof:</td>
                                                <td class="text-dark py-1"><?php echo htmlspecialchars($pass_details['id_proof_type']); ?></td>
                                            </tr>
                                            <tr>
                                                <td class="text-secondary fw-semibold py-1">ID No:</td>
                                                <td class="text-dark py-1 font-monospace fw-semibold"><?php echo htmlspecialchars($pass_details['id_proof_number']); ?></td>
                                            </tr>
                                        </table>
                                    </div>

                                    <div class="col-md-4 border-end ps-md-3">
                                        <h6 class="text-info fw-bold text-uppercase mb-3" style="letter-spacing: 1px;">Specifications</h6>
                                        <table class="table table-borderless table-sm small mb-0">
                                            <tr>
                                                <td class="text-secondary fw-semibold py-1" style="width: 45%;">Pass No:</td>
                                                <td class="text-navy fw-bold font-monospace py-1"><?php echo htmlspecialchars($pass_details['pass_number']); ?></td>
                                            </tr>
                                            <tr>
                                                <td class="text-secondary fw-semibold py-1">Destination:</td>
                                                <td class="text-dark fw-bold py-1"><?php echo htmlspecialchars($pass_details['destination']); ?></td>
                                            </tr>
                                            <tr>
                                                <td class="text-secondary fw-semibold py-1">Start Date:</td>
                                                <td class="text-dark py-1"><?php echo date('d-m-Y', strtotime($pass_details['start_date'])); ?></td>
                                            </tr>
                                            <tr>
                                                <td class="text-secondary fw-semibold py-1">End Date:</td>
                                                <td class="text-dark py-1"><?php echo date('d-m-Y', strtotime($pass_details['end_date'])); ?></td>
                                            </tr>
                                            <tr>
                                                <td class="text-secondary fw-semibold py-1">Vehicle:</td>
                                                <td class="text-dark fw-bold font-monospace py-1"><?php echo !empty($pass_details['vehicle_number']) ? htmlspecialchars($pass_details['vehicle_number']) : 'Pedestrian'; ?></td>
                                            </tr>
                                        </table>
                                    </div>

                                    <!-- QR Code Area for Checker scanning -->
                                    <div class="col-md-3 ps-md-3 text-center d-flex flex-column align-items-center justify-content-center">
                                        <?php if ($pass_details['status'] === 'Approved' || $pass_details['status'] === 'Used'): ?>
                                            <div class="p-2 bg-white border rounded shadow-sm">
                                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=<?php echo urlencode($pass_details['pass_number']); ?>" alt="QR Code" class="img-fluid" style="width: 100px; height: 100px;">
                                            </div>
                                            <small class="text-muted d-block mt-2 font-monospace" style="font-size: 0.7rem;">SCAN QR AT GATE</small>
                                        <?php else: ?>
                                            <div class="p-3 bg-light border rounded border-dashed text-muted d-flex flex-column align-items-center justify-content-center" style="width: 110px; height: 110px;">
                                                <i class="bi bi-qr-code opacity-25 fs-1"></i>
                                                <span class="small text-xs mt-1 text-center" style="font-size: 0.65rem;">QR Pending Approval</span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="row mt-4 pt-3 border-top bg-light rounded-3 p-3">
                                    <div class="col-12">
                                        <p class="mb-2 text-secondary small"><strong>Purpose of Visit:</strong> <?php echo htmlspecialchars($pass_details['purpose']); ?></p>
                                        
                                        <?php if ($pass_details['status'] === 'Rejected' && !empty($pass_details['remarks'])): ?>
                                            <p class="mb-0 text-danger small"><i class="bi bi-exclamation-octagon-fill me-1"></i><strong>Rejection Note:</strong> <?php echo htmlspecialchars($pass_details['remarks']); ?></p>
                                        <?php elseif (!empty($pass_details['remarks'])): ?>
                                            <p class="mb-0 text-success small"><i class="bi bi-info-circle-fill me-1"></i><strong>Security Notes:</strong> <?php echo htmlspecialchars($pass_details['remarks']); ?></p>
                                        <?php endif; ?>
                                        
                                        <!-- Logs for checker -->
                                        <?php if (!empty($pass_details['check_in'])): ?>
                                            <p class="mb-0 text-navy small mt-2"><i class="bi bi-box-arrow-in-right me-1"></i><strong>Check-In Log:</strong> <?php echo date('d-m-Y H:i:s', strtotime($pass_details['check_in'])); ?></p>
                                        <?php endif; ?>
                                        <?php if (!empty($pass_details['check_out'])): ?>
                                            <p class="mb-0 text-navy small mt-1"><i class="bi bi-box-arrow-left me-1"></i><strong>Check-Out Log:</strong> <?php echo date('d-m-Y H:i:s', strtotime($pass_details['check_out'])); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Card Footer -->
                                <div class="row align-items-center mt-4">
                                    <div class="col-6">
                                        <div class="d-flex flex-column align-items-start">
                                            <div class="bg-dark d-flex mb-1" style="height: 35px; width: 140px; opacity: 0.85;">
                                                <div class="w-100 bg-white" style="margin-left: 2px; margin-right: 4px;"></div>
                                                <div class="w-100 bg-white" style="margin-left: 3px; margin-right: 2px;"></div>
                                                <div class="w-100 bg-white" style="margin-left: 1px; margin-right: 5px;"></div>
                                                <div class="w-100 bg-white" style="margin-left: 4px; margin-right: 1px;"></div>
                                            </div>
                                            <span class="font-monospace text-muted" style="font-size: 0.7rem;"><?php echo htmlspecialchars($pass_details['pass_number']); ?></span>
                                        </div>
                                    </div>
                                    <div class="col-6 text-end">
                                        <small class="text-muted d-block" style="font-size: 0.65rem;">System Generated Gate Pass</small>
                                        <small class="text-muted d-block" style="font-size: 0.65rem;">Authorized Signatory not required</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="text-center mb-5 no-print">
                            <a href="my-pass.php" class="btn btn-outline-secondary me-2"><i class="bi bi-arrow-left me-1"></i>Back to History</a>
                            <?php if ($pass_details['status'] === 'Approved' || $pass_details['status'] === 'Used'): ?>
                                <button id="printPassBtn" class="btn btn-accent text-white px-4 fw-bold shadow-sm">
                                    <i class="bi bi-printer me-2"></i>Print / Save Pass Card
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="row justify-content-center no-print">
                    <div class="col-lg-8 text-center py-5 bg-white rounded-4 shadow-sm border border-light">
                        <i class="bi bi-shield-lock text-info display-1 mb-3"></i>
                        <h5 class="fw-bold text-navy">Track Your Port Pass</h5>
                        <p class="text-muted mb-0">Use the search bar above to fetch your real-time port gate pass status and generate a printable card.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Print scripts handler -->
<?php if (isset($_GET['print']) && $_GET['print'] === 'true' && $pass_details && ($pass_details['status'] === 'Approved' || $pass_details['status'] === 'Used')): ?>
    <script>
        window.addEventListener('DOMContentLoaded', function() {
            window.print();
        });
    </script>
<?php endif; ?>

<?php
// Include footer template
require_once '../includes/footer.php';
?>
