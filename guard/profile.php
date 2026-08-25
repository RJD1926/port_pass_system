<?php
require_once '../visitor/includes/db_connect.php';
// session_start();

// Check if logged in user is guard
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'guard') {
    header("Location: ../home/login.php");
    exit;
}

// If form submitted → update query run karo
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_SESSION['user_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $id_proof_type = $_POST['id_proof_type'];
    $id_proof_number = $_POST['id_proof_number'];

    $stmt = $conn->prepare("UPDATE users 
        SET name = :name, email = :email, phone = :phone, address = :address,
            id_proof_type = :id_proof_type, id_proof_number = :id_proof_number
        WHERE id = :id AND role = 'guard'");
    $stmt->bindValue(':name', $name);
    $stmt->bindValue(':email', $email);
    $stmt->bindValue(':phone', $phone);
    $stmt->bindValue(':address', $address);
    $stmt->bindValue(':id_proof_type', $id_proof_type);
    $stmt->bindValue(':id_proof_number', $id_proof_number);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    $success = "Profile updated successfully!";
}

// Fetch guard details (fresh after update)
$stmt = $conn->prepare("SELECT id, name, email, phone, gender, dob, address, id_proof_type, id_proof_number, created_at 
                        FROM users 
                        WHERE id = :id AND role = 'guard'");
$stmt->bindValue(':id', $_SESSION['user_id'], PDO::PARAM_INT);
$stmt->execute();
$guard = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Guard Profile - PortPass</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../admin/css/style.css">
</head>
<body style="background: #e6f3fc;">
<div class="app-container">

  <!-- Sidebar -->
  <?php include("sidebar.php"); ?>

  <div>
    <header class="top-header">
      <div class="header-left">
        <button class="mobile-menu-btn"><i class="fa-solid fa-bars"></i></button>
        <h2>Guard Profile</h2>
      </div>
      <div class="header-right">
        <div class="date-widget"><i class="fa-regular fa-calendar-check"></i> <?= date("D, M d, Y"); ?></div>
      </div>
    </header>

    <main class="page-content">
      <?php if(isset($success)): ?>
        <div style="background:#ECFDF5; color:#10B981; padding:10px; border-radius:6px; margin-bottom:1rem;">
          ✅ <?= $success ?>
        </div>
      <?php endif; ?>

      <div style="display: grid; grid-template-columns: 340px 1fr; gap: 1.5rem;">

        <!-- Profile Badge Card -->
        <section class="table-card" style="text-align:center;">
          <div style="width:90px; height:90px; border-radius:50%; background:linear-gradient(135deg,#2EC486,#1F2837); color:#fff; font-size:2.2rem; font-weight:700; display:flex; align-items:center; justify-content:center; margin:1rem auto; border:3px solid rgba(255,255,255,0.15); box-shadow:0 8px 24px rgba(2,132,199,0.3);">
            <?= strtoupper(substr($guard['name'],0,2)); ?>
          </div>
          <h2 style="color:#fff; font-weight:700;"><?= htmlspecialchars($guard['name']); ?></h2>
          <p style="color:#ccc; font-size:0.9rem;"><?= htmlspecialchars($guard['email']); ?></p>

          <div style="margin-top:1.5rem; padding-top:1.5rem; border-top:1px solid rgba(255,255,255,0.06); text-align:left;">
            <div class="detail-item" style="margin-bottom:0.85rem;">
              <span class="label">Role</span>
              <span style="display:block; font-weight:600; color:#2EC486; margin-top:0.2rem;"><i class="fa-solid fa-user-shield"></i> Security Guard</span>
            </div>
            <div class="detail-item">
              <span class="label">Joined At</span>
              <span style="display:block; font-weight:600;"><?= htmlspecialchars($guard['created_at']); ?></span>
            </div>
          </div>
        </section>

        <!-- Edit Profile Form -->
        <section class="table-card">
          <div class="table-card-header">
            <h3><i class="fa-solid fa-user-gear" style="color:#2EC486; margin-right:0.5rem;"></i> Account Settings</h3>
            <p>Update your guard profile details</p>
          </div>

          <form method="post">
            <div class="form-row">
              <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($guard['name']); ?>">
              </div>
              <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($guard['email']); ?>">
              </div>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($guard['phone']); ?>">
              </div>
              <div class="form-group">
                <label>Address</label>
                <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($guard['address']); ?>">
              </div>
            </div>

            <div class="form-row">
              <div class="form-group">
                <label>ID Proof Type</label>
                <select name="id_proof_type" class="form-control">
                  <option value="Aadhaar Card" <?= $guard['id_proof_type']=='Aadhaar Card'?'selected':''; ?>>Aadhaar Card</option>
                  <option value="PAN Card" <?= $guard['id_proof_type']=='PAN Card'?'selected':''; ?>>PAN Card</option>
                  <option value="Driving License" <?= $guard['id_proof_type']=='Driving License'?'selected':''; ?>>Driving License</option>
                  <option value="Passport" <?= $guard['id_proof_type']=='Passport'?'selected':''; ?>>Passport</option>
                  <option value="Voter ID" <?= $guard['id_proof_type']=='Voter ID'?'selected':''; ?>>Voter ID</option>
                </select>
              </div>
              <div class="form-group">
                <label>ID Proof Number</label>
                <input type="text" name="id_proof_number" class="form-control" value="<?= htmlspecialchars($guard['id_proof_number']); ?>">
              </div>
            </div>

            <div style="margin-top:1.5rem; text-align:right;">
              <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Save Profile</button>
            </div>
          </form>
        </section>

      </div>
    </main>
  </div>
</div>
</body>
</html>
