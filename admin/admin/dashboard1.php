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

    <!-- Dark Navy Sidebar Navigation -->
    <aside class="sidebar" id="appSidebar">
      <div class="sidebar-header">
        <img src="../assets/logo.svg" alt="PortPass Logo" class="logo-img">
        <span class="brand-name">PortPass</span>
      </div>

      <nav class="sidebar-menu">
        <div class="menu-label">Main Navigation</div>
        <a href="dashboard.php" class="nav-item active">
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
        <a href="visitors.html" class="nav-item">
          <i class="fa-solid fa-users-gear"></i>
          <span>Visitors</span>
        </a>

        <div class="menu-label">Account</div>
        <a href="profile.html" class="nav-item">
          <i class="fa-solid fa-user-shield"></i>
          <span>Profile</span>
        </a>
        <a href="../login.html" class="nav-item">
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

    <!-- Main Content Wrapper -->
    <div class="main-wrapper">

      <!-- Header Topbar (Light Header from Mockup) -->
      <header class="top-header">
        <div class="header-left">
          <button class="mobile-menu-btn" id="mobileMenuBtn">
            <i class="fa-solid fa-bars"></i>
          </button>
          <span class="brand-header-title">PPMS</span>
        </div>

        <div class="header-right">
          <div class="date-widget" id="currentDateWidget">
            <i class="fa-regular fa-calendar-check"></i> Current Date
          </div>
          <div class="search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="tableSearchInput" placeholder="Search pass code or visitor name...">
          </div>
          <div class="icon-btn" title="Notifications">
            <i class="fa-regular fa-bell"></i>
            <span class="dot-indicator"></span>
          </div>
          <a href="profile.html" class="icon-btn" title="Profile Settings">
            <i class="fa-regular fa-user"></i>
          </a>
        </div>
      </header>

      <!-- Page Body Content -->
      <main class="page-content">

        <!-- Welcome Banner -->
        <section class="welcome-banner">
          <div class="banner-content">
            <h1>Welcome Banner</h1>
            <p>Welcome to the smart booking logistics, industrial control room, digital security pass system, container terminals.</p>
          </div>
        </section>

        <!-- 4 Vibrant Statistics Cards Grid (Matching Exact Mockup Colors & Values) -->
        <div style="margin-bottom: 0.75rem; font-size: 1.1rem; font-weight: 700; color: #0F172A;">Statistics</div>
        <section class="stats-grid">
          <!-- Card 1: Total Visitors (Cyan Gradient) -->
          <!-- Card 1: Total Visitors -->
<div class="stat-card card-blue">
  <div class="stat-header">
    <span class="stat-title">Total Visitors</span>
    <div class="stat-icon-wrapper">
      <i class="fa-solid fa-lightbulb"></i>
    </div>
  </div>
  <div class="stat-body">
    <span class="stat-value"><?= $totalVisitors ?></span>
  </div>
</div>

<!-- Card 2: Pending Requests -->
<div class="stat-card card-navy">
  <div class="stat-header">
    <span class="stat-title">Pending Requests</span>
    <div class="stat-icon-wrapper">
      <i class="fa-solid fa-file-invoice"></i>
    </div>
  </div>
  <div class="stat-body">
    <span class="stat-value"><?= $pendingRequests ?></span>
  </div>
</div>

<!-- Card 3: Approved Passes -->
<div class="stat-card card-emerald">
  <div class="stat-header">
    <span class="stat-title">Approved Passes</span>
    <div class="stat-icon-wrapper">
      <i class="fa-solid fa-user-shield"></i>
    </div>
  </div>
  <div class="stat-body">
    <span class="stat-value"><?= $approvedPasses ?></span>
  </div>
</div>

<!-- Card 4: Active Guards -->
<div class="stat-card card-dark">
  <div class="stat-header">
    <span class="stat-title">Active Guards</span>
    <div class="stat-icon-wrapper">
      <i class="fa-solid fa-shield-halved"></i>
    </div>
  </div>
  <div class="stat-body">
    <span class="stat-value"><?= $activeGuards ?></span>
  </div>
