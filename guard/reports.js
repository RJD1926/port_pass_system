// reports.js - Reports page logic with self-contained sidebar behavior
const API_GET_REPORTS = 'getReports.php'; // backend endpoint
const ROWS_PER_PAGE = 10;

// Sidebar mapping and behavior (self-contained like Help page)
(function () {
  const pageMap = {
    "dashboard": "dashboard1.html",
    "pass requests": "pass_requests.html",
    "guards": "guards.html",
    "reports": "reports.html",
    "help": "help.html"
  };

  // Click handler for sidebar items
  document.addEventListener('click', (e) => {
    const li = e.target.closest('.sidebar ul li');
    if (!li) return;
    // prevent default navigation if any
    e.preventDefault();

    // set active class
    document.querySelectorAll('.sidebar ul li').forEach(x => x.classList.remove('active'));
    li.classList.add('active');

    const key = li.textContent.trim().toLowerCase();
    if (pageMap[key]) {
      const current = window.location.pathname.split('/').pop();
      if (current !== pageMap[key]) {
        window.location.href = pageMap[key];
      }
    }
  });

  // On load: set active based on current file, default to dashboard
  document.addEventListener('DOMContentLoaded', () => {
    const currentFile = window.location.pathname.split('/').pop() || 'dashboard1.html';
    let matched = false;
    document.querySelectorAll('.sidebar ul li').forEach(li => {
      const key = li.textContent.trim().toLowerCase();
      if (pageMap[key] === currentFile) {
        li.classList.add('active');
        matched = true;
      } else {
        li.classList.remove('active');
      }
    });
    if (!matched) {
      const dash = Array.from(document.querySelectorAll('.sidebar ul li'))
        .find(li => li.textContent.trim().toLowerCase() === 'dashboard');
      if (dash) dash.classList.add('active');
    }
  });
})();

// Reports page logic
const fromDateEl = document.getElementById('from-date');
const toDateEl = document.getElementById('to-date');
const statusFilterEl = document.getElementById('status-filter');
const applyBtn = document.getElementById('apply-filters');
const exportBtn = document.getElementById('export-csv');

const totalPassesEl = document.getElementById('total-passes');
const totalApprovedEl = document.getElementById('total-approved');
const totalPendingEl = document.getElementById('total-pending');
const totalDeniedEl = document.getElementById('total-denied');

const tableBody = document.querySelector('#report-table tbody');
const prevBtn = document.getElementById('prev-page');
const nextBtn = document.getElementById('next-page');
const pageButtonsEl = document.getElementById('page-buttons');

let reports = [];
let filtered = [];
let currentPage = 1;

async function fetchReports() {
  try {
    const res = await fetch(API_GET_REPORTS);
    reports = await res.json();
    applyFilters();
  } catch (err) {
    console.error('Failed to fetch reports', err);
    tableBody.innerHTML = '<tr><td colspan="6">Failed to load reports.</td></tr>';
  }
}

function applyFilters() {
  const from = fromDateEl.value ? new Date(fromDateEl.value) : null;
  const to = toDateEl.value ? new Date(toDateEl.value) : null;
  const status = statusFilterEl.value.trim().toLowerCase();

  filtered = reports.filter(r => {
    const rDate = r.date ? new Date(r.date) : null;
    if (from && rDate && rDate < from) return false;
    if (to && rDate && rDate > to) return false;
    if (status && status !== '' && (r.status || '').toLowerCase() !== status.toLowerCase()) return false;
    return true;
  });

  updateSummary();
  renderPage(1);
}

function updateSummary() {
  totalPassesEl.textContent = filtered.length;
  totalApprovedEl.textContent = filtered.filter(r => (r.status || '').toLowerCase() === 'approved').length;
  totalPendingEl.textContent = filtered.filter(r => (r.status || '').toLowerCase() === 'pending').length;
  totalDeniedEl.textContent = filtered.filter(r => (r.status || '').toLowerCase() === 'denied').length;
}

function renderPage(page) {
  currentPage = page;
  const start = (page - 1) * ROWS_PER_PAGE;
  const pageItems = filtered.slice(start, start + ROWS_PER_PAGE);

  tableBody.innerHTML = '';
  if (pageItems.length === 0) {
    tableBody.innerHTML = '<tr><td colspan="6">No records found.</td></tr>';
  } else {
    pageItems.forEach(r => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${escapeHtml(r.name)}</td>
        <td>${escapeHtml(r.purpose || '')}</td>
        <td>${r.date ? new Date(r.date).toLocaleDateString() : ''}</td>
        <td><span class="status ${((r.status||'').toLowerCase())}">${escapeHtml(r.status || '')}</span></td>
        <td>${r.in_time ? new Date(r.in_time).toLocaleString() : '-'}</td>
        <td>${r.out_time ? new Date(r.out_time).toLocaleString() : '-'}</td>
      `;
      tr.addEventListener('click', () => {
        window.location.href = `visitor_detail.html?name=${encodeURIComponent(r.name)}`;
      });
      tableBody.appendChild(tr);
    });
  }

  renderPagination();
}

function renderPagination() {
  const totalPages = Math.max(1, Math.ceil(filtered.length / ROWS_PER_PAGE));
  pageButtonsEl.innerHTML = '';
  for (let p = 1; p <= totalPages; p++) {
    const btn = document.createElement('button');
    btn.textContent = p;
    if (p === currentPage) btn.classList.add('active');
    btn.addEventListener('click', () => renderPage(p));
    pageButtonsEl.appendChild(btn);
  }
  prevBtn.disabled = currentPage <= 1;
  nextBtn.disabled = currentPage >= totalPages;
}

prevBtn.addEventListener('click', () => { if (currentPage > 1) renderPage(currentPage - 1); });
nextBtn.addEventListener('click', () => { const totalPages = Math.max(1, Math.ceil(filtered.length / ROWS_PER_PAGE)); if (currentPage < totalPages) renderPage(currentPage + 1); });

applyBtn.addEventListener('click', applyFilters);

// CSV export
exportBtn.addEventListener('click', () => {
  if (!filtered.length) return alert('No data to export.');
  const headers = ['Name','Purpose','Date','Status','IN Time','OUT Time'];
  const rows = filtered.map(r => [
    r.name,
    r.purpose || '',
    r.date || '',
    r.status || '',
    r.in_time || '',
    r.out_time || ''
  ]);
  const csv = [headers, ...rows].map(r => r.map(cell => `"${String(cell).replace(/"/g,'""')}"`).join(',')).join('\n');
  const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = `portpass_report_${new Date().toISOString().slice(0,10)}.csv`;
  document.body.appendChild(a);
  a.click();
  a.remove();
  URL.revokeObjectURL(url);
});

// helper
function escapeHtml(text) {
  if (!text) return '';
  return String(text).replace(/[&<>"']/g, (m) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
}

// initialize
document.addEventListener('DOMContentLoaded', fetchReports);
