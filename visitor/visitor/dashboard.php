<?php
// Include database connection
require_once '../includes/db_connect.php';

// Check if user is logged in and is a visitor
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'visitor') {
    $_SESSION['reg_success'] = "Please log in to access the visitor dashboard.";
    header("Location: ../../home/login.php");
    exit;
}

$visitor_id = $_SESSION['user_id'];
$today = date('Y-m-d');

try {
    // 1. Fetch counts for dashboard widgets
    // Total Passes
    $total_stmt = $conn->prepare("SELECT COUNT(*) FROM passes WHERE visitor_id = ?");
    $total_stmt->execute([$visitor_id]);
    $total_passes = $total_stmt->fetchColumn();

    // Approved/Active Passes
    $approved_stmt = $conn->prepare("SELECT COUNT(*) FROM passes WHERE visitor_id = ? AND status = 'Approved' AND end_date >= ?");
    $approved_stmt->execute([$visitor_id, $today]);
    $approved_passes = $approved_stmt->fetchColumn();

    // Pending Passes
    $pending_stmt = $conn->prepare("SELECT COUNT(*) FROM passes WHERE visitor_id = ? AND status = 'Pending'");
    $pending_stmt->execute([$visitor_id]);
    $pending_passes = $pending_stmt->fetchColumn();

    // Rejected Passes
    $rejected_stmt = $conn->prepare("SELECT COUNT(*) FROM passes WHERE visitor_id = ? AND status = 'Rejected'");
    $rejected_stmt->execute([$visitor_id]);
    $rejected_passes = $rejected_stmt->fetchColumn();

    // 2. Fetch recent passes (max 5)
    $recent_stmt = $conn->prepare("SELECT * FROM passes WHERE visitor_id = ? ORDER BY applied_at DESC LIMIT 5");
    $recent_stmt->execute([$visitor_id]);
    $recent_passes = $recent_stmt->fetchAll();

} catch (PDOException $e) {
    $total_passes = $approved_passes = $pending_passes = $rejected_passes = 0;
    $recent_passes = [];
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
                    <a class="nav-link text-white active d-flex align-items-center" href="dashboard.php">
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
        <!-- Welcome Banner matching the mockup style -->
        <div class="card custom-card border-0 text-white bg-dark shadow-sm overflow-hidden mb-4" style="background: linear-gradient(135deg, #0B2545 0%, #134074 100%) !important;">
            <div class="card-body p-4 p-md-5">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="fw-bold mb-2">Welcome Back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
                        <p class="mb-0 text-white-50 small">Welcome to the smart tracing logistics. Actionable control rooms, digital security options, and instant container gate clearances.</p>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <a href="apply-pass.php" class="btn btn-accent btn-md px-4 py-2 text-white fw-bold"><i class="bi bi-file-earmark-plus-fill me-2"></i>Apply New Pass</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Grid matching the mockup dashboard -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="info-box info-box-blue shadow-sm">
                    <div class="info-box-content">
                        <h3><?php echo $total_passes; ?></h3>
                        <p class="small text-uppercase">Total Passes</p>
                    </div>
                    <i class="bi bi-file-earmark-text info-box-icon opacity-25"></i>
                </div>
            </div>
            
            <div class="col-6 col-md-3">
                <div class="info-box info-box-teal shadow-sm">
                    <div class="info-box-content">
                        <h3><?php echo $approved_passes; ?></h3>
                        <p class="small text-uppercase">Approved / Active</p>
                    </div>
                    <i class="bi bi-patch-check-fill info-box-icon opacity-25"></i>
                </div>
            </div>
            
            <div class="col-6 col-md-3">
                <div class="info-box info-box-amber shadow-sm">
                    <div class="info-box-content">
                        <h3><?php echo $pending_passes; ?></h3>
                        <p class="small text-uppercase">Pending Review</p>
                    </div>
                    <i class="bi bi-clock-history info-box-icon opacity-25"></i>
                </div>
            </div>
            
            <div class="col-6 col-md-3">
                <div class="info-box info-box-red shadow-sm">
                    <div class="info-box-content">
                        <h3><?php echo $rejected_passes; ?></h3>
                        <p class="small text-uppercase">Rejected Passes</p>
                    </div>
                    <i class="bi bi-x-circle-fill info-box-icon opacity-25"></i>
                </div>
            </div>
        </div>

        <!-- Recent Passes Log Table -->
        <div class="card custom-card">
            <div class="card-header card-header-navy d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-list-stars me-2"></i>Recent Pass Requests</h6>
                <a href="my-pass.php" class="text-white-50 text-decoration-none small">View All <i class="bi bi-arrow-right-short"></i></a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recent_passes)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-file-earmark-lock2 display-4 text-muted"></i>
                        <p class="mt-2 mb-3 text-secondary">No passes applied yet.</p>
                        <a href="apply-pass.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Apply For Your First Pass</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0 align-middle">
                            <thead class="table-light text-secondary small text-uppercase">
                                <tr>
                                    <th class="ps-4">Pass No.</th>
                                    <th>Destination</th>
                                    <th>Purpose</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th class="pe-4">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_passes as $pass): ?>
                                    <tr>
                                        <td class="ps-4 font-monospace fw-semibold">
                                            <a href="pass-status.php?pass_number=<?php echo urlencode($pass['pass_number']); ?>" class="text-decoration-none text-navy">
                                                <?php echo htmlspecialchars($pass['pass_number']); ?>
                                            </a>
                                        </td>
                                        <td><?php echo htmlspecialchars($pass['destination']); ?></td>
                                        <td><?php echo htmlspecialchars(substr($pass['purpose'], 0, 25)) . (strlen($pass['purpose']) > 25 ? '...' : ''); ?></td>
                                        <td><?php echo date('d-m-Y', strtotime($pass['start_date'])); ?></td>
                                        <td><?php echo date('d-m-Y', strtotime($pass['end_date'])); ?></td>
                                        <td class="pe-4">
                                            <?php if ($pass['status'] === 'Approved'): ?>
                                                <span class="badge badge-approved"><i class="bi bi-check-circle-fill me-1"></i>Approved</span>
                                            <?php elseif ($pass['status'] === 'Rejected'): ?>
                                                <span class="badge badge-rejected"><i class="bi bi-x-circle-fill me-1"></i>Rejected</span>
                                             <?php elseif ($pass['status'] === 'Expired'): ?>
                                                <span class="badge badge-expired"><i class="bi bi-calendar-x-fill me-1"></i>Expired</span>
                                            <?php else: ?>
                                                <span class="badge badge-pending"><i class="bi bi-clock-history me-1"></i>Pending</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
// Include footer template
require_once '../includes/footer.php';
?>
