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

function triggerApprovePass(passId, visitorName, passCode) {
  currentSelectedPassId = passId;
  const nameEl = document.getElementById('approveVisitorName');
  const codeEl = document.getElementById('approvePassCode');

  if (nameEl) nameEl.textContent = visitorName;
  if (codeEl) codeEl.textContent = passCode;

  // Pre-fill dates (Today to +7 Days)
  const today = new Date().toISOString().split('T')[0];
  const nextWeek = new Date(Date.now() + 7 * 24 * 60 * 60 * 1000).toISOString().split('T')[0];

  const validFromInput = document.getElementById('approveValidFrom');
  const validToInput = document.getElementById('approveValidTo');
  if (validFromInput) validFromInput.value = today;
  if (validToInput) validToInput.value = nextWeek;

  openModal('approvePassModal');
}

function confirmApprovePass() {
  const validFrom = document.getElementById('approveValidFrom')?.value;
  const validTo = document.getElementById('approveValidTo')?.value;

  if (!validFrom || !validTo) {
    showToast('Please select valid start and expiry dates.', 'danger');
    return;
  }

  // Find row in table and update status
  if (currentSelectedPassId) {
    const row = document.getElementById(`request-row-${currentSelectedPassId}`);
    if (row) {
      const statusBadge = row.querySelector('.badge');
      if (statusBadge) {
        statusBadge.className = 'badge status-approved';
        statusBadge.innerHTML = '<span class="badge-dot"></span> Approved';
      }
      const actionsCell = row.querySelector('.action-btns');
      if (actionsCell) {
        actionsCell.innerHTML = `
          <button class="icon-action-btn view-btn" title="View Pass Details" onclick="viewPassDetails('${currentSelectedPassId}')">
            <i class="fa-regular fa-eye"></i>
          </button>
        `;
      }
    }
  }

  closeAllModals();
  showToast(`Pass request approved successfully! Validity set: ${validFrom} to ${validTo}`, 'success');
}

// Pass Actions: Reject Modal Launcher
function triggerRejectPass(passId, visitorName, passCode) {
  currentSelectedPassId = passId;
  const nameEl = document.getElementById('rejectVisitorName');
  const codeEl = document.getElementById('rejectPassCode');

  if (nameEl) nameEl.textContent = visitorName;
  if (codeEl) codeEl.textContent = passCode;

  const reasonInput = document.getElementById('rejectReasonInput');
  if (reasonInput) reasonInput.value = '';

  openModal('rejectPassModal');
}

function confirmRejectPass() {
  const reasonInput = document.getElementById('rejectReasonInput');
  const reason = reasonInput ? reasonInput.value.trim() : '';

  if (!reason) {
    showToast('Please enter a rejection reason for the visitor.', 'danger');
    return;
  }

  if (currentSelectedPassId) {
    const row = document.getElementById(`request-row-${currentSelectedPassId}`);
    if (row) {
      const statusBadge = row.querySelector('.badge');
      if (statusBadge) {
        statusBadge.className = 'badge status-rejected';
        statusBadge.innerHTML = '<span class="badge-dot"></span> Rejected';
      }
      const actionsCell = row.querySelector('.action-btns');
      if (actionsCell) {
        actionsCell.innerHTML = `
          <button class="icon-action-btn view-btn" title="View Rejection Reason" onclick="viewPassDetails('${currentSelectedPassId}')">
            <i class="fa-regular fa-eye"></i>
          </button>
        `;
      }
    }
  }

  closeAllModals();
  showToast(`Pass request rejected. Visitor notified to re-apply if needed.`, 'info');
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
