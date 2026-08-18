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
      row.setAttribute('data-status', 'approved');   // 👈 important for filters
      row.querySelector('.badge').className = 'badge status-approved';
      row.querySelector('.badge').innerHTML = '<span class="badge-dot"></span> Approved';
      showToast('Pass approved successfully!', 'success');
    } else {
      showToast('Error: ' + data.error, 'danger');
    }
  });

  closeAllModals();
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
      row.setAttribute('data-status', 'rejected');   // 👈 important for filters
      row.querySelector('.badge').className = 'badge status-rejected';
      row.querySelector('.badge').innerHTML = '<span class="badge-dot"></span> Rejected';
      showToast('Pass rejected successfully!', 'info');
    } else {
      showToast('Error: ' + data.error, 'danger');
    }
  });

  closeAllModals();
}




// View Pass Details Modal
function viewPassDetails(passId) {
  openModal('viewPassDetailModal');
}

// Visitor History Modal Launcher
function triggerVisitorHistory(visitorName, visitorEmail) {
  const nameEl = document.getElementById('historyVisitorName');
  const emailEl = document.getElementById('historyVisitorEmail');
  if (nameEl) nameEl.textContent = visitorName;
  if (emailEl) emailEl.textContent = visitorEmail;

  openModal('visitorHistoryModal');
}

// Edit Visitor Modal
function triggerEditVisitor(name, email, phone) {
  const nameInput = document.getElementById('editVisitorName');
  const emailInput = document.getElementById('editVisitorEmail');
  const phoneInput = document.getElementById('editVisitorPhone');

  if (nameInput) nameInput.value = name;
  if (emailInput) emailInput.value = email;
  if (phoneInput) phoneInput.value = phone;

  openModal('editVisitorModal');
}

function saveVisitorChanges() {
  closeAllModals();
  showToast('Visitor account updated successfully.', 'success');
}

// Delete Visitor Handler
function confirmDeleteVisitor(name) {
  if (confirm(`Are you sure you want to delete visitor "${name}" and archive their history?`)) {
    showToast(`Visitor "${name}" deleted.`, 'danger');
  }
}

// Table Search & Filtering Logic
function initTableSearchAndFilters() {
  const searchInput = document.getElementById('tableSearchInput');
  const tabPills = document.querySelectorAll('.tab-pill[data-filter]');

  if (searchInput) {
    searchInput.addEventListener('input', (e) => {
      const query = e.target.value.toLowerCase();
      filterTableRows(query, getActiveFilter());
    });
  }

  tabPills.forEach(pill => {
    pill.addEventListener('click', () => {
      tabPills.forEach(p => p.classList.remove('active'));
      pill.classList.add('active');

      const filterValue = pill.getAttribute('data-filter');
      const searchQuery = searchInput ? searchInput.value.toLowerCase() : '';
      filterTableRows(searchQuery, filterValue);
    });
  });
}

function getActiveFilter() {
  const activePill = document.querySelector('.tab-pill.active[data-filter]');
  return activePill ? activePill.getAttribute('data-filter') : 'all';
}

function filterTableRows(searchQuery, filterStatus) {
  const tableRows = document.querySelectorAll('.data-table tbody tr[data-status]');

  tableRows.forEach(row => {
    const rowStatus = row.getAttribute('data-status');
    const textContent = row.textContent.toLowerCase();

    const matchesSearch = !searchQuery || textContent.includes(searchQuery);
    const matchesFilter = filterStatus === 'all' || rowStatus === filterStatus;

    if (matchesSearch && matchesFilter) {
      row.style.display = '';
    } else {
      row.style.display = 'none';
    }
  });
}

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
