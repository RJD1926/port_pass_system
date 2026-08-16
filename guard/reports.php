<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Reports - PPMS</title>
  <link rel="stylesheet" href="reports.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <div class="container">
     <?php include("sidebar.php"); ?>
    <!-- <aside class="sidebar">
      <div><img src="../images/logo.png" alt="PortPass Logo" class="logo"></div>
      <ul>
        <li><i class="fas fa-home"></i> Dashboard</li>
        <li><i class="fas fa-id-card"></i> Pass Requests</li>
        <li><i class="fas fa-user-shield"></i> Guards</li>
        <li><i class="fas fa-chart-bar"></i> Reports</li>
        <li><i class="fas fa-question-circle"></i> Help</li>
      </ul>
      <button class="signout"><i class="fas fa-sign-out-alt"></i> Sign Out</button>
    </aside> -->

    <main class="content">
      <header class="page-header">
        <div>
          <h1>Reports</h1>
          <p>Generate and review pass activity reports</p>
        </div>

        <div class="report-controls">
          <input id="from-date" type="date" />
          <input id="to-date" type="date" />
          <select id="status-filter">
            <option value="">All Statuses</option>
            <option>Approved</option>
            <option>Pending</option>
            <option>Denied</option>
          </select>
          <button id="apply-filters" class="btn btn-primary">Apply</button>
          <button id="export-csv" class="btn btn-secondary"><i class="fas fa-file-csv"></i> Export CSV</button>
        </div>
      </header>

      <section class="summary-cards">
        <div class="card">
          <h3>Total Passes</h3>
          <p id="total-passes">0</p>
        </div>
        <div class="card">
          <h3>Approved</h3>
          <p id="total-approved">0</p>
        </div>
        <div class="card">
          <h3>Pending</h3>
          <p id="total-pending">0</p>
        </div>
        <div class="card">
          <h3>Denied</h3>
          <p id="total-denied">0</p>
        </div>
      </section>

      <section class="report-table-section">
        <table id="report-table">
          <thead>
            <tr>
              <th>Name</th>
              <th>Purpose</th>
              <th>Date</th>
              <th>Status</th>
              <th>IN Time</th>
              <th>OUT Time</th>
            </tr>
          </thead>
          <tbody>
            <!-- rows populated by reports.js -->
          </tbody>
        </table>

        <div class="pagination">
          <button id="prev-page" class="page">‹</button>
          <div id="page-buttons" class="pages"></div>
          <button id="next-page" class="page">›</button>
        </div>
      </section>
    </main>
  </div>

  <script src="reports.js"></script>
</body>
</html>
