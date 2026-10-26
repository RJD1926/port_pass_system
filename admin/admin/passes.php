<?php
require_once '../../visitor/includes/db_connect.php';


// 🔹 Auto-update expired passes before anything else
$conn->exec("
    UPDATE passes 
    SET status = 'Expired' 
    WHERE status = 'Approved' 
      AND end_date < CURDATE()
");

// If detail_id is requested, return JSON for modal
if (isset($_GET['detail_id'])) {
    $id = (int)$_GET['detail_id'];
    $stmt = $conn->prepare("
        SELECT p.pass_number, p.status, p.start_date, p.end_date, 
              u.name
        FROM passes p
        JOIN users u ON p.visitor_id = u.id
        WHERE p.id = :id
    ");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $pass = $stmt->fetch(PDO::FETCH_ASSOC);

    header('Content-Type: application/json'); // important!
    if ($pass) {
        echo json_encode(['success' => true, 'pass' => $pass]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Pass not found']);
    }
    exit; // stop normal HTML rendering
}

// ---------------- Pagination setup ----------------
$recordsPerPage = 9;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

// Build WHERE clause
$where = "(:search = '' OR p.pass_number LIKE :search OR u.name LIKE :search)";
if ($filter !== 'all') {
    $where .= " AND p.status = :filter";
}

// Count total records
$countStmt = $conn->prepare("
    SELECT COUNT(*) 
    FROM passes p
    JOIN users u ON p.visitor_id = u.id
    WHERE $where
");
$countStmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
if ($filter !== 'all') {
    $countStmt->bindValue(':filter', $filter, PDO::PARAM_STR);
}
$countStmt->execute();
$totalRecords = $countStmt->fetchColumn();

$totalPages = $totalRecords > 0 ? ceil($totalRecords / $recordsPerPage) : 1;

// Current page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
if ($page > $totalPages) $page = $totalPages;

$offset = ($page - 1) * $recordsPerPage;

// Fetch records
$stmt = $conn->prepare("
    SELECT p.id, p.pass_number, p.purpose, p.destination, p.start_date, p.end_date, 
           p.vehicle_number, p.status, p.applied_at, p.check_in, p.check_out, p.remarks,
           u.name, u.email
    FROM passes p
    JOIN users u ON p.visitor_id = u.id
    WHERE $where
    ORDER BY p.applied_at DESC
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':search', "%$search%", PDO::PARAM_STR);
if ($filter !== 'all') {
    $stmt->bindValue(':filter', $filter, PDO::PARAM_STR);
}
$stmt->bindValue(':limit', $recordsPerPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$all_passes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>





<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>All Pass Records - PortPass Admin</title>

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
        <a href="pending_requests.php" class="nav-item">
          <i class="fa-solid fa-clock-rotate-left"></i>
          <span>Pending Requests</span>
          
        </a>
        <a href="passes.php" class="nav-item active">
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

    <!-- Main Content -->
    <div class="main-wrapper">

      <header class="top-header">
        <div class="header-left">
          <button class="mobile-menu-btn" id="mobileMenuBtn">
            <i class="fa-solid fa-bars"></i>
          </button>
          <div class="search-box">
  <i class="fa-solid fa-magnifying-glass"></i>
  <input type="text" id="tableSearchInput" placeholder="Search pass code or visitor name...">
</div>


        </div>

        <div class="header-right">
          <div class="date-widget" id="currentDateWidget">
            <i class="fa-regular fa-calendar-check"></i> Loading Date...
          </div>
          <div class="icon-btn" title="Notifications">
            <i class="fa-regular fa-bell"></i>
          </div>
        </div>
      </header>

      <main class="page-content">

        <!-- Master Passes Table Card -->
        <section class="table-card">
          <div class="table-card-header">
            <div class="header-title-group">
              <h3><i class="fa-solid fa-id-card" style="color: var(--color-primary-light); margin-right: 0.5rem;"></i> Master Pass Registry</h3>
              <p>Complete historical log of all issued, pending, rejected, and used passes with gate check-in/out audit timestamps</p>
            </div>

            <div class="table-controls">
              <div class="tab-pills">
                <button class="tab-pill active" data-filter="all">All</button>
                <button class="tab-pill" data-filter="approved">Approved</button>
                <button class="tab-pill" data-filter="pending">Pending</button>
                <button class="tab-pill" data-filter="rejected">Rejected</button>
                <button class="tab-pill" data-filter="expired">Expired</button>
              </div>
            </div>
          </div>

          <div class="table-responsive">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Pass Code</th>
                  <th>Visitor</th>
                  <th>Visit Details</th>
                  <th>Status</th>
                  <th>Valid Range</th>
                  <!-- <th>Check-In Time</th> -->
                  <!-- <th>Check-Out Time</th> -->
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
              <?php if (!empty($all_passes)): ?>
                <?php foreach ($all_passes as $pass): ?>
                  <tr data-status="<?php echo strtolower($pass['status']); ?>">
                    <td><span class="pass-code"><?php echo htmlspecialchars($pass['pass_number']); ?></span></td>
                    <td>
                      <div class="visitor-cell">
                        <div class="visitor-avatar"><?php echo strtoupper(substr($pass['name'],0,2)); ?></div>
                        <div class="visitor-details">
                          <span class="visitor-name"><?php echo htmlspecialchars($pass['name']); ?></span>
                          <span class="visitor-email"><?php echo htmlspecialchars($pass['email']); ?></span>
                        </div>
                      </div>
                    </td>
                    <td><?php echo htmlspecialchars($pass['purpose'] . " - " . $pass['destination']); ?></td>
                    <td><span class="badge status-<?php echo strtolower($pass['status']); ?>"><span class="badge-dot"></span> <?php echo htmlspecialchars($pass['status']); ?></span></td>
                    <td>
                      <?php 
                        echo $pass['start_date'] ? date("M d, Y", strtotime($pass['start_date'])) : 'N/A';
                        echo " - ";
                        echo $pass['end_date'] ? date("M d, Y", strtotime($pass['end_date'])) : 'N/A';
                      ?>
                    </td>
                    <!-- <td><?php echo $pass['check_in'] ?? '—'; ?></td> -->
                    <!-- <td><?php echo $pass['check_out'] ?? '—'; ?></td> -->
                    <td>
                      <div class="action-btns">
                        <button class="icon-action-btn view-btn" onclick="viewPassDetails(<?= $pass['id'] ?>)">
                          <i class="fa-regular fa-eye"></i>
                        </button>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr><td colspan="8">No pass records found.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
        <div class="table-pagination" style="text-align:center; margin-top:1rem;">
  <div class="pagination-btns" style="display:inline-flex; align-items:center; gap:10px;">
    <?php if ($page > 1): ?>
      <a class="page-btn" href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>&filter=<?php echo urlencode($filter); ?>">
        <i class="fa-solid fa-chevron-left"></i>
      </a>
    <?php endif; ?>

    <span class="page-info">Page <?php echo $page; ?> of <?php echo $totalPages; ?></span>

    <?php if ($page < $totalPages): ?>
      <a class="page-btn" href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>&filter=<?php echo urlencode($filter); ?>">
        <i class="fa-solid fa-chevron-right"></i>
      </a>
    <?php endif; ?>
  </div>
</div>
</section>

      </main>
    </div>

  </div>

  <!-- View Pass Details Modal -->
<div class="modal-backdrop" id="viewPassDetailModal">
  <div class="modal-dialog">
    <div class="modal-header">
      <h3 class="modal-title"><i class="fa-solid fa-id-card"></i> Pass Audit & Check-In Log</h3>
      <button class="close-modal-btn">&times;</button>
    </div>
    <div class="modal-body">
      <div class="detail-item"><span class="label">Pass Code &ensp; &ensp; &ensp; &ensp; &ensp; &nbsp; &nbsp; :   </span><span class="value" id="modal-pass-code"></span></div>
      <div class="detail-item"><span class="label">Status &ensp;  &ensp; &ensp; &ensp; &ensp; &ensp; &ensp; &ensp; &ensp;:  </span><span class="value" id="modal-status"></span></div>
      <div class="detail-item"><span class="label">Visitor  &ensp; &ensp; &ensp; &ensp; &ensp; &ensp; &ensp; &nbsp; &nbsp; &nbsp;:  </span><span class="value" id="modal-visitor"></span></div>
      <div class="detail-item"><span class="label">Valid Dates  &ensp; &ensp; &ensp; &ensp; &ensp; &nbsp;:  </span><span class="value" id="modal-valid-dates"></span></div>
      <!-- <div class="detail-item"><span class="label">Guard Check-In  &ensp; &nbsp;  &nbsp; &nbsp;:  </span><span class="value" id="modal-check-in"></span></div> -->
      <!-- <div class="detail-item"><span class="label">Guard Check-Out &nbsp; &nbsp; &nbsp;:  </span><span class="value" id="modal-check-out"></span></div> -->
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary btn-modal-close">Close</button>
    </div>
  </div>
</div>


  <!-- Initialize pagination dynamically -->
  <script>
    initPagination(<?php echo $totalPages; ?>);
  </script>

  <!-- Load main.js which contains viewPassDetails and other logic -->
  <script src="../js/main.js"></script>
</body>
</html>
