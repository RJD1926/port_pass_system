<?php
require_once '../../visitor/includes/db_connect.php';

// Handle AJAX actions
if (isset($_POST['action'])) {
    header('Content-Type: application/json');

    if ($_POST['action'] === 'history') {
        $id = (int)$_POST['id'];
        $stmt = $conn->prepare("SELECT name,email,phone FROM users WHERE id=? AND role='visitor'");
        $stmt->execute([$id]);
        $visitor = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($visitor) {
            $passes = $conn->prepare("SELECT pass_number,destination,status,applied_at FROM passes WHERE visitor_id=? ORDER BY applied_at DESC");
            $passes->execute([$id]);
            echo json_encode(['success'=>true,'visitor'=>$visitor,'passes'=>$passes->fetchAll(PDO::FETCH_ASSOC)]);
        } else {
            echo json_encode(['success'=>false,'error'=>'Visitor not found']);
        }
        exit;
    }

    if ($_POST['action'] === 'update') {
        $id    = (int)$_POST['id'];
        $name  = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];

        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, phone=? WHERE id=? AND role='visitor'");
        $ok = $stmt->execute([$name,$email,$phone,$id]);
        echo json_encode(['success'=>$ok]);
        exit;
    }

    if ($_POST['action'] === 'delete') {
    $id = (int)$_POST['id'];

    // First delete check-in/out records linked to visitor's passes
    $stmt = $conn->prepare("DELETE FROM pass_visits WHERE pass_id IN (SELECT id FROM passes WHERE visitor_id=?)");
    $stmt->execute([$id]);

    // Then delete passes linked to visitor
    $stmt = $conn->prepare("DELETE FROM passes WHERE visitor_id=?");
    $stmt->execute([$id]);

    // Finally delete the visitor itself
    $stmt = $conn->prepare("DELETE FROM users WHERE id=? AND role='visitor'");
    $ok = $stmt->execute([$id]);

    echo json_encode(['success'=>$ok]);
    exit;
  }

}

// Normal page load: fetch all visitors
// Search
$search = trim($_GET['search'] ?? '');

$sql = "
SELECT
    u.id,
    u.name,
    u.email,
    u.phone,
    u.created_at,
    COUNT(p.id) AS total_passes,
    MAX(p.applied_at) AS last_activity
FROM users u
LEFT JOIN passes p ON u.id = p.visitor_id
WHERE u.role = 'visitor'
";

$params = [];

if (!empty($search)) {
    $sql .= "
    AND (
        u.name LIKE ?
        OR u.email LIKE ?
        OR u.phone LIKE ?
    )
    ";

    $searchTerm = "%{$search}%";

    $params[] = $searchTerm;
    $params[] = $searchTerm;
    $params[] = $searchTerm;
}

$sql .= "
GROUP BY u.id
ORDER BY u.created_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->execute($params);

