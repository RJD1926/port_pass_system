<?php
require_once '../visitor/includes/db_connect.php';
// session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'guard') {
    header("Location: ../home/login.php");
    exit;
}

$recordsPerPage = 5;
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
              <option value="Used" <?= $filter==='Used'?'selected':'' ?>>Used</option>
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
              <th>Purpose</th>
              <th>Destination</th>
              <th>Duration</th>
              <th>Vehicle No</th>
              <th>Status</th>
              <!-- <th>Remarks</th> -->
              <th>Visit Count</th>
              <th>Applied At</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if(count($passes) > 0): ?>
              <?php foreach($passes as $row): ?>
                <tr>
                  <td><?= $row['id']; ?></td>
                  <td><?= htmlspecialchars($row['pass_number']); ?></td>
                  <td><?= htmlspecialchars($row['name']); ?></td>
                  <!-- <td><?= htmlspecialchars($row['email']); ?></td> -->
                  <td><?= htmlspecialchars($row['purpose']); ?></td>
                  <td><?= htmlspecialchars($row['destination']); ?></td>
                  <td><?= htmlspecialchars($row['start_date']." to ".$row['end_date']); ?></td>
                  <td><?= htmlspecialchars($row['vehicle_number']); ?></td>
                  <td><?= htmlspecialchars($row['status']); ?></td>
                  <!-- <td><?= $row['remarks'] ? htmlspecialchars($row['remarks']) : '-'; ?></td> -->
                  <td><?= $row['visit_count']; ?></td>
                  <td><?= htmlspecialchars($row['applied_at']); ?></td>
                  <td>
                    <a href="visitor_detail.php?id=<?= $row['id']; ?>" class="btn">Edit</a>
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
          <?php if($totalPages > 1): ?>
            <?php for($i=1; $i<=$totalPages; $i++): ?>
              <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&filter=<?= urlencode($filter) ?>"
                 class="<?= $i==$page?'active':'' ?>"><?= $i ?></a>
            <?php endfor; ?>
          <?php endif; ?>
        </div>
      </section>
    </main>
  </div>
</body>
</html>
