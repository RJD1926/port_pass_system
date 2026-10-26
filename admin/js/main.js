/**
 * Port Pass Management System (PortPass) - Admin Portal Main JS
 * Controls UI interactions, modals, table searching/filtering, dynamic mock state, and notifications.
 */

document.addEventListener('DOMContentLoaded', () => {
  initDateDisplay();
  initSidebarToggle();
  initModalListeners();
  initTableSearchAndFilters();
});

// Current System Date Display
function initDateDisplay() {
  const dateWidget = document.getElementById('currentDateWidget');
  if (dateWidget) {
    const now = new Date();
    const options = { weekday: 'short', month: 'short', day: 'numeric', year: 'numeric' };
    dateWidget.innerHTML = `<i class="fa-regular fa-calendar-check"></i> ${now.toLocaleDateString('en-US', options)}`;
  }
}

// Mobile Sidebar Toggle
function initSidebarToggle() {
  const toggleBtn = document.getElementById('mobileMenuBtn');
  const sidebar = document.getElementById('appSidebar');

  if (toggleBtn && sidebar) {
    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('active');
    });

    // Close on click outside on mobile
    document.addEventListener('click', (e) => {
      if (window.innerWidth <= 1024 && sidebar.classList.contains('active')) {
        if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
          sidebar.classList.remove('active');
        }
      }
    });
  }
}

// Modal Dialog Management
function initModalListeners() {
  // Global backdrop click & ESC key listener
  document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
    backdrop.addEventListener('click', (e) => {
      if (e.target === backdrop) {
        closeAllModals();
      }
    });
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeAllModals();
    }
  });

  // Close buttons
  document.querySelectorAll('.close-modal-btn, .btn-modal-close').forEach(btn => {
    btn.addEventListener('click', closeAllModals);
  });
}

function openModal(modalId) {
  const modal = document.getElementById(modalId);
  if (modal) {
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
  }
}

function closeAllModals() {
  document.querySelectorAll('.modal-backdrop').forEach(modal => {
    modal.classList.remove('active');
  });
  document.body.style.overflow = '';
}

// Pass Actions: Approve Modal Launcher
let currentSelectedPassId = null;

// Approve Modal Launcher
function triggerApprovePass(passId, visitorName, passCode) {
  currentSelectedPassId = passId;
  document.getElementById('approveVisitorName').textContent = visitorName;
  document.getElementById('approvePassCode').textContent = passCode;

  const today = new Date().toISOString().split('T')[0];
  const nextWeek = new Date(Date.now() + 7*24*60*60*1000).toISOString().split('T')[0];

  document.getElementById('approveValidFrom').value = today;
  document.getElementById('approveValidTo').value = nextWeek;

  openModal('approvePassModal');
}

// Approve Confirm
function confirmApprovePass() {
  const validFrom = document.getElementById('approveValidFrom').value;
  const validTo   = document.getElementById('approveValidTo').value;

  fetch('pending_requests.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `action=approve&pass_id=${currentSelectedPassId}&valid_from=${validFrom}&valid_to=${validTo}`
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      const row = document.getElementById(`request-row-${currentSelectedPassId}`);
      row.setAttribute('data-status', 'approved');
      row.querySelector('.badge').className = 'badge status-approved';
      row.querySelector('.badge').innerHTML = '<span class="badge-dot"></span> Approved';
      // remove action buttons
      row.querySelector('.action-btns').innerHTML = '';
      showToast('Pass approved successfully!', 'success');
      closeAllModals(); // ✅ move inside success
    } else {
      showToast('Error: ' + data.error, 'danger');
    }
  });
}


// Reject Modal Launcher
function triggerRejectPass(passId, visitorName, passCode) {
  currentSelectedPassId = passId;
  document.getElementById('rejectVisitorName').textContent = visitorName;
  document.getElementById('rejectPassCode').textContent = passCode;
  document.getElementById('rejectReasonInput').value = '';
  openModal('rejectPassModal');
}

// Reject Confirm
function confirmRejectPass() {
  const reason = document.getElementById('rejectReasonInput').value.trim();
  if (!reason) {
    showToast('Please enter a rejection reason.', 'danger');
    return;
  }

  fetch('pending_requests.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `action=reject&pass_id=${currentSelectedPassId}&reason=${encodeURIComponent(reason)}`
  })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      const row = document.getElementById(`request-row-${currentSelectedPassId}`);
      row.setAttribute('data-status', 'rejected');
      row.querySelector('.badge').className = 'badge status-rejected';
      row.querySelector('.badge').innerHTML = '<span class="badge-dot"></span> Rejected';
      row.querySelector('.action-btns').innerHTML = '';
      showToast('Pass rejected successfully!', 'info');
      closeAllModals(); // ✅ move inside success
    } else {
      showToast('Error: ' + data.error, 'danger');
    }
  });
}




