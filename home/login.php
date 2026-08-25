<?php
session_start();
require_once '../visitor/includes/db_connect.php';

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    try {
        // Admin fixed credentials
        if ($email === 'admin@gmail.com' && $password === 'admin123') {
            $_SESSION['user_id'] = 0; // admin has no DB id
            $_SESSION['user_name'] = 'Administrator';
            $_SESSION['user_role'] = 'admin';
            header("Location: ../admin/admin/dashboard.html");
            exit;
        }

        // Check visitor/guard from DB
        $stmt = $conn->prepare("SELECT id, name, role, role, password FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Save session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_email'] = $user['email'];


            // Redirect based on role
            if ($user['role'] === 'visitor') {
                header("Location: ../visitor/visitor/dashboard.php");
                exit;
            } elseif ($user['role'] === 'guard') {
                header("Location: ../guard/dashboard1.php");
                exit;
            } else {
                $error_message = "Unauthorized role.";
            }
        } else {
            $error_message = "Invalid email or password.";
        }
    } catch (PDOException $e) {
        $error_message = "Error: " . $e->getMessage();
    } 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - PortPass Portal Access</title>

  <!-- <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"> -->
  <link rel="stylesheet" href="../admin/css/style.css">

  <style>
    .login-container {
      display: grid;
      grid-template-columns: 1fr 1fr;
      min-height: 100vh;
      width: 100vw;
    }

    /* Left Half: Vivid Ocean Gradient & Container Ship Graphic */
    .login-hero {
      background: linear-gradient(135deg, #0284C7 0%, #06B6D4 50%, #0F172A 100%);
      position: relative;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: 3rem;
    }

    .login-hero::before {
      content: '';
      position: absolute;
      width: 450px;
      height: 450px;
      background: radial-gradient(circle, rgba(255, 255, 255, 0.2) 0%, transparent 70%);
      top: -100px;
      left: -100px;
      border-radius: 50%;
    }

    .login-hero-graphics {
      position: relative;
      z-index: 2;
      margin: auto 0;
      text-align: center;
    }

    .login-hero-graphics img {
      width: 80%;
      max-width: 420px;
      filter: drop-shadow(0 20px 40px rgba(15, 23, 42, 0.4));
      animation: floatGraphic 4s ease-in-out infinite;
    }

    @keyframes floatGraphic {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }

    /* Right Half: Frosted Soft Glass Card over Ocean Backdrop */
    .login-form-wrapper {
      background: linear-gradient(135deg, #E0F2FE 0%, #BAE6FD 50%, #7DD3FC 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2.5rem;
      position: relative;
    }

    .glass-login-card {
      width: 100%;
      max-width: 420px;
      background: rgba(255, 255, 255, 0.75);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid rgba(255, 255, 255, 0.9);
      border-radius: 24px;
      padding: 2.5rem;
      box-shadow: 0 20px 50px rgba(2, 132, 199, 0.2);
    }

    .role-pills-selector {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 0.5rem;
      background: rgba(241, 245, 249, 0.9);
      padding: 0.35rem;
      border-radius: 12px;
      border: 1px solid #CBD5E1;
      margin-bottom: 1.75rem;
    }

    .role-pill-btn {
      padding: 0.6rem 0.5rem;
      border-radius: 8px;
      font-size: 0.825rem;
      font-weight: 700;
      color: #64748B;
      border: none;
      background: none;
      cursor: pointer;
      transition: all 0.25s;
      text-align: center;
    }

    .role-pill-btn.active {
      background: #0284C7;
      color: #FFFFFF;
      box-shadow: 0 2px 10px rgba(2, 132, 199, 0.3);
    }

    .glass-login-card h2 {
      font-size: 1.75rem;
      font-weight: 800;
      color: #0F172A;
      margin-bottom: 0.25rem;
      text-align: center;
    }

    .glass-login-card .form-group label {
      color: #334155;
    }

    .glass-login-card .form-control {
      background: rgba(255, 255, 255, 0.9);
      border: 1px solid #CBD5E1;
      color: #0F172A;
    }

    .glass-login-card .form-control:focus {
      border-color: #0284C7;
      box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.2);
    }

    @media (max-width: 900px) {
      .login-container { grid-template-columns: 1fr; }
      .login-hero { display: none; }
    }
    .password-wrapper {
    position: relative;
    width: 100%;
}

.password-wrapper .form-control {
    width: 100%;
    padding-right: 45px;
}

.toggle-icon {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    cursor: pointer;
    color: #64748B;
    font-size: 18px;
    z-index: 10;
}

.toggle-icon:hover {
    color: #0284C7;
}



  </style>
</head>
<body>

  <div class="login-container">

    <!-- Left Maritime Hero -->
    <div class="login-hero">
      <div style="display: flex; align-items: center; gap: 0.75rem; z-index: 2;">
        <img src="../admin/assets/logo.svg" alt="PortPass Logo" style="width: 42px; height: 42px;">
        <span style="font-size: 1.4rem; font-weight: 800; color: #fff; letter-spacing: 0.5px;">PortPass</span>
      </div>

      <div class="login-hero-graphics">
        <img src="../admin/assets/logo.svg" alt="PortPass Graphic Emblem">
        <h2 style="font-size: 1.85rem; color: #fff; font-weight: 800; margin-top: 2rem;">Port Pass Security System</h2>
        <p style="color: #E0F2FE; font-size: 0.95rem; margin-top: 0.5rem; max-width: 420px; margin-left: auto; margin-right: auto;">
          Automated gate pass verification, digital visitor check-ins, and security authorization portal.
        </p>
      </div>

      <div style="color: rgba(255,255,255,0.7); font-size: 0.8rem; z-index: 2;">
        &copy; 2026 PortPass Authority. All rights reserved.
      </div>
    </div>

    <!-- Right Frosted Glass Form -->
    <div class="login-form-wrapper">
      <div class="glass-login-card">

        <h2>Login</h2>
        <p style="color: #64748B; font-size: 0.875rem; text-align: center; margin-bottom: 1.5rem;">Enter credentials to access portal</p>


        <?php if (!empty($error_message)): ?>
          <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
          <div class="form-group">
            <label>Username / Email</label>
            <input type="text" class="form-control" name="email" required placeholder="Username">
          </div>
          <div class="form-group">
                <label>Password</label>
                <div class="password-wrapper">
                <input type="password" class="form-control" name="password" id="userPassword" required placeholder="••••••••">
                <span class="toggle-icon" id="togglePassword" title="Show Password"><i class="fas fa-eye"></i></span>
                </div>
          </div>
          <!-- <div class="form-group">
            <label>Password</label>
            <input type="password" class="form-control" name="password" required placeholder="••••••••">
            <span class="toggle-icon" id="togglePassword"><i class="fas fa-eye"></i></span>
          </div> -->
          <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.85rem; font-size: 0.95rem; border-radius: 12px; margin-top: 0.5rem;">
            Login
          </button>
        </form>
        <div style="text-align: center; margin-top: 1.25rem;">
          <a href="visitor_register.php" style="color: #0284C7; font-weight: 600; font-size: 0.85rem;">Register as Visitor Or Sequrity Guard</a> 
          
        </div>
      </div>
    </div>
  </div>
 <script>
document.addEventListener("DOMContentLoaded", function () {

    const togglePassword = document.getElementById("togglePassword");
    const passwordInput = document.getElementById("userPassword");

    togglePassword.addEventListener("click", function () {

        const isPassword = passwordInput.type === "password";

        passwordInput.type = isPassword ? "text" : "password";

        if (isPassword) {
            this.innerHTML = '<i class="fas fa-eye-slash"></i>';
            this.setAttribute("title", "Hide Password");
        } else {
            this.innerHTML = '<i class="fas fa-eye"></i>';
            this.setAttribute("title", "Show Password");
        }
    });

});
</script>



</body>
</html>
        <!-- Role Selector Pills -->
        <!-- <div class="role-pills-selector">
          <button class="role-pill-btn active" onclick="selectRole('admin', this)">Admin</button>
          <button class="role-pill-btn" onclick="selectRole('visitor', this)">Visitor</button>
          <button class="role-pill-btn" onclick="selectRole('guard', this)">Guard</button>
        </div> -->

        <!-- <form id="loginForm" onsubmit="handleLoginSubmit(event)">
          <div class="form-group">
            <label>Username / Email</label>
            <input type="text" class="form-control" id="loginEmailInput" value="admin@portpass.com" required placeholder="Username">
          </div>

          <div class="form-group">
            <label>Password</label>
            <input type="password" class="form-control" id="loginPasswordInput" value="admin123" required placeholder="••••••••">
          </div>

          <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.85rem; font-size: 0.95rem; border-radius: 12px; margin-top: 0.5rem;">
            Login
          </button>

          <div style="text-align: center; margin-top: 1.25rem;">
            <a href="" style="color: #0284C7; font-weight: 600; font-size: 0.85rem;">Don't have an account? Register here</a>
          </div>
          <div style="text-align: center; margin-top: 1.25rem;">
             <a id="registerLink" href="#" style="color: #0284C7; font-weight: 600; font-size: 0.85rem; display:none;"> Don't have an account? Register here </a>
          </div>

        </form> -->

      <!-- </div>
    </div>

  </div>

  <script src="../admin/js/main.js"></script>
  <script>
    let activeRole = 'admin';

    function selectRole(role, btn) {
      activeRole = role;
      document.querySelectorAll('.role-pill-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      const emailInput = document.getElementById('loginEmailInput');
      if (role === 'admin') emailInput.value = 'admin@portpass.com';
      if (role === 'visitor') emailInput.value = 'visitor@freight.com';
      if (role === 'guard') emailInput.value = 'guard@portpass.com';



      if (role === 'admin') {
        registerLink.style.display = 'none'; 
      }
      if (role === 'visitor') {
        
        registerLink.style.display = 'inline'; 
        registerLink.href = 'visitor_register.php'; // visitor register page
      }
      if (role === 'guard') {
        emailInput.value = 'guard@portpass.com';
        registerLink.style.display = 'inline'; 
        registerLink.href = 'guard_register.php'; // guard register page
      }
    
    }

    function handleLoginSubmit(e) {
      e.preventDefault();
      showToast(`Authenticated as ${activeRole.toUpperCase()}. Redirecting...`, 'success');
      setTimeout(() => {
        if (activeRole === 'admin') window.location.href = 'admin/dashboard.html';
        else if (activeRole === 'visitor') window.location.href = '../visitor/visitor/dashboard.php';
        else if (activeRole === 'guard') window.location.href = '../guard/dashboard1.php';
      }, 1000);
    }
  </script>
</body>
</html> -->
