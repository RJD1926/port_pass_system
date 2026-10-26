<?php
require_once '../../visitor/includes/db_connect.php';

$recordsPerPage = 9;
$search = trim($_GET['search'] ?? '');

/* =========================
   COUNT TOTAL RECORDS
========================= */

$countStmt = $conn->prepare("
    SELECT COUNT(*)
    FROM passes p
    JOIN users u ON p.visitor_id = u.id
    WHERE p.status = 'Pending'
    AND (
        :search = ''
        OR p.pass_number LIKE :searchLike
        OR u.name LIKE :searchLike
        OR u.email LIKE :searchLike
        OR p.destination LIKE :searchLike
        OR p.purpose LIKE :searchLike
    )
");

$countStmt->bindValue(':search', $search);
$countStmt->bindValue(':searchLike', "%{$search}%");
$countStmt->execute();

$totalRecords = $countStmt->fetchColumn();
$totalPages = $totalRecords > 0 ? ceil($totalRecords / $recordsPerPage) : 1;

/* =========================
   PAGINATION
========================= */

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if ($page < 1) {
    $page = 1;
}

if ($page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $recordsPerPage;

/* =========================
   APPROVE / REJECT AJAX
========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    $passId = $_POST['pass_id'];
    $action = $_POST['action'];

    try {

        if ($action === 'approve') {

            $validFrom = $_POST['valid_from'];
            $validTo   = $_POST['valid_to'];

            $stmt = $conn->prepare("
                UPDATE passes
                SET status='Approved',
                    start_date=?,
                    end_date=?
                WHERE id=?
            ");

            $stmt->execute([
                $validFrom,
                $validTo,
                $passId
            ]);

            echo json_encode([
                'success' => true
            ]);
            exit;
        }

        if ($action === 'reject') {

            $reason = $_POST['reason'];

            $stmt = $conn->prepare("
                UPDATE passes
                SET status='Rejected',
                    remarks=?
                WHERE id=?
            ");

            $stmt->execute([
                $reason,
                $passId
            ]);

            echo json_encode([
                'success' => true
            ]);
            exit;
        }

    } catch(PDOException $e){

        echo json_encode([
            'success' => false,
            'error' => $e->getMessage()
        ]);

        exit;
    }
}

/* =========================
   FETCH PENDING PASSES
========================= */

try {

    $stmt = $conn->prepare("
        SELECT
            p.id,
            p.pass_number,
            p.purpose,
            p.destination,
            p.start_date,
            p.end_date,
            p.vehicle_number,
            p.status,
            p.applied_at,
            u.name,
            u.email
        FROM passes p
        JOIN users u
            ON p.visitor_id = u.id
        WHERE p.status = 'Pending'
        AND (
            :search = ''
            OR p.pass_number LIKE :searchLike
            OR u.name LIKE :searchLike
            OR u.email LIKE :searchLike
            OR p.destination LIKE :searchLike
            OR p.purpose LIKE :searchLike
        )
        ORDER BY p.applied_at DESC
        LIMIT :limit OFFSET :offset
    ");

    $stmt->bindValue(':search', $search);
    $stmt->bindValue(':searchLike', "%{$search}%");
    $stmt->bindValue(':limit', $recordsPerPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

    $stmt->execute();

    $pending_passes = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e){

    die("Error fetching pending requests: " . $e->getMessage());
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pending Pass Requests - PortPass Admin</title>

  <!-- Fonts & Icons -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

  <div class="app-container">

    <!-- Sidebar Navigation -->
    <aside class="sidebar" id="appSidebar">
      <div class="sidebar-header">
        <img src="../assets/logo.svg" alt="PortPass Logo" class="logo-img">
        <span class="brand-name">PortPass</span>
      </div>

      <nav class="sidebar-menu">
        <div class="menu-label">Main Navigation</div>
        <a href="dashboard.php" class="nav-item">
          <i class="fa-solid fa-chart-pie"></i>
          <span>Dashboard</span>
        </a>
        <a href="pending_requests.php" class="nav-item active">
          <i class="fa-solid fa-clock-rotate-left"></i>
          <span>Pending Requests</span>
           
        </a>
        <a href="passes.php" class="nav-item">
          <i class="fa-solid fa-id-card"></i>
          <span>All Passes</span>
        </a>
        <a href="visitors.php" class="nav-item">
          <i class="fa-solid fa-users-gear"></i>
          <span>Visitor Management</span>
        </a>

        <div class="menu-label">Account</div>
        <a href="profile.html" class="nav-item">
          <i class="fa-solid fa-user-shield"></i>
          <span>Admin Profile</span>
        </a>
        <a href="../../home/login.php" class="nav-item">
          <i class="fa-solid fa-right-from-bracket"></i>
          <span>Logout</span>
        </a>
      </nav>

      <div class="sidebar-footer">
        <div class="user-profile-badge">
          <div class="avatar">AD</div>
          <div class="user-info">
            <span class="user-name">Port Control Officer</span>
            <span class="user-role">Administrator</span>
          </div>
        </div>
      </div>
    </aside>

    <!-- Main Wrapper -->
    <div class="main-wrapper">

      <header class="top-header">
        <div class="header-left">
          <button class="mobile-menu-btn" id="mobileMenuBtn">
            <i class="fa-solid fa-bars"></i>
          </button>
          <div class="search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="tableSearchInput" placeholder="Filter pending requests...">
          </div>
        </div>

        <div class="header-right">
          <div class="date-widget" id="currentDateWidget">
            <i class="fa-regular fa-calendar-check"></i> Loading Date...
          </div>
          <div class="icon-btn" title="Notifications">
            <i class="fa-regular fa-bell"></i>
            <span class="dot-indicator"></span>
          </div>
        </div>
      </header>

      <main class="page-content">

        <!-- Page Header Card -->
        <div class="table-card" style="margin-bottom: 1.5rem;">
          <div class="table-card-header" style="margin-bottom: 0;">
            <div class="header-title-group">
              <h3><i class="fa-solid fa-hourglass-half" style="color: var(--color-warning); margin-right: 0.5rem;"></i> Pending Approval Queue</h3>
              <p>visitor applications awaiting security authorization</p>
            </div>
            <div class="table-controls">
              <span class="badge status-pending" style="font-size: 0.85rem; padding: 0.4rem 1rem;">
                <span class="badge-dot"></span> Awaiting Action
              </span>
            </div>
          </div>
        </div>

        <!-- Pending Queue Table -->
        <section class="table-card">
          <div class="table-responsive">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Visitor Info</th>
                  <th>Request Code</th>
                  <th>Purpose / Terminal Details</th>
                  <th>Applied On</th>
                  <th>Security Status</th>
                  <th>Action Required</th>
                </tr>
              </thead>
              <tbody>
<?php if (!empty($pending_passes)): ?>
    <?php foreach ($pending_passes as $pass): ?>
        <tr id="request-row-<?php echo $pass['id']; ?>" data-status="pending">
            <td>
                <div class="visitor-cell">
                    <div class="visitor-avatar">
                        <?php echo strtoupper(substr($pass['name'],0,2)); ?>
                    </div>
                    <div class="visitor-details">
                        <span class="visitor-name"><?php echo htmlspecialchars($pass['name']); ?></span>
                        <span class="visitor-email"><?php echo htmlspecialchars($pass['email']); ?></span>
                    </div>
                </div>
            </td>
            <td><span class="pass-code"><?php echo htmlspecialchars($pass['pass_number']); ?></span></td>
            <td><?php echo htmlspecialchars($pass['purpose'] . " - " . $pass['destination']); ?></td>
            <td><?php echo date("M d, Y", strtotime($pass['applied_at'])); ?></td>
            <td><span class="badge status-pending"><span class="badge-dot"></span> <?php echo htmlspecialchars($pass['status']); ?></span></td>
            <td>
                <div class="action-btns">
                    <button class="btn btn-success btn-sm" onclick="triggerApprovePass('<?php echo $pass['id']; ?>','<?php echo htmlspecialchars($pass['name']); ?>','<?php echo htmlspecialchars($pass['pass_number']); ?>')">
                        <i class="fa-solid fa-check"></i> Approve
                    </button>
                    <button class="btn btn-danger btn-sm" onclick="triggerRejectPass('<?php echo $pass['id']; ?>','<?php echo htmlspecialchars($pass['name']); ?>','<?php echo htmlspecialchars($pass['pass_number']); ?>')">
                        <i class="fa-solid fa-xmark"></i> Reject
                    </button>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr><td colspan="6">No pending requests found.</td></tr>
<?php endif; ?>
</tbody>

              
            </table>
          </div>
          <div class="table-pagination" style="text-align:center; margin-top:1rem;">
          <div class="pagination-btns" style="display:inline-flex; align-items:center; gap:10px;">
            <?php if ($page > 1): ?>
              <a class="page-btn"
                href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>">
                  <i class="fa-solid fa-chevron-left"></i>
              </a>
            <?php endif; ?>

            <span class="page-info">Page <?php echo $page; ?> of <?php echo $totalPages; ?></span>

            <?php if ($page < $totalPages): ?>
              <a class="page-btn"
                href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>">
                  <i class="fa-solid fa-chevron-right"></i>
              </a>
            <?php endif; ?>
          </div>
          </div>

        </section>

      </main>
    </div>

  </div>

  <!-- MODALS -->
  <div class="modal-backdrop" id="approvePassModal">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 class="modal-title"><i class="fa-solid fa-circle-check"></i> Approve Pass Application</h3>
        <button class="close-modal-btn">&times;</button>
      </div>
      <div class="modal-body">
        <div class="pass-detail-summary">
          <div class="detail-item">
            <span class="label">Visitor</span>
            <span class="value" id="approveVisitorName">Maritime Transport Inc.</span>
          </div>
          <div class="detail-item">
            <span class="label">Pass Code</span>
            <span class="value" id="approvePassCode">PASS-201</span>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Valid From Date <span class="required">*</span></label>
            <input type="date" class="form-control" id="approveValidFrom">
          </div>
          <div class="form-group">
            <label>Valid To Date (Expiry) <span class="required">*</span></label>
            <input type="date" class="form-control" id="approveValidTo">
          </div>
        </div>

        <div class="form-group">
          <label>Admin Instructions for Gate Guard</label>
          <textarea class="form-control" placeholder="Optional security notes..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary btn-modal-close">Cancel</button>
        <button class="btn btn-success" onclick="confirmApprovePass()">
          <i class="fa-solid fa-check"></i> Issue Approved Pass
        </button>
      </div>
    </div>
  </div>

  <div class="modal-backdrop" id="rejectPassModal">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 class="modal-title" style="color: var(--color-danger);"><i class="fa-solid fa-circle-xmark"></i> Reject Application</h3>
        <button class="close-modal-btn">&times;</button>
      </div>
      <div class="modal-body">
        <div class="pass-detail-summary">
          <div class="detail-item">
            <span class="label">Visitor</span>
            <span class="value" id="rejectVisitorName">Maritime Transport Inc.</span>
          </div>
          <div class="detail-item">
            <span class="label">Pass Code</span>
            <span class="value" id="rejectPassCode">PASS-201</span>
          </div>
        </div>

        <div class="form-group">
          <label>Rejection Reason <span class="required">*</span></label>
          <textarea class="form-control" id="rejectReasonInput" placeholder="Specify why this pass was rejected so visitor can fix and re-apply..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary btn-modal-close">Cancel</button>
        <button class="btn btn-danger" onclick="confirmRejectPass()">
          <i class="fa-solid fa-xmark"></i> Confirm Rejection
        </button>
      </div>
    </div>
  </div>
<script>
  initPagination(<?php echo $totalPages; ?>);
</script>
  <script src="../js/main.js"></script>
</body>
</html>
