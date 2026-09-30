/**
 * Port Pass Management System - Main JavaScript File
 * Provides frontend validation, dynamic AJAX lookups, and UI enhancements.
 */

document.addEventListener('DOMContentLoaded', function() {
    // Dynamic path prefix detection for AJAX endpoints
    const pathPrefix = window.location.pathname.includes('/visitor/') ? '../' : '';

    // 1. Password Confirmation Match Validation (Registration Page)
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        const passwordInput = document.getElementById('password');
        const confirmPasswordInput = document.getElementById('confirm_password');
        
        confirmPasswordInput.addEventListener('input', function() {
            if (passwordInput.value !== confirmPasswordInput.value) {
                confirmPasswordInput.setCustomValidity("Passwords do not match.");
            } else {
                confirmPasswordInput.setCustomValidity("");
            }
        });
        
        passwordInput.addEventListener('change', function() {
            if (confirmPasswordInput.value !== '') {
                if (passwordInput.value !== confirmPasswordInput.value) {
                    confirmPasswordInput.setCustomValidity("Passwords do not match.");
                } else {
                    confirmPasswordInput.setCustomValidity("");
                }
            }
        });

        // 2. Dynamic AJAX Email Availability Check
        const emailInput = document.getElementById('email');
        const emailFeedback = document.getElementById('email-feedback');
        
        if (emailInput && emailFeedback) {
            let debounceTimer;
            emailInput.addEventListener('input', function() {
                clearTimeout(debounceTimer);
                const email = emailInput.value.trim();
                
                if (email === '') {
                    emailFeedback.className = 'small mt-1 d-none';
                    emailInput.setCustomValidity('');
                    return;
                }
                
                const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailPattern.test(email)) {
                    emailFeedback.className = 'small mt-1 text-danger';
                    emailFeedback.textContent = 'Please enter a valid email address.';
                    emailInput.setCustomValidity('Invalid email address.');
                    return;
                }

                debounceTimer = setTimeout(() => {
                    emailFeedback.className = 'small mt-1 text-muted';
                    emailFeedback.textContent = 'Checking availability...';
                    
                    fetch(`${pathPrefix}check-email.php?email=${encodeURIComponent(email)}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.status === 'taken') {
                                emailFeedback.className = 'small mt-1 text-danger';
                                emailFeedback.textContent = data.message;
                                emailInput.setCustomValidity(data.message);
                            } else if (data.status === 'available') {
                                emailFeedback.className = 'small mt-1 text-success';
                                emailFeedback.textContent = data.message;
                                emailInput.setCustomValidity('');
                            } else {
                                emailFeedback.className = 'small mt-1 text-warning';
                                emailFeedback.textContent = data.message;
                                emailInput.setCustomValidity('');
                            }
                        })
                        .catch(err => {
                            emailFeedback.className = 'small mt-1 text-warning';
                            emailFeedback.textContent = 'Could not verify email availability.';
                        });
                }, 400);
            });
        }
    }

    // 3. Date Validations (Apply Pass Page)
    // const applyPassForm = document.getElementById('applyPassForm');
    // if (applyPassForm) {
    //     const startDateInput = document.getElementById('start_date');
    //     const endDateInput = document.getElementById('end_date');
        
    //     const today = new Date().toISOString().split('T')[0];
    //     startDateInput.setAttribute('min', today);
        
    //     startDateInput.addEventListener('change', function() {
    //         endDateInput.setAttribute('min', startDateInput.value);
    //         if (endDateInput.value && endDateInput.value < startDateInput.value) {
    //             endDateInput.value = startDateInput.value;
    //         }
    //     });
    // }

    // 4. Print Functionality (Delegated to print button)
    document.addEventListener('click', function(e) {
        if (e.target && (e.target.id === 'printPassBtn' || e.target.closest('#printPassBtn'))) {
            window.print();
        }
    });

    // 5. Live Search Filter (My Pass History Page)
    const passSearchInput = document.getElementById('passSearch');
    if (passSearchInput) {
        passSearchInput.addEventListener('keyup', function() {
            const filter = passSearchInput.value.toLowerCase();
            const tableRows = document.querySelectorAll('#passTableBody tr');
            
            tableRows.forEach(function(row) {
                if (row.classList.contains('table-danger-light') || row.classList.contains('table-success-light')) {
                    return;
                }
                
                const passNo = row.cells[0].textContent.toLowerCase();
                const destination = row.cells[1].textContent.toLowerCase();
                const status = row.cells[5].textContent.toLowerCase();
                
                if (passNo.includes(filter) || destination.includes(filter) || status.includes(filter)) {
                    row.style.display = '';
                    const nextRow = row.nextElementSibling;
                    if (nextRow && (nextRow.classList.contains('table-danger-light') || nextRow.classList.contains('table-success-light'))) {
                        nextRow.style.display = '';
                    }
                } else {
                    row.style.display = 'none';
                    const nextRow = row.nextElementSibling;
                    if (nextRow && (nextRow.classList.contains('table-danger-light') || nextRow.classList.contains('table-success-light'))) {
                        nextRow.style.display = 'none';
                    }
                }
            });
        });
    }

    // 6. Dynamic AJAX Pass Tracking (Pass Status Page)
    const trackForm = document.getElementById('trackingForm');
    const passResultContainer = document.getElementById('pass-result-container');
    
    if (trackForm && passResultContainer) {
        const passSearchInputEl = document.getElementById('pass_number_search');
        
        trackForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const passNo = passSearchInputEl.value.trim();
            
            if (passNo === '') return;
            
            // Show loader/spinner inside container
            passResultContainer.innerHTML = `
                <div class="row justify-content-center no-print">
                    <div class="col-lg-8 text-center py-5 bg-white rounded-4 shadow-sm border">
                        <div class="spinner-border text-info" role="status" style="width: 2.5rem; height: 2.5rem;">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <h6 class="fw-bold text-navy mt-3">Fetching Pass Details</h6>
                        <p class="text-muted small mb-0">Searching secure database records...</p>
                    </div>
                </div>
            `;
            
            // Fetch pass details dynamically
            fetch(`${pathPrefix}get-pass-details.php?pass_number=${encodeURIComponent(passNo)}`)
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        const pass = data.pass;
                        
                        // Push historical query parameters to browser bar
                        const newUrl = `${window.location.pathname}?pass_number=${encodeURIComponent(pass.pass_number)}`;
                        history.pushState({ pass_number: pass.pass_number }, '', newUrl);
                        
                        // Set timeline styling
                        const step2_bg = (pass.status === 'Pending') ? 'bg-warning text-white' : 'bg-success text-white';
                        
                        let step3_bg = 'bg-light text-secondary';
                        let step3_icon = 'bi-patch-check';
                        let step3_label = 'Approved / Rejected';
                        
                        if (pass.status === 'Approved' || pass.status === 'Used') {
                            step3_bg = 'bg-success text-white';
                            step3_icon = 'bi-patch-check-fill';
                            step3_label = 'Approved';
                        } else if (pass.status === 'Rejected') {
                            step3_bg = 'bg-danger text-white';
                            step3_icon = 'bi-x-octagon-fill';
                            step3_label = 'Rejected';
                        }
                        
                        // Log entries
                        let checkinLogsHtml = '';
                        if (pass.check_in) {
                            checkinLogsHtml += `<p class="mb-0 text-navy small mt-2"><i class="bi bi-box-arrow-in-right me-1"></i><strong>Check-In Log:</strong> ${pass.check_in}</p>`;
                        }
                        if (pass.check_out) {
                            checkinLogsHtml += `<p class="mb-0 text-navy small mt-1"><i class="bi bi-box-arrow-left me-1"></i><strong>Check-Out Log:</strong> ${pass.check_out}</p>`;
                        }

                        // Build remarks/reason HTML
                        let remarksHtml = '';
                        if (pass.status === 'Rejected' && pass.remarks) {
                            remarksHtml = `<p class="mb-0 text-danger small"><i class="bi bi-exclamation-octagon-fill me-1"></i><strong>Rejection Note:</strong> ${escapeHtml(pass.remarks)}</p>`;
                        } else if (pass.remarks) {
                            remarksHtml = `<p class="mb-0 text-success small"><i class="bi bi-info-circle-fill me-1"></i><strong>Security Notes:</strong> ${escapeHtml(pass.remarks)}</p>`;
                        }
                        
                        // Generate QR Area
                        let qrCodeHtml = '';
                        if (pass.status === 'Approved' || pass.status === 'Used') {
                            qrCodeHtml = `
                                <div class="p-2 bg-white border rounded shadow-sm">
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=${encodeURIComponent(pass.pass_number)}" alt="QR Code" class="img-fluid" style="width: 100px; height: 100px;">
                                </div>
                                <small class="text-muted d-block mt-2 font-monospace" style="font-size: 0.7rem;">SCAN QR AT GATE</small>
                            `;
                        } else {
                            qrCodeHtml = `
                                <div class="p-3 bg-light border rounded border-dashed text-muted d-flex flex-column align-items-center justify-content-center" style="width: 110px; height: 110px;">
                                    <i class="bi bi-qr-code opacity-25 fs-1"></i>
                                    <span class="small text-xs mt-1 text-center" style="font-size: 0.65rem;">QR Pending Approval</span>
                                </div>
                            `;
                        }

                        const printButtonHtml = (pass.status === 'Approved' || pass.status === 'Used') 
                            ? `<button id="printPassBtn" class="btn btn-accent text-white px-4 fw-bold shadow-sm"><i class="bi bi-printer me-2"></i>Print / Save Pass Card</button>`
                            : '';
                        
                        // Rebuild HTML structure dynamically
                        passResultContainer.innerHTML = `
                            <div class="row justify-content-center">
                                <div class="col-12">
                                    <!-- Timeline -->
                                    <div class="card custom-card mb-4 no-print">
                                        <div class="card-body p-4">
                                            <h5 class="fw-bold mb-4 text-navy">Application Progress Tracker</h5>
                                            <div class="row text-center position-relative">
                                                <div class="position-absolute top-50 start-0 translate-middle-y w-100 bg-light" style="height: 4px; z-index: 1;"></div>
                                                
                                                <div class="col-4 position-relative" style="z-index: 2;">
                                                    <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle fs-5 mb-2" style="width: 45px; height: 45px;">
                                                        <i class="bi bi-file-earmark-arrow-up-fill"></i>
                                                    </div>
                                                    <h6 class="fw-bold text-navy mb-0">Submitted</h6>
                                                    <small class="text-muted">${pass.applied_at_formatted}</small>
                                                </div>

                                                <div class="col-4 position-relative" style="z-index: 2;">
                                                    <div class="d-inline-flex align-items-center justify-content-center ${step2_bg} rounded-circle fs-5 mb-2" style="width: 45px; height: 45px;">
                                                        <i class="bi bi-clock-history"></i>
                                                    </div>
                                                    <h6 class="fw-bold text-navy mb-0">Under Review</h6>
                                                    <small class="text-muted">Port Administration</small>
                                                </div>

                                                <div class="col-4 position-relative" style="z-index: 2;">
                                                    <div class="d-inline-flex align-items-center justify-content-center ${step3_bg} rounded-circle fs-5 mb-2" style="width: 45px; height: 45px;">
                                                        <i class="bi ${step3_icon}"></i>
                                                    </div>
                                                    <h6 class="fw-bold text-navy mb-0">${step3_label}</h6>
                                                    <small class="text-muted">Final status</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Pass Card -->
                                    <div class="card custom-card pass-id-card ${pass.status_lower} position-relative mb-4" id="print-pass-card">
                                        <div class="watermark ${pass.status_lower}">
                                            ${pass.status}
                                        </div>

                                        <div class="card-body">
                                            <div class="row align-items-center mb-4 border-bottom pb-3">
                                                <div class="col-8">
                                                    <h4 class="fw-bold text-navy mb-0"><i class="bi bi-ship-wheel me-2 text-info"></i>PORT ENTRY PASS</h4>
                                                    <small class="text-muted">PORT TRUST AUTHORITY SECURITY DIVISION</small>
                                                </div>
                                                <div class="col-4 text-end">
                                                    <span class="fs-6 font-monospace fw-bold px-3 py-1 border rounded-3 ${
                                                        (pass.status === 'Approved' || pass.status === 'Used') ? 'text-success border-success bg-light' : 
                                                        pass.status === 'Rejected' ? 'text-danger border-danger bg-light' : 
                                                        'text-warning border-warning bg-light'
                                                    }">
                                                        ${pass.status}
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-5 mb-3 mb-md-0 border-end">
                                                    <h6 class="text-info fw-bold text-uppercase mb-3" style="letter-spacing: 1px;">Visitor Details</h6>
                                                    <table class="table table-borderless table-sm small mb-0">
                                                        <tr>
                                                            <td class="text-secondary fw-semibold py-1" style="width: 38%;">Name:</td>
                                                            <td class="text-dark fw-bold py-1">${escapeHtml(pass.full_name)}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-secondary fw-semibold py-1">Email:</td>
                                                            <td class="text-dark py-1" style="word-break: break-all;">${escapeHtml(pass.email)}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-secondary fw-semibold py-1">Phone:</td>
                                                            <td class="text-dark py-1">${escapeHtml(pass.phone)}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-secondary fw-semibold py-1">ID Proof:</td>
                                                            <td class="text-dark py-1">${escapeHtml(pass.id_proof_type)}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-secondary fw-semibold py-1">ID No:</td>
                                                            <td class="text-dark py-1 font-monospace fw-semibold">${escapeHtml(pass.id_proof_number)}</td>
                                                        </tr>
                                                    </table>
                                                </div>

                                                <div class="col-md-4 border-end ps-md-3">
                                                    <h6 class="text-info fw-bold text-uppercase mb-3" style="letter-spacing: 1px;">Specifications</h6>
                                                    <table class="table table-borderless table-sm small mb-0">
                                                        <tr>
                                                            <td class="text-secondary fw-semibold py-1" style="width: 45%;">Pass No:</td>
                                                            <td class="text-navy fw-bold font-monospace py-1">${escapeHtml(pass.pass_number)}</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="text-secondary fw-semibold py-1">Destination:</td>
                                                            <td class="text-dark fw-bold py-1">${escapeHtml(pass.destination)}</td>
                                                        </tr>
                                                        // <tr>
                                                        //     <td class="text-secondary fw-semibold py-1">Start Date:</td>
                                                        //     <td class="text-dark py-1">${pass.start_date_formatted}</td>
                                                        // </tr>
                                                        // <tr>
                                                        //     <td class="text-secondary fw-semibold py-1">End Date:</td>
                                                        //     <td class="text-dark py-1">${pass.end_date_formatted}</td>
                                                        // </tr>
                                                        <tr>
                                                            <td class="text-secondary fw-semibold py-1">Vehicle:</td>
                                                            <td class="text-dark fw-bold font-monospace py-1">${pass.vehicle_number ? escapeHtml(pass.vehicle_number) : 'Pedestrian'}</td>
                                                        </tr>
                                                    </table>
                                                </div>

                                                <div class="col-md-3 ps-md-3 text-center d-flex flex-column align-items-center justify-content-center">
                                                    ${qrCodeHtml}
                                                </div>
                                            </div>

                                            <div class="row mt-4 pt-3 border-top bg-light rounded-3 p-3">
                                                <div class="col-12">
                                                    <p class="mb-2 text-secondary small"><strong>Purpose of Visit:</strong> ${escapeHtml(pass.purpose)}</p>
                                                    ${remarksHtml}
                                                    ${checkinLogsHtml}
                                                </div>
                                            </div>

                                            <div class="row align-items-center mt-4">
                                                <div class="col-6">
                                                    <div class="d-flex flex-column align-items-start">
                                                        <div class="bg-dark d-flex mb-1" style="height: 35px; width: 140px; opacity: 0.85;">
                                                            <div class="w-100 bg-white" style="margin-left: 2px; margin-right: 4px;"></div>
                                                            <div class="w-100 bg-white" style="margin-left: 3px; margin-right: 2px;"></div>
                                                            <div class="w-100 bg-white" style="margin-left: 1px; margin-right: 5px;"></div>
                                                            <div class="w-100 bg-white" style="margin-left: 4px; margin-right: 1px;"></div>
                                                        </div>
                                                        <span class="font-monospace text-muted" style="font-size: 0.7rem;">${escapeHtml(pass.pass_number)}</span>
                                                    </div>
                                                </div>
                                                <div class="col-6 text-end">
                                                    <small class="text-muted d-block" style="font-size: 0.65rem;">System Generated Gate Pass</small>
                                                    <small class="text-muted d-block" style="font-size: 0.65rem;">Authorized Signatory not required</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Actions -->
                                    <div class="text-center mb-5 no-print">
                                        <a href="my-pass.php" class="btn btn-outline-secondary me-2"><i class="bi bi-arrow-left me-1"></i>Back to History</a>
                                        ${printButtonHtml}
                                    </div>
                                </div>
                            </div>
                        `;
                    } else {
                        // Pass not found or error
                        passResultContainer.innerHTML = `
                            <div class="row justify-content-center no-print">
                                <div class="col-lg-8">
                                    <div class="alert alert-warning shadow-sm mb-0">
                                        <i class="bi bi-exclamation-triangle-fill me-2"></i>${escapeHtml(data.message)}
                                    </div>
                                    <div class="row justify-content-center mt-4">
                                        <div class="col text-center py-5 bg-white rounded-4 shadow-sm border">
                                            <i class="bi bi-shield-slash text-warning display-1 mb-3"></i>
                                            <h5 class="fw-bold text-navy">Pass Not Found</h5>
                                            <p class="text-muted small mb-0">Please check the reference number and try again.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    }
                })
                .catch(err => {
                    passResultContainer.innerHTML = `
                        <div class="row justify-content-center no-print">
                            <div class="col-lg-8">
                                <div class="alert alert-danger shadow-sm">
                                    <i class="bi bi-exclamation-circle-fill me-2"></i>An error occurred while tracking the pass. Please try again.
                                </div>
                            </div>
                        </div>
                    `;
                });
        });
    }

    // Helper to escape HTML special characters
    function escapeHtml(str) {
        if (!str) return '';
        return str
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }
});

