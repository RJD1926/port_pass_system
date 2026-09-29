<?php
// connect to DB
require_once '../../visitor/includes/db_connect.php';

// Stats queries
$totalVisitors   = $conn->query("SELECT COUNT(*) FROM users WHERE role='visitor'")->fetchColumn();
$pendingRequests = $conn->query("SELECT COUNT(*) FROM passes WHERE status='Pending'")->fetchColumn();
$approvedPasses  = $conn->query("SELECT COUNT(*) FROM passes WHERE status='Approved'")->fetchColumn();
$activeGuards    = $conn->query("SELECT COUNT(*) FROM users WHERE role='guard'")->fetchColumn();

// Recent passes (latest 10)
$recentPasses = $conn->query("
    SELECT p.*, u.name 
    FROM passes p 
    JOIN users u ON p.visitor_id = u.id 
    ORDER BY p.applied_at DESC 
    LIMIT 10
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PPMS Admin Dashboard - PortPass Management System</title>

  <!-- Google Fonts & Icons -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <!-- Compiled Stylesheet -->
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="app-container">

  <!-- Sidebar -->
  <aside class="sidebar" id="appSidebar">
    <div class="sidebar-header">
      <img src="../assets/logo.svg" alt="PortPass Logo" class="logo-img">
      <span class="brand-name">PortPass</span>
    </div>
    <nav class="sidebar-menu">
      <div class="menu-label">Main Navigation</div>
      <a href="dashboard.php" class="nav-item active"><i class="fa-solid fa-chart-pie"></i><span>Dashboard</span></a>
      <a href="pending_requests.php" class="nav-item"><i class="fa-solid fa-clock-rotate-left"></i><span>Pending Requests</span></a>
      <a href="passes.php" class="nav-item"><i class="fa-solid fa-id-card"></i><span>All Passes</span></a>
      <a href="visitors.php" class="nav-item"><i class="fa-solid fa-users-gear"></i><span>Visitor Management</span></a>
      <div class="menu-label">Account</div>
      <a href="profile.html" class="nav-item"><i class="fa-solid fa-user-shield"></i><span>Admin Profile</span></a>
      <a href="../../home/login.php" class="nav-item"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a>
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

    <!-- Header -->
    <header class="top-header">
      <div class="header-left">
        <button class="mobile-menu-btn" id="mobileMenuBtn"><i class="fa-solid fa-bars"></i></button>
        <span class="brand-header-title">PPMS</span>
      </div>
      <div class="header-right">
        <div class="date-widget"><i class="fa-regular fa-calendar-check"></i> <?= date('d M Y') ?></div>
        <div class="search-box">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" id="tableSearchInput" placeholder="Search pass code or visitor name...">
        </div>
        <div class="icon-btn" title="Notifications"><i class="fa-regular fa-bell"></i><span class="dot-indicator"></span></div>
        <a href="profile.html" class="icon-btn" title="Profile Settings"><i class="fa-regular fa-user"></i></a>
      </div>
    </header>

    <!-- Page Content -->
    <main class="page-content">

      <!-- Welcome Banner -->
      <section class="welcome-banner">
        <div class="banner-content">
          <h1>Welcome Banner</h1>
          <p>Welcome to the smart booking logistics, industrial control room, digital security pass system, container terminals.</p>
        </div>
      </section>

      <!-- Statistics -->
      <div style="margin-bottom:0.75rem;font-size:1.1rem;font-weight:700;color:#0F172A;">Statistics</div>
      <section class="stats-grid">
        <div class="stat-card card-blue">
          <div class="stat-header"><span class="stat-title">Total Visitors</span><div class="stat-icon-wrapper"><i class="fa-solid fa-lightbulb"></i></div></div>
          <div class="stat-body"><span class="stat-value"><?= $totalVisitors ?></span></div>
        </div>
        <div class="stat-card card-navy">
          <div class="stat-header"><span class="stat-title">Pending Requests</span><div class="stat-icon-wrapper"><i class="fa-solid fa-file-invoice"></i></div></div>
          <div class="stat-body"><span class="stat-value"><?= $pendingRequests ?></span></div>
        </div>
        <div class="stat-card card-emerald">
          <div class="stat-header"><span class="stat-title">Approved Passes</span><div class="stat-icon-wrapper"><i class="fa-solid fa-user-shield"></i></div></div>
          <div class="stat-body"><span class="stat-value"><?= $approvedPasses ?></span></div>
        </div>
        <div class="stat-card card-dark">
          <div class="stat-header"><span class="stat-title">Active Guards</span><div class="stat-icon-wrapper"><i class="fa-solid fa-shield-halved"></i></div></div>
          <div class="stat-body"><span class="stat-value"><?= $activeGuards ?></span></div>
        </div>
      </section>

      <!-- Recent Pass Requests -->
      <section class="table-card">
        <div class="table-card-header">
          <div class="header-title-group"><h3>Recent Pass </h3></div>
        </div>
        <div class="table-responsive">
          <table class="data-table">
            <thead>
              <tr><th>Name</th><th>Duration</th><th>Destination</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
              <?php foreach($recentPasses as $p): ?>
              <tr data-status="<?= strtolower($p['status']) ?>">
                <td>
                  <div class="visitor-cell">
                    <div class="visitor-avatar"><?= strtoupper(substr($p['name'],0,2)) ?></div>
                    <div class="visitor-details"><span class="visitor-name"><?= htmlspecialchars($p['name']) ?></span></div>
                  </div>
                </td>
                <td><?= htmlspecialchars($p['start_date']) ?> - <?= htmlspecialchars($p['end_date']) ?></td>
                <td><?= htmlspecialchars($p['destination']) ?></td>
                <td><span class="badge status-<?= strtolower($p['status']) ?>"><span class="badge-dot"></span> <?= htmlspecialchars($p['status']) ?></span></td>
                <td>
                  <div class="action-btns">
                        <button class="icon-action-btn view-btn" onclick="viewPassDetails(<?= $p['id'] ?>)">
                          <i class="fa-regular fa-eye"></i>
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
      <div class="detail-item"><span class="label">Guard Check-In  &ensp; &nbsp;  &nbsp; &nbsp;:  </span><span class="value" id="modal-check-in"></span></div>
      <div class="detail-item"><span class="label">Guard Check-Out &nbsp; &nbsp; &nbsp;:  </span><span class="value" id="modal-check-out"></span></div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary btn-modal-close">Close</button>
    </div>
  </div>
</div>

<script src="../js/main.js"></script>
</body>
</html>
