// Configuration
const API_GET_PASSES = 'getPasses.php'; // PHP endpoint
const ROWS_PER_PAGE = 8;

// Elements
const tbody = document.querySelector('tbody');
const searchBar = document.querySelector('.search-bar');
const filterSelect = document.querySelector('.status-filter');
const showingCount = document.getElementById('showing-count');
const pagesContainer = document.querySelector('.pages');
const prevBtn = document.querySelector('.prev');
const nextBtn = document.querySelector('.next');

let allRows = []; // will hold DOM rows
let currentPage = 1;
let filteredIndexes = []; // indexes of rows that match filter/search

// Fetch passes from backend and render table
async function loadPasses() {
  try {
    const res = await fetch(API_GET_PASSES);
    const data = await res.json();

    // Clear table
    tbody.innerHTML = '';
    allRows = [];

    data.forEach(pass => {
      const tr = document.createElement('tr');

      const tdName = document.createElement('td');
      tdName.textContent = pass.name || '';
      tr.appendChild(tdName);

      const tdDuration = document.createElement('td');
      tdDuration.textContent = pass.duration || '';
      tr.appendChild(tdDuration);

      const tdDate = document.createElement('td');
      tdDate.textContent = pass.date ? (new Date(pass.date)).toLocaleDateString() : '';
      tr.appendChild(tdDate);

      const tdStatus = document.createElement('td');
      const spanStatus = document.createElement('span');
      const statusText = (pass.status || '').toLowerCase();
      spanStatus.className = `status ${statusText}`;
      spanStatus.textContent = pass.status || '';
      tdStatus.appendChild(spanStatus);
      tr.appendChild(tdStatus);

      const tdActions = document.createElement('td');
      tdActions.innerHTML = `
        <i class="fas fa-edit action edit" title="Edit"></i>
        <i class="fas fa-check action approve" title="Approve"></i>
        <i class="fas fa-trash action delete" title="Delete"></i>
      `;
      tr.appendChild(tdActions);

      // Click row -> open detail page
      tr.addEventListener('click', (e) => {
        // ignore clicks on action icons
        if (e.target.closest('.action')) return;
        window.location.href = `visitor_detail.html?name=${encodeURIComponent(pass.name)}`;
      });

      allRows.push(tr);
      tbody.appendChild(tr);
    });

    applyFilterAndPagination();
  } catch (err) {
    console.error('Error loading passes:', err);
    tbody.innerHTML = '<tr><td colspan="5">Failed to load data.</td></tr>';
  }
}

// Filter logic
function applyFilterAndPagination() {
  const searchText = (searchBar.value || '').toLowerCase();
  const filterValue = (filterSelect.value || '').toLowerCase();

  filteredIndexes = allRows.map((row, idx) => {
    const name = (row.cells[0].textContent || '').toLowerCase();
    const status = (row.cells[3].textContent || '').toLowerCase();

    const matchesSearch = name.includes(searchText);
    const matchesFilter = filterValue === 'filter cleared passes' || status.includes(filterValue);

    return (matchesSearch && matchesFilter) ? idx : -1;
  }).filter(i => i !== -1);

  renderPage(1);
}

// Render a specific page
function renderPage(page) {
  currentPage = page;
  const start = (page - 1) * ROWS_PER_PAGE;
  const end = start + ROWS_PER_PAGE;
  tbody.innerHTML = '';

  const pageIndexes = filteredIndexes.slice(start, end);
  pageIndexes.forEach(i => tbody.appendChild(allRows[i]));

  showingCount.textContent = filteredIndexes.length;

  // build page buttons
  const totalPages = Math.max(1, Math.ceil(filteredIndexes.length / ROWS_PER_PAGE));
  pagesContainer.innerHTML = '';
  for (let p = 1; p <= totalPages; p++) {
    const btn = document.createElement('button');
    btn.className = 'page' + (p === page ? ' active' : '');
    btn.textContent = p;
    btn.addEventListener('click', () => renderPage(p));
    pagesContainer.appendChild(btn);
  }

  // prev/next enable
  prevBtn.disabled = page <= 1;
  nextBtn.disabled = page >= totalPages;
}

// Prev/Next handlers
prevBtn.addEventListener('click', () => {
  if (currentPage > 1) renderPage(currentPage - 1);
});
nextBtn.addEventListener('click', () => {
  const totalPages = Math.max(1, Math.ceil(filteredIndexes.length / ROWS_PER_PAGE));
  if (currentPage < totalPages) renderPage(currentPage + 1);
});

// Event listeners
searchBar.addEventListener('input', () => applyFilterAndPagination());
filterSelect.addEventListener('change', () => applyFilterAndPagination());

// Auto highlight sidebar active item based on current file
function setActiveSidebar() {
  const current = window.location.pathname.split('/').pop().toLowerCase();

  document.querySelectorAll('.sidebar ul li').forEach(li => {
    li.classList.remove('active');
    const text = li.textContent.trim().toLowerCase();

    if ((text === 'dashboard' && current === 'dashboard1.php') ||
        (text === 'pass requests' && current === 'pass_requests.php') ||
        (text === 'profile' && current === 'profile.php') ||
        (text === 'reports' && current === 'reports.php') ||
        (text === 'help' && current === 'help.php')) {
      li.classList.add('active');
    }
  });

  // default to Dashboard if none active
  if (!document.querySelector('.sidebar ul li.active')) {
    const dash = Array.from(document.querySelectorAll('.sidebar ul li'))
      .find(li => li.textContent.trim().toLowerCase() === 'dashboard');
    if (dash) dash.classList.add('active');
  }

  // sidebar click navigation mapping
  const pageMap = {
    "dashboard": "dashboard1.php",
    "pass requests": "pass_requests.php",
    "profile": "profile.php",
    "reports": "reports.php",
    "help": "help.php"
  };

  document.querySelectorAll('.sidebar ul li').forEach(item => {
    item.addEventListener('click', () => {
      document.querySelectorAll('.sidebar ul li').forEach(li => li.classList.remove('active'));
      item.classList.add('active');
      const key = item.textContent.trim().toLowerCase();
      if (pageMap[key]) {
        // All files are inside guard folder
        window.location.href = pageMap[key];
      }
    });
  });
}

// Initialize
document.addEventListener('DOMContentLoaded', () => {
  setActiveSidebar();
  loadPasses();
});