$visitors = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Visitor Management - PortPass Admin</title>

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
        <a href="passes.php" class="nav-item">
          <i class="fa-solid fa-id-card"></i>
          <span>All Passes</span>
        </a>
        <a href="visitors.php" class="nav-item active">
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

    <div class="main-wrapper">

      <header class="top-header">
        <div class="header-left">
          <button class="mobile-menu-btn" id="mobileMenuBtn">
            <i class="fa-solid fa-bars"></i>
          </button>
          <div class="search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="tableSearchInput" placeholder="Search visitor name, email or phone...">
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

        <!-- Visitor Directory Card -->
        <section class="table-card">
          <div class="table-card-header">
            <div class="header-title-group">
              <h3><i class="fa-solid fa-users-gear" style="color: var(--color-primary-light); margin-right: 0.5rem;"></i> Visitor Directory & History</h3>
              <p>Manage registered port visitors, update contact credentials, and inspect pass request history</p>
            </div>
          </div>

          <div class="table-responsive">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Visitor Profile</th>
                  <th>Phone Contact</th>
                  <th>Registered Date</th>
                  <th>Total Passes</th>
                  <th>Last Activity</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($visitors as $v): ?>
                <tr>
                  <td>
                    <div class="visitor-cell">
                      <div class="visitor-avatar"><?= strtoupper(substr($v['name'],0,2)) ?></div>
                      <div class="visitor-details">
                        <span class="visitor-name"><?= htmlspecialchars($v['name']) ?></span>
                        <span class="visitor-email"><?= htmlspecialchars($v['email']) ?></span>
                      </div>
                    </div>
                  </td>
                  <td><?= htmlspecialchars($v['phone']) ?></td>
                  <td><?= date("M d, Y", strtotime($v['created_at'])) ?></td>
                  <td><span class="badge status-used"><span class="badge-dot"></span> <?= $v['total_passes'] ?> Passes</span></td>
                  <td><?= $v['last_activity'] ? date("M d, Y", strtotime($v['last_activity'])) : '—' ?></td>
                  <td>
                    <div class="action-btns">
                      <button class="icon-action-btn view-btn" onclick="triggerVisitorHistory(<?= $v['id'] ?>)">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                      </button>
                      <button class="icon-action-btn" style="color: var(--color-primary-light);" onclick="triggerEditVisitor(<?= $v['id'] ?>)">
                        <i class="fa-regular fa-pen-to-square"></i>
                      </button>
                      <button class="icon-action-btn delete-btn" onclick="confirmDeleteVisitor(<?= $v['id'] ?>)">
                        <i class="fa-regular fa-trash-can"></i>
                      </button>
                    </div>
                  </td>
                </tr>
                <?php endforeach; ?>
                </tbody>


            </table>
          </div>
        </section>

      </main>
    </div>

  </div>

  <!-- MODAL: Visitor History Modal -->
  <div class="modal-backdrop" id="visitorHistoryModal">
    <div class="modal-dialog modal-lg">
      <div class="modal-header">
        <h3 class="modal-title"><i class="fa-solid fa-clock-rotate-left"></i> Visitor Pass Request History</h3>
        <button class="close-modal-btn">&times;</button>
      </div>
      <div class="modal-body">
        <div class="pass-detail-summary">
          <div class="detail-item">
            <span class="label">Visitor</span>
            <span class="value" id="historyVisitorName"> </span>
          </div>
          <div class="detail-item">
            <span class="label">Email</span>
            <span class="value" id="historyVisitorEmail"> </span>
          </div>
        </div>

        <table class="data-table">
          <thead>
            <tr>
              <th>Pass Code</th>
              <th>Visit Details</th>
              <th>Status</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><span class="pass-code">PASS-101</span></td>
              <td>Cargo Inspection</td>
              <td><span class="badge status-pending"><span class="badge-dot"></span> Pending</span></td>
              <td>Apr 10, 2026</td>
            </tr>
            <tr>
              <td><span class="pass-code">PASS-094</span></td>
              <td>Container Unloading Gate B</td>
              <td><span class="badge status-used"><span class="badge-dot"></span> Used</span></td>
              <td>Mar 22, 2026</td>
            </tr>
            <tr>
              <td><span class="pass-code">PASS-072</span></td>
              <td>Equipment Delivery</td>
              <td><span class="badge status-rejected"><span class="badge-dot"></span> Rejected</span></td>
              <td>Feb 15, 2026</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary btn-modal-close">Close</button>
      </div>
    </div>
  </div>

  <!-- MODAL: Edit Visitor Modal -->
  <div class="modal-backdrop" id="editVisitorModal">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 class="modal-title"><i class="fa-regular fa-pen-to-square"></i> Edit Visitor Profile</h3>
        <button class="close-modal-btn">&times;</button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Full Name / Company Name <span class="required">*</span></label>
          <input type="text" class="form-control" id="editVisitorName">
        </div>
        <div class="form-group">
          <label>Email Address <span class="required">*</span></label>
          <input type="email" class="form-control" id="editVisitorEmail">
        </div>
        <div class="form-group">
          <label>Phone Contact <span class="required">*</span></label>
          <input type="text" class="form-control" id="editVisitorPhone">
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary btn-modal-close">Cancel</button>
        <button class="btn btn-primary" onclick="saveVisitorChanges()">Save Changes</button>
      </div>
    </div>
  </div>

  <script src="../js/main.js"></script>
</body>
</html>
