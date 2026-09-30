<?php
require_once '../visitor/includes/db_connect.php';
// session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'guard') {
    header("Location: ../home/login.php");
    exit;
}

// 🔹 Auto-update expired passes
$conn->exec("
    UPDATE passes 
    SET status = 'Expired' 
    WHERE status = 'Approved' 
      AND end_date < CURDATE()
");

$recordsPerPage = 10;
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

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
if ($page > $totalPages) $page = $totalPages;
$offset = ($page - 1) * $recordsPerPage;

// Fetch passes
$stmt = $conn->prepare("
    SELECT p.id, p.pass_number, p.purpose, p.destination, p.start_date, p.end_date,
           p.vehicle_number, p.status, p.applied_at, p.remarks, p.visit_count,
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
$passes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Sliding window pagination
$start = max(1, $page - 1);
$end   = min($totalPages, $start + 2);
if ($end - $start < 2) {
    $start = max(1, $end - 2);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Check Pass Status - PPMS</title>
  <link rel="stylesheet" href="dashboard1.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>
  <div class="container">
     <?php include("sidebar.php"); ?>

    <main class="content">
      <header class="page-header">
        <div>
          <h1>Check Pass Status</h1>
          <p>Track recent pass requests and their current status</p>
        </div>

        <!-- Filters + Search in one line -->
<div class="filters-bar d-flex justify-content-between align-items-center mb-3 no-print">
  <!-- Filters -->
  <ul class="nav nav-pills gap-2 mb-0 flex-wrap" id="passFilterTabs">
    <li class="nav-item"><a class="nav-link <?= ($filter==='all'?'active':'') ?>" href="?filter=all&search=<?= urlencode($search) ?>">All</a></li>
    <li class="nav-item"><a class="nav-link <?= ($filter==='Approved'?'active':'') ?>" href="?filter=Approved&search=<?= urlencode($search) ?>">Approved</a></li>
    <li class="nav-item"><a class="nav-link <?= ($filter==='Pending'?'active':'') ?>" href="?filter=Pending&search=<?= urlencode($search) ?>">Pending</a></li>
    <li class="nav-item"><a class="nav-link <?= ($filter==='Rejected'?'active':'') ?>" href="?filter=Rejected&search=<?= urlencode($search) ?>">Rejected</a></li>
    <li class="nav-item"><a class="nav-link <?= ($filter==='Expired'?'active':'') ?>" href="?filter=Expired&search=<?= urlencode($search) ?>">Expired</a></li>
  </ul>

  <!-- Search -->
  <form method="get" class="search-form ms-auto">
    <input type="hidden" name="filter" value="<?= htmlspecialchars($filter) ?>">
    <div class="input-group">
      <span class="input-group-text bg-white"><i class="bi bi-search text-secondary"></i></span>
      <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" class="form-control" placeholder="Search pass, destination...">
    </div>
  </form>
</div>

                       
                        



      </header>

      <section class="table-section">
        <h2>Recent Passes</h2>
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Pass No</th>
              <th>Visitor Name</th>
              <th>Destination</th>
              <th>Duration</th>
              <th>Vehicle No</th>
              <th>Status</th>
              <th>Visit Count</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if(count($passes) > 0): ?>
              <?php foreach($passes as $row): ?>
                <tr>
                  <td><?= $row['id']; ?></td>
                  <td class="ps-4 font-monospace fw-semibold"><?= htmlspecialchars($row['pass_number']); ?></td>
                  <td><?= htmlspecialchars($row['name']); ?></td>
                  <td><?= htmlspecialchars($row['destination']); ?></td>
                  <td><?= htmlspecialchars($row['start_date']." to ".$row['end_date']); ?></td>
                  <td><?= htmlspecialchars($row['vehicle_number']); ?></td>
                  <td class="pe-4">
                    <?php if ($row['status'] === 'Approved'): ?>
                        <span class="badge badge-approved"><i class="bi bi-check-circle-fill me-1"></i>Approved</span>
                    <?php elseif ($row['status'] === 'Rejected'): ?>
                        <span class="badge badge-rejected"><i class="bi bi-x-circle-fill me-1"></i>Rejected</span>
                    <?php elseif ($row['status'] === 'Expired'): ?>
                        <span class="badge badge-expired"><i class="bi bi-calendar-x-fill me-1"></i>Expired</span>
                    <?php else: ?>
                        <span class="badge badge-pending"><i class="bi bi-clock-history me-1"></i>Pending</span>
                    <?php endif; ?>
                  </td>
                  <td><?= $row['visit_count']; ?></td>
                  <td><a href="visitor_detail.php?id=<?= $row['id']; ?>" class="btn">Edit</a></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="9">No passes found</td></tr>
            <?php endif; ?>
          </tbody>
        </table>

        <!-- Pagination -->
        <div class="pagination">
          <span class="pagination-info">Page <?= $page ?> of <?= $totalPages ?></span>
          <div class="pagination-controls">
            <!-- Prev -->
            <button class="page-arrow prev"
                    onclick="window.location.href='?page=<?= $page-1 ?>&search=<?= urlencode($search) ?>&filter=<?= urlencode($filter) ?>'"
                    <?= $page<=1?'disabled':'' ?>>&#8592;</button>

            <!-- Page buttons -->
            <?php for($i=$start; $i<=$end; $i++): ?>
              <button class="page-btn <?= $i==$page?'active':'' ?>"
                      onclick="window.location.href='?page=<?= $i ?>&search=<?= urlencode($search) ?>&filter=<?= urlencode($filter) ?>'">
                <?= $i ?>
              </button>
            <?php endfor; ?>

           
    <!-- Next -->
    <button class="page-arrow next"
            onclick="window.location.href='?page=<?= $page+1 ?>&search=<?= urlencode($search) ?>&filter=<?= urlencode($filter) ?>'"
            <?= $page>=$totalPages?'disabled':'' ?>>&#8594;</button>
  </div>
</div>

      </section>
    </main>
  </div>
</body>
</html>
