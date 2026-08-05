<?php
// Include database connection (to start session and check state)
require_once 'includes/db_connect.php';

// Include header template
require_once 'includes/header.php';
?>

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



<?php
// Include footer template
require_once 'includes/footer.php';
?>