document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll(".toggle-password").forEach(function (button) {

        button.addEventListener("click", function () {

            const targetId = this.getAttribute("data-target");
            const passwordInput = document.getElementById(targetId);
            const icon = this.querySelector("i");

            if (passwordInput.type === "password") {

                // Show password
                passwordInput.type = "text";

                icon.classList.remove("bi-eye");
                icon.classList.add("bi-eye-slash");

                this.setAttribute("title", "Hide Password");

            } else {

                // Hide password
                passwordInput.type = "password";

                icon.classList.remove("bi-eye-slash");
                icon.classList.add("bi-eye");

                this.setAttribute("title", "Show Password");
            }
        });

    });

});
document.addEventListener('DOMContentLoaded', () => {
  const filterTabs = document.querySelectorAll('#passFilterTabs .nav-link');
  filterTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      filterTabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');

      const filter = tab.getAttribute('data-filter');
      const search = document.getElementById('passSearch').value;

      fetch(`my-pass.php?filter=${filter}&search=${encodeURIComponent(search)}`)
        .then(res => res.text())
        .then(html => {
          const parser = new DOMParser();
          const doc = parser.parseFromString(html, "text/html");
          document.getElementById('passTableBody').innerHTML =
            doc.getElementById('passTableBody').innerHTML;
        });
    });
  });
});