function viewPassDetails(passId) {
  openModal('viewPassDetailModal'); // use your modal system

  // Show temporary loading text
  document.getElementById('modal-pass-code').textContent = 'Loading...';
  document.getElementById('modal-status').textContent = '';
  document.getElementById('modal-visitor').textContent = '';
  document.getElementById('modal-valid-dates').textContent = '';
  // document.getElementById('modal-check-in').textContent = '';
  // document.getElementById('modal-check-out').textContent = '';

  // Fetch details from passes.php
  fetch(`passes.php?detail_id=${passId}`)
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        document.getElementById('modal-pass-code').textContent = data.pass.pass_number;
        document.getElementById('modal-status').textContent = data.pass.status;
        document.getElementById('modal-visitor').textContent = data.pass.name;
        document.getElementById('modal-valid-dates').textContent = data.pass.start_date + " to " + data.pass.end_date;
        // document.getElementById('modal-check-in').textContent = data.pass.check_in || '—';
        // document.getElementById('modal-check-out').textContent = data.pass.check_out || '—';
      } else {
        document.getElementById('modal-pass-code').textContent = data.error;
      }
    })
    .catch(err => {
      console.error(err);
      document.getElementById('modal-pass-code').textContent = 'Failed to load details';
    });
}




// Visitor History Modal Launcher
function triggerVisitorHistory(id) {
  openModal('visitorHistoryModal');
  fetch('visitors.php', {
    method: 'POST',
    headers: {'Content-Type':'application/x-www-form-urlencoded'},
    body: new URLSearchParams({action:'history', id})
  })
  .then(res=>res.json())
  .then(data=>{
    if(data.success){
      document.getElementById('historyVisitorName').textContent = data.visitor.name;
      document.getElementById('historyVisitorEmail').textContent = data.visitor.email;
      const tbody = document.querySelector('#visitorHistoryModal .data-table tbody');
      tbody.innerHTML = '';
      if(data.passes.length){
        data.passes.forEach(p=>{
          tbody.innerHTML += `
            <tr>
              <td><span class="pass-code">${p.pass_number}</span></td>
              <td>${p.destination}</td>
              <td><span class="badge status-${p.status.toLowerCase()}"><span class="badge-dot"></span> ${p.status}</span></td>
              <td>${new Date(p.applied_at).toLocaleDateString()}</td>
            </tr>`;
        });
      } else {
        tbody.innerHTML = '<tr><td colspan="4">No passes found.</td></tr>';
      }
    }
  });
}

