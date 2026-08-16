<!-- <?php
// Include database connection (to start session and check state)
// require_once '../visitor/includes/db_connect.php';

// Include header template
// require_once '../visitor/includes/header.php';
// ?> -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PPMS - Modern the Port Pass Management System</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../admin/css/style.css">

  <style>
    .public-nav {     
      height: 80px;
      padding: 0 4rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: #FFFFFF;
      position: sticky;
      top: 0;
      z-index: 100;
      border-bottom: 1px solid #E2E8F0;
      box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    }

    .public-hero {
      padding: 4rem 4rem;
      background: #FFFFFF;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 3rem;
      align-items: center;
      min-height: 75vh;
    }

    .public-hero-text h1 {
      font-size: 3rem;
      font-weight: 800;
      line-height: 1.15;
      margin-bottom: 1.25rem;
      color: #0F172A;
    }

    .public-hero-text p {
      font-size: 1.05rem;
      color: #64748B;
      line-height: 1.6;
      margin-bottom: 2rem;
      max-width: 520px;
    }

    .public-hero-graphic {
      text-align: center;
    }

    .public-hero-graphic img {
      width: 95%;
      max-width: 520px;
      filter: drop-shadow(0 16px 32px rgba(15, 23, 42, 0.1));
    }

    .intro-section {
      padding: 4rem 4rem;
      background: #F8FAFC;
      text-align: center;
    }

    .intro-section h2 {
      font-size: 2.25rem;
      font-weight: 800;
      color: #0F172A;
      margin-bottom: 1rem;
    }

    .intro-section p {
      max-width: 680px;
      margin: 0 auto 2rem auto;
      color: #64748B;
      font-size: 1rem;
      line-height: 1.6;
    }

    .features-section {
      padding: 4rem 4rem 6rem 4rem;
      background: #F8FAFC;
    }

    .features-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 2rem;
    }

    .feature-card {
      background: #FFFFFF;
      border: 1px solid #E2E8F0;
      border-radius: 20px;
      padding: 2.25rem;
      box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
      transition: all 0.3s ease;
    }

    .feature-card:hover {
      transform: translateY(-6px);
      border-color: #0284C7;
      box-shadow: 0 12px 30px rgba(2, 132, 199, 0.15);
    }

    .feature-icon {
      width: 50px;
      height: 50px;
      border-radius: 14px;
      background: #E0F2FE;
      color: #0284C7;
      font-size: 1.35rem;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1.25rem;
    }

    .feature-card h3 {
      font-size: 1.2rem;
      color: #0F172A;
      margin-bottom: 0.65rem;
      font-weight: 700;
    }

    .feature-card p {
      color: #64748B;
      font-size: 0.9rem;
      line-height: 1.5;
    }

    .footer-dark {
      background: #090D16;
      border-top: 1px solid rgba(255,255,255,0.08);
      padding: 4rem 4rem 2rem 4rem;
      color: #FFFFFF;
    }

    .footer-grid {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr;
      gap: 3rem;
      margin-bottom: 3rem;
    }

    @media (max-width: 1024px) {
      .public-hero, .features-grid, .footer-grid {
        grid-template-columns: 1fr;
        padding: 3rem 2rem;
      }
      .public-nav { padding: 0 1.5rem; }
    }
  </style>
</head>
<body>

  <!-- Public Top Navigation -->
  <nav class="public-nav">
    <div style="display: flex; align-items: center; gap: 0.75rem;">
      <img src="../admin/assets/logo.svg" alt="PortPass Logo" style="width: 40px; height: 40px;">
      <span style="font-size: 1.4rem; font-weight: 800; color: #0F172A;">PPMS</span>
    </div>

    <div style="display: flex; align-items: center; gap: 2rem; font-weight: 600; font-size: 0.925rem; color: #64748B;">
      <a href="index.html" style="color: #0284C7;">Home</a>
      <a href="#features">Features</a>
      <a href="about.php">About</a>
      <!-- <a href="help.html">Help</a> -->
    </div>

    <div style="display: flex; align-items: center; gap: 1rem;">
      <a href="login.html" style="font-weight: 600; color: #0F172A; margin-right: 0.5rem;">Login</a>
      <a href="visitor_register.php" style="font-weight: 600; color: #0F172A; margin-right: 0.5rem;">Register as Visitor</a>
      <a href="guard_register.php" style="font-weight: 600; color: #0F172A; margin-right: 0.5rem;">Register as Security Guard</a>
      <!-- <a href="../admin/admin/dashboard.html" class="btn btn-primary" style="padding: 0.65rem 1.35rem; border-radius: 9999px;">
        Get Started
      </a> -->
    </div>
  </nav>
<div class="row mb-5">
    <div class="col-12 text-center py-4 bg-white rounded-4 shadow-sm mb-4">
        <h1 class="display-5 fw-bold text-navy"><i class="bi bi-info-circle-fill text-info me-2"></i>About Us</h1>
        <p class="lead text-secondary">Learn more about the Port Pass Management System and our core values</p>
    </div>
</div>