</div>

        </section>

        <!-- Recent Pass Requests Data Table Card -->
        <section class="table-card">
          <div class="table-card-header">
            <div class="header-title-group">
              <h3>Recent Pass Requests</h3>
            </div>

            <div class="table-controls">
              <div class="tab-pills">
                <button class="tab-pill active" data-filter="all">All</button>
                <button class="tab-pill" data-filter="pending">Pending</button>
                <button class="tab-pill" data-filter="approved">Approved</button>
                <button class="tab-pill" data-filter="rejected">Rejected</button>
              </div>
            </div>
          </div>

          <div class="table-responsive">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Duration</th>
                  <th>State</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>

                

                <!-- Row 1-->
                <tr id="request-row-106" data-status="approved">
                  <td>
                    <div class="visitor-cell">
                      <div class="visitor-avatar">PE</div>
                      <div class="visitor-details">
                        <span class="visitor-name">Port Entryside</span>
                      </div>
                    </div>
                  </td>
                  <td>Apr 15, 2026</td>
                  <td>Nov 15, 2026</td>
                  <td><span class="badge status-approved"><span class="badge-dot"></span> Approved</span></td>
                  <td>
                    <div class="action-btns">
                      <button class="icon-action-btn view-btn" title="View Details" onclick="viewPassDetails('106')">
                        <i class="fa-regular fa-eye"></i>
                      </button>
                    </div>
                  </td>
                </tr>

              </tbody>
            </table>
          </div>

          <!-- Pagination Footer -->
          <div class="table-pagination">
            <span class="pagination-info">Showing 1 to 6 of 11 entries</span>
            <div class="pagination-btns">
              <button class="page-btn active">1</button>
              <button class="page-btn">2</button>
              <button class="page-btn"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
          </div>
        </section>

        <!-- Modal Forms Card Section (Matching Mockup Dashboard) -->
        <section class="table-card">
          <div class="table-card-header">
            <div class="header-title-group">
              <h3>Modal Forms</h3>
            </div>
            <div class="table-controls">
              <button class="btn btn-primary btn-sm" onclick="openModal('approvePassModal')">
                <i class="fa-solid fa-plus"></i> Filter Forms
              </button>
            </div>
          </div>

          <div class="table-responsive">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Last Date</th>
                  <th>State</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>
                    <div class="visitor-cell">
                      <div class="visitor-avatar">AC</div>
                      <div class="visitor-details"><span class="visitor-name">Admin Container</span></div>
                    </div>
                  </td>
                  <td>Apr 15, 2026</td>
                  <td>Apr 15, 2026</td>
                  <td><span class="badge status-approved"><span class="badge-dot"></span> Saved</span></td>
                  <td>
                    <div class="action-btns">
                      <button class="icon-action-btn view-btn"><i class="fa-regular fa-eye"></i></button>
                    </div>
                  </td>
                </tr>

                <tr>
                  <td>
                    <div class="visitor-cell">
                      <div class="visitor-avatar">AF</div>
                      <div class="visitor-details"><span class="visitor-name">Admin Forms</span></div>
                    </div>
                  </td>
                  <td>Apr 15, 2026</td>
                  <td>Nov 15, 2026</td>
                  <td><span class="badge status-pending"><span class="badge-dot"></span> Unregistered</span></td>
                  <td>
                    <div class="action-btns">
                      <button class="icon-action-btn view-btn"><i class="fa-regular fa-eye"></i></button>
                    </div>
                  </td>
                </tr>

                <tr>
                  <td>
                    <div class="visitor-cell">
                      <div class="visitor-avatar">CG</div>
                      <div class="visitor-details"><span class="visitor-name">Container Guard</span></div>
                    </div>
                  </td>
                  <td>Apr 15, 2026</td>
                  <td>Jan 15, 2027</td>
                  <td><span class="badge status-pending"><span class="badge-dot"></span> Badges</span></td>
                  <td>
                    <div class="action-btns">
                      <button class="icon-action-btn view-btn"><i class="fa-regular fa-eye"></i></button>
                    </div>
                  </td>
                </tr>

                <tr>
                  <td>
                    <div class="visitor-cell">
                      <div class="visitor-avatar">GT</div>
                      <div class="visitor-details"><span class="visitor-name">Garge Trucks</span></div>
                    </div>
                  </td>
                  <td>Apr 15, 2026</td>
                  <td>Nov 15, 2026</td>
                  <td><span class="badge status-approved"><span class="badge-dot"></span> Approved</span></td>
                  <td>
                    <div class="action-btns">
                      <button class="icon-action-btn view-btn"><i class="fa-regular fa-eye"></i></button>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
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
            <span class="value" id="approveVisitorName">Gend Pass</span>
          </div>
          <div class="detail-item">
            <span class="label">Pass Code</span>
            <span class="value" id="approvePassCode">PASS-101</span>
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label>Valid From Date</label>
            <input type="date" class="form-control" id="approveValidFrom">
          </div>
          <div class="form-group">
            <label>Valid To Date (Expiry)</label>
            <input type="date" class="form-control" id="approveValidTo">
          </div>
        </div>

        <div class="form-group">
          <label>Admin Note / Authorization</label>
          <textarea class="form-control" placeholder="Security notes for gate guard..."></textarea>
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
        <h3 class="modal-title" style="color: var(--color-danger);"><i class="fa-solid fa-circle-xmark"></i> Reject Pass Application</h3>
        <button class="close-modal-btn">&times;</button>
      </div>
      <div class="modal-body">
        <div class="pass-detail-summary">
          <div class="detail-item">
            <span class="label">Visitor</span>
            <span class="value" id="rejectVisitorName">Gend Pass</span>
          </div>
          <div class="detail-item">
            <span class="label">Pass Code</span>
            <span class="value" id="rejectPassCode">PASS-101</span>
          </div>
        </div>

        <div class="form-group">
          <label>Rejection Reason</label>
          <textarea class="form-control" id="rejectReasonInput" placeholder="Specify rejection reason for visitor re-application..."></textarea>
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

  <div class="modal-backdrop" id="viewPassDetailModal">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 class="modal-title"><i class="fa-solid fa-id-card"></i> Pass Specification</h3>
        <button class="close-modal-btn">&times;</button>
      </div>
      <div class="modal-body">
        <div class="pass-detail-summary">
          <div class="detail-item">
            <span class="label">Pass Code</span>
            <span class="value">PASS-101</span>
          </div>
          <div class="detail-item">
            <span class="label">Visitor Name</span>
            <span class="value">Gend Pass</span>
          </div>
          <div class="detail-item">
            <span class="label">Status</span>
            <span class="value" style="color: var(--color-success);">Approved / Active</span>
          </div>
          <div class="detail-item">
            <span class="label">Gate Entry</span>
            <span class="value">Apr 10, 2026</span>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary btn-modal-close">Close</button>
      </div>
    </div>
  </div>

  <script src="../js/main.js"></script>
</body>
</html>
