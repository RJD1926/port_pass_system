<?php
include("includes/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, phone, password, role) 
            VALUES ('$name', '$email', '$phone', '$password', 'visitor')";

    if (mysqli_query($conn, $sql)) {
        echo "Registration successful! <a href='login.php'>Login here</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!-- register.html -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>PORTPASS — Register</title>
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <link rel="stylesheet" href="register.css">
</head>
<body>
  <div class="app">
    <!-- <aside class="sidebar" role="navigation">
      <div class="logo-wrap">
        <img src="images/ship_img_2.png" alt="PortPass logo" class="logo">
      </div>

      <ul class="menu">
        <li data-key="home">Home</li>
        <li data-key="about">About</li>
        <li data-key="help">Help</li>
        <li data-key="login">Login</li>
        <li data-key="register">Register</li>
      </ul>

      <div class="sidebar-bottom">
        <a href="login.html" class="btn">Already have account</a>
      </div>
    </aside> -->

    <main class="main">
      <section class="auth-card card">
        <div class="auth-left">
          <h2>Create account</h2>
          <p class="muted">Register as a visitor or security guard.</p>

          <form id="register-form" class="form">
            <label class="label">Register as</label>
            <select id="role" class="input">
              <option value="visitor">Visitor</option>
              <option value="guard">Security Guard</option>
            </select>

            <label class="label">Full name</label>
            <input id="reg-name" class="input" required>

            <label class="label">Email</label>
            <input id="reg-email" type="email" class="input" required>

            <label class="label">Phone</label>
            <input id="reg-phone" class="input">

            <label class="label">Password</label>
            <input id="reg-password" type="password" class="input" required>

            <div class="form-actions">
              <button type="submit" class="btn primary">Register</button>
              <a href="login.html" class="link">Sign in</a>
            </div>

            <div id="register-status" class="status muted"></div>
          </form>
        </div>

        <div class="auth-right">
          <img src="images/ship_img_2.png" alt="ship" class="side-image">
        </div>
      </section>
    </main>
  </div>

  <script src="register.js"></script>
</body>
</html>