<!-- Introduction Section -->
<div class="row align-items-center mb-5">
    <div class="col-lg-6 mb-4 mb-lg-0">
        <h2 class="fw-bold mb-3">Port Pass Management System (PPMS)</h2>
        <p class="text-justify">
            The <strong>Port Pass Management System (PPMS)</strong> is an advanced, digital gate-clearance solution designed to automate, monitor, and secure the movement of visitors, vehicles, and contractors into restricted harbor zones. 
        </p>
        <p class="text-justify">
            Traditional paper-based visitor registers are slow, prone to errors, and lack immediate verification capabilities. The PPMS eliminates manual overhead by providing visitors with an online dashboard to register, submit pass requests, upload credentials, and check their application status remotely. By streamlining operations and enforcing strict access rules, PPMS plays a crucial role in maintaining port security and maritime compliance.
        </p>
    </div>
    <div class="col-lg-6 text-center">
        <!-- We use a Bootstrap-styled box to represent the Port pass visual concept -->
        <div class="p-5 bg-white rounded-4 shadow-sm border border-info border-3 d-inline-block w-100">
            <i class="bi bi-shield-lock-fill text-info display-1 mb-3"></i>
            <h3 class="fw-semibold">Secure Port Access</h3>
            <p class="text-muted mb-0">Enforcing Maritime Security Standards through automated visitor screening and pass issuance.</p>
        </div>
    </div>
</div>

<!-- Objectives Section -->
<div class="row mb-5">
    <div class="col-12">
        <div class="card custom-card">
            <div class="card-header card-header-navy">
                <h3 class="mb-0"><i class="bi bi-bullseye me-2"></i>Project Objectives</h3>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="d-flex align-items-start">
                            <div class="bg-light p-3 rounded-3 me-3 text-info">
                                <i class="bi bi-clock-history fs-3"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold">Reduce Processing Time</h5>
                                <p class="text-muted small">Minimize wait times at harbor checkpoints by preparing gate passes in advance through online applications.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-start">
                            <div class="bg-light p-3 rounded-3 me-3 text-info">
                                <i class="bi bi-lock fs-3"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold">Enhance Security</h5>
                                <p class="text-muted small">Verify visitor credentials, keep persistent logs of entries, and ensure only authorized personnel access sensitive port zones.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-start">
                            <div class="bg-light p-3 rounded-3 me-3 text-info">
                                <i class="bi bi-journal-check fs-3"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold">Paperless Auditing</h5>
                                <p class="text-muted small">Transition from registers to database logging for rapid reporting, easy auditing, and ecological conservation.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Mission & Vision Section -->
<div class="row mb-5 g-4">
    <div class="col-md-6">
        <div class="card custom-card h-100">
            <div class="card-body p-4 text-center">
                <div class="bg-light p-3 rounded-circle d-inline-flex mb-3 text-primary">
                    <i class="bi bi-compass fs-2"></i>
                </div>
                <h3 class="fw-bold mb-3">Our Mission</h3>
                <p class="text-muted">
                    To deliver an intuitive, secure, and highly efficient digital framework that simplifies port transit, assists security officers in identity verification, and prevents unauthorized perimeter intrusion.
                </p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card custom-card h-100">
            <div class="card-body p-4 text-center">
                <div class="bg-light p-3 rounded-circle d-inline-flex mb-3 text-info">
                    <i class="bi bi-eye fs-2"></i>
                </div>
                <h3 class="fw-bold mb-3">Our Vision</h3>
                <p class="text-muted">
                    To be the blueprint for port logistics software, making harbors safer and smarter worldwide through frictionless automated identity checks, facial verification, and AI-driven vehicle logging.
                </p>
            </div>
        </div>
    </div>
</div>
 <footer class="footer-dark">
    <div class="footer-grid">
      <div>
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
          <img src="../admin/assets/logo.svg" alt="PortPass Logo" style="width: 38px; height: 38px;">
          <span style="font-size: 1.3rem; font-weight: 800; color: #fff;">PPMS</span>
        </div>
        <p style="color: #64748B; font-size: 0.875rem; line-height: 1.5; max-width: 320px;">
          Futuristic Smart Maritime Port Control Center
        </p>
      </div>

      <div>
        <h4 style="color: #fff; font-size: 0.95rem; margin-bottom: 1rem;">Contact</h4>
        <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.6rem; font-size: 0.875rem; color: #94A3B8;">
          <li><a href="#admin/pending_requests.html">8468 4569 7510</a></li>
          <li><a href="#admin/passes.html">support@gmail.com</a></li>
          <li><a href="#admin/visitors.html"></a></li>
        </ul>
      </div>

      <div>
        <h4 style="color: #fff; font-size: 0.95rem; margin-bottom: 1rem;">Company</h4>
        <ul style="list-style: none; display: flex; flex-direction: column; gap: 0.6rem; font-size: 0.875rem; color: #94A3B8;">
          <li><a href="#">Admin</a></li>
          <li><a href="#">Smart Technology</a></li>
        </ul>
      </div>

      <div>
        <h4 style="color: #fff; font-size: 0.95rem; margin-bottom: 1rem;"></h4>
        <div style="display: flex; gap: 1rem; color: #94A3B8; font-size: 1.1rem; margin-top: 0.5rem;">
          <i class="fa-brands fa-facebook"></i>
          <i class="fa-brands fa-twitter"></i>
          <i class="fa-brands fa-linkedin"></i>
        </div>
      </div>
    </div>

    <div style="padding-top: 2rem; border-top: 1px solid rgba(255,255,255,0.06); text-align: center; color: #64748B; font-size: 0.8rem;">
      Copyright &copy; 2026 PPMS Design. All rights reserved.
    </div>
  </footer>

  <script src="../admin/js/main.js"></script>
</body>
</html>

<!-- 

<?php
// Include footer template
require_once 'includes/footer.php';
?> -->