// Edit Visitor Modal
function triggerEditVisitor(id){
  openModal('editVisitorModal');
  fetch('visitors.php', {
    method:'POST',
    headers:{'Content-Type':'application/x-www-form-urlencoded'},
    body:new URLSearchParams({action:'history', id})
  })
  .then(res=>res.json())
  .then(data=>{
    if(data.success){
      document.getElementById('editVisitorName').value = data.visitor.name;
      document.getElementById('editVisitorEmail').value = data.visitor.email;
      document.getElementById('editVisitorPhone').value = data.visitor.phone || '';
      document.getElementById('editVisitorModal').dataset.visitorId = id;
    }
  });
}
// save visitor changes
function saveVisitorChanges(){
  const id = document.getElementById('editVisitorModal').dataset.visitorId;
  const payload = new URLSearchParams({
    action:'update',
    id,
    name:document.getElementById('editVisitorName').value,
    email:document.getElementById('editVisitorEmail').value,
    phone:document.getElementById('editVisitorPhone').value
  });
  fetch('visitors.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:payload})
    .then(res=>res.json())
    .then(data=>{
      if(data.success){ location.reload(); }
    });
}

// Delete Visitor Handler
function confirmDeleteVisitor(id){
  if(confirm("Delete this visitor?")){
    fetch('visitors.php',{
      method:'POST',
      headers:{'Content-Type':'application/x-www-form-urlencoded'},
      body:new URLSearchParams({action:'delete',id})
    })
    .then(res=>res.json())
    .then(data=>{
      if(data.success){
        showToast('Visitor deleted.','danger');
        setTimeout(()=>location.reload(),1000);
      }
    });
  }
}


// Table Search & Filtering Logic
document.addEventListener('DOMContentLoaded', () => {

    const searchInput = document.getElementById('tableSearchInput');
    const tabPills = document.querySelectorAll('.tab-pill[data-filter]');

    function fetchData(query = '', filter = 'all') {

        const currentPage = window.location.pathname.split('/').pop();

        fetch(`${currentPage}?search=${encodeURIComponent(query)}&filter=${encodeURIComponent(filter)}`, {
            method: 'GET'
        })
        .then(response => response.text())
        .then(html => {

            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            // Replace table rows
            const newTbody = doc.querySelector('.data-table tbody');
            const currentTbody = document.querySelector('.data-table tbody');

            if (newTbody && currentTbody) {
                currentTbody.innerHTML = newTbody.innerHTML;
            }

            // Replace pagination (if exists)
            const newPagination = doc.querySelector('.table-pagination');
            const currentPagination = document.querySelector('.table-pagination');

            if (newPagination && currentPagination) {
                currentPagination.innerHTML = newPagination.innerHTML;
            }
        })
        .catch(error => {
            console.error('Search Error:', error);
        });
    }

    // Live Search
    if (searchInput) {
        searchInput.addEventListener('input', function () {

            const query = this.value;

            const activeTab = document.querySelector('.tab-pill.active[data-filter]');

            const filterValue = activeTab
                ? activeTab.getAttribute('data-filter')
                : 'all';

            fetchData(query, filterValue);
        });
    }

    // Filter Tabs
    tabPills.forEach(pill => {

        pill.addEventListener('click', function () {

            tabPills.forEach(tab => tab.classList.remove('active'));
            this.classList.add('active');

            const filterValue = this.getAttribute('data-filter');
            const query = searchInput ? searchInput.value : '';

            fetchData(query, filterValue);
        });

    });

});

// Toast Alert System
function showToast(message, type = 'info') {
  let container = document.getElementById('toastContainer');
  if (!container) {
    container = document.createElement('div');
    container.id = 'toastContainer';
    container.className = 'toast-container';
    document.body.appendChild(container);
  }

  const toast = document.createElement('div');
  toast.className = `toast toast-${type}`;

  let iconClass = 'fa-circle-info';
  if (type === 'success') iconClass = 'fa-circle-check';
  if (type === 'danger') iconClass = 'fa-circle-exclamation';

  toast.innerHTML = `
    <i class="fa-solid ${iconClass}"></i>
    <span>${message}</span>
  `;

  container.appendChild(toast);

  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transform = 'translateX(100%)';
    toast.style.transition = 'all 0.3s ease-out';
    setTimeout(() => toast.remove(), 300);
  }, 3500);
}



// main.js ma pagination init function add karva mate
// Pagination Init Function
function initPagination(totalPagesFromDB = 1) {
  let currentPage = 1;
  let totalPages = totalPagesFromDB; // dynamically set from PHP/DB

  // Set initial values
  document.getElementById("currentPage").textContent = currentPage;
  document.getElementById("totalPages").textContent = totalPages;

  const prevBtn = document.getElementById("prevPageBtn");
  const nextBtn = document.getElementById("nextPageBtn");

  // Previous button click
  prevBtn.addEventListener("click", () => {
    if (currentPage > 1) {
      currentPage--;
      document.getElementById("currentPage").textContent = currentPage;
      loadPageData(currentPage); // 👈 function to fetch data
    }
  });

  // Next button click
  nextBtn.addEventListener("click", () => {
    if (currentPage < totalPages) {
      currentPage++;
      document.getElementById("currentPage").textContent = currentPage;
      loadPageData(currentPage); // 👈 function to fetch data
    }
  });
}

// Example: AJAX/PHP data loader
function loadPageData(pageNumber) {
  // TODO: Replace with real AJAX call to backend
  console.log("Loading data for page:", pageNumber);

  // Example fetch:
  // fetch(`all_passes.php?page=${pageNumber}`)
  //   .then(res => res.text())
  //   .then(html => {
  //     document.querySelector(".data-table tbody").innerHTML = html;
  //   });
}

// Call initPagination after DOM ready
document.addEventListener('DOMContentLoaded', () => {
  initDateDisplay();
  initSidebarToggle();
  initModalListeners();
  initTableSearchAndFilters();
  initPagination(5); // 👈 pass total pages from backend (PHP)
});
function loadPageData(pageNumber) {
  fetch(`all_passes_data.php?page=${pageNumber}`)
    .then(res => res.text())
    .then(html => {
      document.querySelector(".data-table tbody").innerHTML = html;
    });
}