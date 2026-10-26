<?php
require_once '../visitor/includes/db_connect.php';
// session_start();

// Access control
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'guard') {
    header("Location: ../home/login.php");
    exit;
}

// Get pass id
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id > 0) {
    $action = $_POST['action'] ?? '';

    if ($action === 'checkin') {
        // Insert new visit record
        $stmt = $conn->prepare("INSERT INTO pass_visits (pass_id, check_in) VALUES (:id, NOW())");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        // Increment visit_count in passes table
        $stmt2 = $conn->prepare("UPDATE passes SET visit_count = visit_count + 1 WHERE id = :id");
        $stmt2->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt2->execute();
    }
    elseif ($action === 'checkout') {
        // Update latest visit record with checkout time
        $stmt = $conn->prepare("
            UPDATE pass_visits 
            SET check_out = NOW() 
            WHERE pass_id = :id AND check_out IS NULL 
            ORDER BY check_in DESC 
            LIMIT 1
        ");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }
    elseif ($action === 'update' && isset($_POST['visit_id'])) {
        // Edit existing visit
        $visitId = intval($_POST['visit_id']);
        $check_in = $_POST['check_in'] ?: null;
        $check_out = $_POST['check_out'] ?: null;

        $stmt = $conn->prepare("UPDATE pass_visits SET check_in = :check_in, check_out = :check_out WHERE id = :id");
        $stmt->bindValue(':check_in', $check_in);
        $stmt->bindValue(':check_out', $check_out);
        $stmt->bindValue(':id', $visitId, PDO::PARAM_INT);
        $stmt->execute();
    }
    elseif ($action === 'delete' && isset($_POST['visit_id'])) {
    $visitId = intval($_POST['visit_id']);

    // Find pass_id before delete
    $stmt = $conn->prepare("SELECT pass_id FROM pass_visits WHERE id = :id");
    $stmt->bindValue(':id', $visitId, PDO::PARAM_INT);
    $stmt->execute();
    $visit = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($visit) {
        // Delete record
        $stmt = $conn->prepare("DELETE FROM pass_visits WHERE id = :id");
        $stmt->bindValue(':id', $visitId, PDO::PARAM_INT);
        $stmt->execute();

        // Decrement visit_count
        $stmt2 = $conn->prepare("UPDATE passes SET visit_count = visit_count - 1 WHERE id = :id AND visit_count > 0");
        $stmt2->bindValue(':id', $visit['pass_id'], PDO::PARAM_INT);
        $stmt2->execute();
    }
}


    // Redirect back to avoid resubmission
    header("Location: visitor_detail.php?id=".$id);
    exit;
}

// Fetch pass + visitor details
$stmt = $conn->prepare("
    SELECT p.id, p.pass_number, p.purpose, p.destination, p.start_date, p.end_date,
           p.vehicle_number, p.status, p.applied_at, p.remarks, p.visit_count,
           u.name, u.email, u.phone, u.address, u.id_proof_type, u.id_proof_number
    FROM passes p
    JOIN users u ON p.visitor_id = u.id
    WHERE p.id = :id
");
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$pass = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch visit history
$stmt2 = $conn->prepare("SELECT * FROM pass_visits WHERE pass_id = :id ORDER BY check_in DESC");
$stmt2->bindValue(':id', $id, PDO::PARAM_INT);
$stmt2->execute();
$visits = $stmt2->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Visitor Pass Detail - PPMS</title>
  <link rel="stylesheet" href="visitor_detail.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <div class="container">
     <?php include("sidebar.php"); ?>

    <main class="content">
      <div class="detail-container">
        <?php if($pass): ?>
        <div class="detail-header">

            <button type="button"
                    class="back-btn"
                    onclick="history.back();">
                <i class="fa-solid fa-arrow-left"></i> Back
            </button>

            <h2>Visitor Pass Detail</h2>

            <span>
              Status:
              <strong class="status <?= strtolower($pass['status']); ?>">
                <?= htmlspecialchars($pass['status']); ?>
              </strong>
            </span>

          </div>

        <!-- Visitor Info -->
        <div class="detail-grid">
          <div class="detail-section"><strong>Name:</strong> <?= htmlspecialchars($pass['name']); ?></div>
          <div class="detail-section"><strong>Email:</strong> <?= htmlspecialchars($pass['email']); ?></div>
          <div class="detail-section"><strong>Phone:</strong> <?= htmlspecialchars($pass['phone']); ?></div>
          <div class="detail-section"><strong>Address:</strong> <?= htmlspecialchars($pass['address']); ?></div>
          <div class="detail-section"><strong>ID Proof:</strong> <?= htmlspecialchars($pass['id_proof_type']." - ".$pass['id_proof_number']); ?></div>
          <div class="detail-section"><strong>Pass Number:</strong> <?= htmlspecialchars($pass['pass_number']); ?></div>
          <div class="detail-section"><strong>Purpose:</strong> <?= htmlspecialchars($pass['purpose']); ?></div>
          <div class="detail-section"><strong>Destination:</strong> <?= htmlspecialchars($pass['destination']); ?></div>
          <div class="detail-section"><strong>Duration:</strong> <?= htmlspecialchars($pass['start_date']." to ".$pass['end_date']); ?></div>
          <div class="detail-section"><strong>Vehicle No:</strong> <?= htmlspecialchars($pass['vehicle_number']); ?></div>
          <div class="detail-section"><strong>Remarks:</strong> <?= $pass['remarks'] ? htmlspecialchars($pass['remarks']) : '-'; ?></div>
          <div class="detail-section"><strong>Applied At:</strong> <?= htmlspecialchars($pass['applied_at']); ?></div>
          <div class="detail-section"><strong>Total Visits:</strong> <?= $pass['visit_count']; ?></div>
        </div>

        <!-- Action Buttons -->
        <div class="btn-group">
          <?php
          $lastVisitOpen = false;
          if (!empty($visits) && !$visits[0]['check_out']) {
              $lastVisitOpen = true;
          }
          ?>
          <?php if(!$lastVisitOpen): ?>
            <form method="post" style="display:inline;">
              <input type="hidden" name="action" value="checkin">
              <button type="submit" class="btn btn-in"><i class="fas fa-sign-in-alt"></i> Mark IN Time</button>
            </form>
          <?php else: ?>
            <form method="post" style="display:inline;">
              <input type="hidden" name="action" value="checkout">
              <button type="submit" class="btn btn-out"><i class="fas fa-sign-out-alt"></i> Mark OUT Time</button>
            </form>
          <?php endif; ?>
        </div>

        <!-- Visit History -->
        <h3>Visit History</h3>
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Date</th>
              <th>Check-In</th>
              <th>Check-Out</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if(empty($visits)): ?>
              <tr><td colspan="5">No visit records found.</td></tr>
            <?php else: foreach($visits as $i => $v): ?>
              <tr>
                <td><?= $i+1; ?></td>
                <td><?= $v['check_in'] ? date('Y-m-d', strtotime($v['check_in'])) : '-' ?></td>
                <td><?= $v['check_in'] ?: '-' ?></td>
                <td><?= $v['check_out'] ?: '-' ?></td>
                <td>
                  <!-- Edit -->
                  <form method="post" style="display:inline;">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="visit_id" value="<?= $v['id']; ?>">
                    <input type="datetime-local" name="check_in" value="<?= $v['check_in'] ? date('Y-m-d\TH:i', strtotime($v['check_in'])) : '' ?>">
                    <input type="datetime-local" name="check_out" value="<?= $v['check_out'] ? date('Y-m-d\TH:i', strtotime($v['check_out'])) : '' ?>">
                    <button type="submit" class="btn-sm save"><i class="fa-solid fa-pen"></i> Save</button>
                  </form>
                  <!-- Delete -->
                  <form method="post" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this time?');">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="visit_id" value="<?= $v['id']; ?>">
                    <button type="submit" class="btn-sm delete"><i class="fa-solid fa-trash"></i> Delete</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>

        <?php else: ?>
          <p>No pass found.</p>
        <?php endif; ?>
      </div>
    </main>
  </div>
</body>
</html>
