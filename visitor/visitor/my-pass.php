<?php
// Include database connection
require_once '../includes/db_connect.php';

// Check if user is logged in and is a visitor
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'visitor') {
    $_SESSION['reg_success'] = "Please log in to view your pass history.";
    header("Location: ../login.php");
    exit;
}

$visitor_id = $_SESSION['user_id'];
$success_message = '';

if (isset($_SESSION['pass_success'])) {
    $success_message = $_SESSION['pass_success'];
    unset($_SESSION['pass_success']);
}

// 🔹 Auto-update expired passes before fetching
try {
    $conn->exec("
        UPDATE passes 
        SET status = 'Expired' 
        WHERE status = 'Approved' 
          AND end_date < CURDATE()
    ");

    // Handle search + filter
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    $filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

    $sql = "SELECT * FROM passes WHERE visitor_id = :visitor_id";
    $params = [':visitor_id' => $visitor_id];

    if ($search !== '') {
        $sql .= " AND (pass_number LIKE :search OR destination LIKE :search OR purpose LIKE :search)";
        $params[':search'] = "%$search%";
    }

    if ($filter !== 'all') {
        $sql .= " AND status = :filter";
        $params[':filter'] = $filter;
    }

    $sql .= " ORDER BY applied_at DESC";

    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $my_passes = $stmt->fetchAll();
} catch (PDOException $e) {
    $my_passes = [];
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
                    <a class="nav-link text-white active d-flex align-items-center" href="my-pass.php">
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
            <div class="card-header card-header-navy d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <div>
                    <h5 class="mb-0 fw-bold"><i class="bi bi-journal-text text-info me-2"></i>My Pass History</h5>
                    <p class="text-white-50 small mb-0 mt-1">View and track all your port pass applications</p>
                </div>
                <div class="no-print">
                    <a href="apply-pass.php" class="btn btn-info btn-sm text-white fw-bold"><i class="bi bg-plus me-1"></i>Apply New Pass</a>
                </div>
            </div>
            
            <div class="card-body p-4">
                <!-- Success Alert -->
                <?php if (!empty($success_message)): ?>
                    <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i><?php echo htmlspecialchars($success_message); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                
                   <!-- Filters + Search in one line -->
                    <div class="row mb-3 align-items-center no-print">
                    <!-- Filters -->
                    <div class="col-md-8">
                        <ul class="nav nav-pills gap-2" id="passFilterTabs">
                        <li class="nav-item"><a class="nav-link <?= ($filter==='all'?'active':'') ?>" href="?filter=all">All</a></li>
                        <li class="nav-item"><a class="nav-link <?= ($filter==='Approved'?'active':'') ?>" href="?filter=Approved">Approved</a></li>
                        <li class="nav-item"><a class="nav-link <?= ($filter==='Pending'?'active':'') ?>" href="?filter=Pending">Pending</a></li>
                        <li class="nav-item"><a class="nav-link <?= ($filter==='Rejected'?'active':'') ?>" href="?filter=Rejected">Rejected</a></li>
                        <li class="nav-item"><a class="nav-link <?= ($filter==='Expired'?'active':'') ?>" href="?filter=Expired">Expired</a></li>
                        </ul>
                    </div>

                    <!-- Search -->
                    <div class="col-md-4">
                        <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-secondary"></i></span>
                        <input type="text" class="form-control" id="passSearch" placeholder="Search pass, destination...">
                        </div>
                    </div>
                    </div>


                <?php if (empty($my_passes)): ?>
                    <div class="text-center py-5">
                        <i class="bi bi-file-earmark-lock2 display-3 text-muted"></i>
                        <h6 class="fw-bold mt-3 text-secondary">No Passes Found</h6>
                        <p class="text-muted small">You haven't requested any port entry passes yet.</p>
                        <a href="apply-pass.php" class="btn btn-accent text-white fw-bold btn-sm mt-2"><i class="bi bi-plus-lg me-1"></i>Apply for Pass Now</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0 align-middle">
                            <thead class="table-light text-secondary small text-uppercase">
                                <tr>
                                    <th class="ps-4">Pass Number</th>
                                    <th>Destination</th>
                                    <th>Purpose</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Status</th>
                                    <th class="pe-4 text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="passTableBody">
                                <?php foreach ($my_passes as $pass): ?>
                                    <tr>
                                        <td class="ps-4 font-monospace fw-semibold">
                                            <?php echo htmlspecialchars($pass['pass_number']); ?>
                                        </td>
                                        <td>
                                            <span class="d-block fw-semibold text-dark"><?php echo htmlspecialchars($pass['destination']); ?></span>
                                            <small class="text-muted font-monospace" style="font-size: 0.75rem;">Vehicle: <?php echo !empty($pass['vehicle_number']) ? htmlspecialchars($pass['vehicle_number']) : 'Pedestrian'; ?></small>
                                        </td>
                                        <td title="<?php echo htmlspecialchars($pass['purpose']); ?>">
                                            <?php echo htmlspecialchars(substr($pass['purpose'], 0, 20)) . (strlen($pass['purpose']) > 20 ? '...' : ''); ?>
                                        </td>
                                        <td><?php echo date('d-m-Y', strtotime($pass['start_date'])); ?></td>
                                        <td><?php echo date('d-m-Y', strtotime($pass['end_date'])); ?></td>
                                        <td>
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
                                        <td class="pe-4 text-end">
                                            <div class="btn-group">
                                                <a href="pass-status.php?pass_number=<?php echo urlencode($pass['pass_number']); ?>" class="btn btn-sm btn-outline-primary" title="View details">
                                                    <i class="bi bi-eye-fill"></i> View
                                                </a>
                                                <?php if ($pass['status'] === 'Approved'): ?>
                                                    <a href="pass-status.php?pass_number=<?php echo urlencode($pass['pass_number']); ?>&print=true" class="btn btn-sm btn-accent text-white" title="Print card">
                                                        <i class="bi bi-printer-fill"></i> Print
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                    <!-- Remarks Row -->
                                    <?php if (!empty($pass['remarks'])): ?>
                                        <?php 
                                        $row_class = ($pass['status'] === 'Rejected') ? 'table-danger-light' : 'table-success-light';
                                        $text_class = ($pass['status'] === 'Rejected') ? 'text-danger' : 'text-success';
                                        $icon = ($pass['status'] === 'Rejected') ? 'bi-exclamation-octagon' : 'bi-info-circle';
                                        $label = ($pass['status'] === 'Rejected') ? 'Rejection Reason:' : 'Admin Remarks:';
                                        ?>
                                        <tr class="<?php echo $row_class; ?>">
                                            <td colspan="7" class="ps-4 <?php echo $text_class; ?> small py-2">
                                                <i class="bi <?php echo $icon; ?> me-1 fw-bold"></i> <strong><?php echo $label; ?></strong> <?php echo htmlspecialchars($pass['remarks']); ?>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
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
