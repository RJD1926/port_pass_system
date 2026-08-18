<?php
require_once '../visitor/includes/db_connect.php';
// session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'guard') {
    header("Location: ../home/login.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Check Pass Status - PPMS</title>
  <link rel="stylesheet" href="dashboard1.css">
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
        <li><i class="fas fa-user-shield"></i> Profile</li>
        <li><i class="fas fa-chart-bar"></i> Reports</li>
        <li><i class="fas fa-question-circle"></i> Help</li>
      </ul>
      <button class="signout"><i class="fas fa-sign-out-alt"></i> Sign Out</button>
    </aside> -->

    <main class="content">
      <header class="page-header">
        <div>
          <h1>Check Pass Status</h1>
          <p>Track recent pass requests and their current status</p>
        </div>
        <div class="filters">
          <input type="text" placeholder="Search..." class="search-bar">
          <select class="status-filter">
            <option>Filter Cleared Passes</option>
            <option>Approved</option>
            <option>Pending</option>
            <option>Denied</option>
          </select>
        </div>
      </header>

      <section class="table-section">
        <h2>Recent Pass </h2>
        <table>
          <thead>
            <tr>
              <th>Name</th>
              <th>Duration</th>
              <th>Date</th>
              <th>Status</th>
              
            </tr>
          </thead>
          <tbody>
            
          </tbody>
        </table>

        <div class="pagination">
          <div class="pagination-info">Showing <span id="showing-count">0</span> items</div>
          <div class="pagination-controls">
            <button class="page prev">‹</button>
            <span class="pages"></span>
            <button class="page next">›</button>
          </div>
        </div>
      </section>
    </main>
  </div>

  <script src="dashboard.js"></script>
</body>
</html>
