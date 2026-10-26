<?php
require_once '../visitor/includes/db_connect.php';
// session_start();

// Filters
$from = $_GET['from'] ?? null;
$to = $_GET['to'] ?? null;
$status = $_GET['status'] ?? null;

$query = "SELECT p.id, u.name, p.purpose, p.start_date, p.status, p.check_in, p.check_out, p.visit_count
          FROM passes p
          JOIN users u ON p.visitor_id = u.id
          WHERE 1=1";
$params = [];

if ($from) { $query .= " AND p.start_date >= :from"; $params[':from'] = $from; }
if ($to) { $query .= " AND p.start_date <= :to"; $params[':to'] = $to; }
if ($status && $status !== '') { $query .= " AND p.status = :status"; $params[':status'] = $status; }

$query .= " ORDER BY p.start_date DESC";
$stmt = $conn->prepare($query);
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Summary counts
$total = count($rows);
$approved = count(array_filter($rows, fn($r) => strtolower($r['status']) === 'approved'));
$pending = count(array_filter($rows, fn($r) => strtolower($r['status']) === 'pending'));
$denied = count(array_filter($rows, fn($r) => strtolower($r['status']) === 'denied'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Reports - PPMS</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- <link rel="stylesheet" href="../admin/css/style.css"> -->
  <link rel="stylesheet" href="reports.css" />
</head>
<body>
  <div class="container">
    <?php include("sidebar.php"); ?>

    <main class="content">
      <header class="page-header">
        <h1>Reports</h1>
        <p>Generate and review pass activity reports</p>

        <form method="get" class="report-controls">
          <input name="from" type="date" value="<?= htmlspecialchars($from) ?>" />
          <input name="to" type="date" value="<?= htmlspecialchars($to) ?>" />
          <select name="status">
              <option value="" <?= $status==='all'?'selected':'' ?>>All</option>
              <option value="Approved" <?= $status==='Approved'?'selected':'' ?>>Approved</option>
              <option value="Pending" <?= $status==='Pending'?'selected':'' ?>>Pending</option>
              <option value="Rejected" <?= $status==='Rejected'?'selected':'' ?>>Rejected</option>
              <!-- <option value="Used" <?= $status==='Used'?'selected':'' ?>>Used</option> -->
              <option value="Expired" <?= $status==='Expired'?'selected':'' ?>>Expired</option>
          </select>
          <button type="submit" class="btn btn-primary">Apply</button>
        </form>
      </header>

      <section class="report-table-section">
  <table>
    <thead>
      <tr>
        <th>Name</th>
        <th>Purpose</th>
        <th>Date</th>
        <th>Status</th>
        <th>IN Time</th>
        <th>OUT Time</th>
        <th>Visit Count</th>
        <th>Action</th> <!-- new column -->
      </tr>
    </thead>
    <tbody>
      <?php if(!$rows): ?>
        <tr><td colspan="8">No records found.</td></tr>
      <?php else: foreach($rows as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r['name']) ?></td>
          <td><?= htmlspecialchars($r['purpose']) ?></td>
          <td><?= htmlspecialchars($r['start_date']) ?></td>
          <td><?= htmlspecialchars($r['status']) ?></td>
          <td><?= $r['check_in'] ?: '-' ?></td>
          <td><?= $r['check_out'] ?: '-' ?></td>
          <td><?= htmlspecialchars($r['visit_count']) ?></td>
          <td>
            <a href="visitor_detail.php?id=<?= $r['id'] ?>" class="btn btn-secondary btn-sm">
              <i class="fa-solid fa-eye"></i> View
            </a>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
</section>


    </main>
  </div>
</body>
</html>