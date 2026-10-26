<?php
require_once '../visitor/includes/db_connect.php';
// session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'guard') {
    header("Location: ../home/login.php");
    exit;
}

$conn->exec("
    UPDATE passes
    SET status='Expired'
    WHERE status='Approved'
    AND end_date <= CURDATE()
");
$recordsPerPage = 10; // Number of records to display per page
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

// Fetch passes with visit_count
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

// Sliding window of max 3 pages
$start = max(1, $page - 1);
$end   = min($totalPages, $start + 2);

// Adjust if near the end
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
        <div class="filters">
          <form method="get" style="display:flex; gap:10px;">
            <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search..." class="search-bar">
            <select name="filter" class="status-filter">
              <option value="all" <?= $filter==='all'?'selected':'' ?>>All</option>
              <option value="Approved" <?= $filter==='Approved'?'selected':'' ?>>Approved</option>
              <option value="Pending" <?= $filter==='Pending'?'selected':'' ?>>Pending</option>
              <option value="Rejected" <?= $filter==='Rejected'?'selected':'' ?>>Rejected</option>
              <!-- <option value="Used" <?= $filter==='Used'?'selected':'' ?>>Used</option> -->
              <option value="Expired" <?= $filter==='Expired'?'selected':'' ?>>Expired</option>
            </select>
            <button type="submit">Apply</button>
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
              <!-- <th>Email</th> -->
              <!-- <th>Purpose</th> -->
              <th>Destination</th>
              <th>Duration</th>
              <th>Vehicle No</th>
              <th>Status</th>
              <!-- <th>Remarks</th> -->
              <th>Visit Count</th>
              <!-- <th>Applied At</th> -->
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
                  <!-- <td><?= htmlspecialchars($row['email']); ?></td> -->
                  <!-- <td><?= htmlspecialchars($row['purpose']); ?></td> -->
                  <td><?= htmlspecialchars($row['destination']); ?></td>
                  <td><?= htmlspecialchars($row['start_date']." to ".$row['end_date']); ?></td>
                  <td><?= htmlspecialchars($row['vehicle_number']); ?></td>
                   <td class="pe-4">
                      <?php if ($row['status'] === 'Approved'): ?>

                          <span class="badge badge-approved">
                              <i class="bi bi-check-circle-fill me-1"></i>Approved
                          </span>

                      <?php elseif ($row['status'] === 'Rejected'): ?>

                          <span class="badge badge-rejected">
                              <i class="bi bi-x-circle-fill me-1"></i>Rejected
                          </span>

                      <?php elseif ($row['status'] === 'Expired'): ?>

                          <span class="badge badge-expired">
                              <i class="bi bi-exclamation-circle-fill me-1"></i>Expired
                          </span>

                      <?php elseif ($row['status'] === 'Pending'): ?>

                          <span class="badge badge-pending">
                              <i class="bi bi-clock-history me-1"></i>Pending
                          </span>

                      <?php endif; ?>
                  </td>
                  <!-- <td><?= $row['remarks'] ? htmlspecialchars($row['remarks']) : '-'; ?></td> -->
                  <td><?= $row['visit_count']; ?></td>
                  <!-- <td><?= htmlspecialchars($row['applied_at']); ?></td> -->
                  <td>
                    <?php if (
                        $row['status'] !== 'Pending' &&
                        $row['status'] !== 'Rejected' &&
                        $row['status'] !== 'Expired'
                    ): ?>
                        <a href="visitor_detail.php?id=<?= $row['id']; ?>" class="btn">
                            Edit
                        </a>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="13">No passes found</td></tr>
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
