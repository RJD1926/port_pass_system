// Configuration
const API_GET_PASSES = 'getPasses.php'; // PHP endpoint
const ROWS_PER_PAGE = 10;

// Elements
const tbody = document.querySelector('tbody');
// const searchBar = document.querySelector('.search-bar');
// const filterSelect = document.querySelector('.status-filter');
const showingCount = document.getElementById('showing-count');
const pagesContainer = document.querySelector('.pages');
const prevBtn = document.querySelector('.prev');
const nextBtn = document.querySelector('.next');
const searchBar = document.getElementById('passSearch');
const filterTabs = document.querySelectorAll('#passFilterTabs .nav-link');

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
        window.location.href = `visitor_detail.php?name=${encodeURIComponent(pass.name)}`;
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
// function applyFilterAndPagination() {
//   const searchText = (searchBar.value || '').toLowerCase();
//   const filterValue = (filterSelect.value || '').toLowerCase();

//   filteredIndexes = allRows.map((row, idx) => {
//     const name = (row.cells[0].textContent || '').toLowerCase();
//     const status = (row.cells[3].textContent || '').toLowerCase();

//     const matchesSearch = name.includes(searchText);
//     const matchesFilter = filterValue === 'filter cleared passes' || status.includes(filterValue);

//     return (matchesSearch && matchesFilter) ? idx : -1;
//   }).filter(i => i !== -1);

//   renderPage(1);
// }

// 🔹 Elements


// 🔹 Handle filter clicks
filterTabs.forEach(tab => {
  tab.addEventListener('click', (e) => {
    e.preventDefault();
    const url = new URL(window.location.href);
    const filter = tab.getAttribute('href').split('=')[1]; // get filter value
    url.searchParams.set('filter', filter);
    url.searchParams.set('search', searchBar.value); // preserve search text
    window.location.href = url.toString();
  });
});

// 🔹 Instant search (trigger on typing)
searchBar?.addEventListener('input', () => {
  const url = new URL(window.location.href);
  url.searchParams.set('search', searchBar.value);
  const currentFilter = url.searchParams.get('filter') || 'all';
  url.searchParams.set('filter', currentFilter);
  window.location.href = url.toString();
});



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


function renderPage(page) {
  currentPage = page;
  const start = (page - 1) * ROWS_PER_PAGE;
  const end = start + ROWS_PER_PAGE;
  tbody.innerHTML = '';

  const pageIndexes = filteredIndexes.slice(start, end);
  pageIndexes.forEach(i => tbody.appendChild(allRows[i]));

  // Show count
  showingCount.textContent = `${pageIndexes.length} of ${filteredIndexes.length}`;

  // Only call renderPagination here
  const totalPages = Math.max(1, Math.ceil(filteredIndexes.length / ROWS_PER_PAGE));
  renderPagination(totalPages, page);
}

function renderPagination(totalPages, currentPage) {
  pagesContainer.innerHTML = '';

  // Info text
  const info = document.createElement('span');
  info.className = 'pagination-info';
  info.textContent = `Page ${currentPage} of ${totalPages}`;
  pagesContainer.appendChild(info);

  // Prev button
  const prev = document.createElement('button');
  prev.className = 'page-arrow';
  prev.textContent = '←';
  prev.disabled = currentPage === 1;
  prev.addEventListener('click', () => renderPage(currentPage - 1));
  pagesContainer.appendChild(prev);

  // Sliding window of max 3 pages
  let start = Math.max(1, currentPage - 1);
  let end = Math.min(totalPages, start + 2);

  if (end - start < 2) {
    start = Math.max(1, end - 2);
  }

  for (let p = start; p <= end; p++) {
    const btn = document.createElement('button');
    btn.className = 'page-btn' + (p === currentPage ? ' active' : '');
    btn.textContent = p;
    btn.addEventListener('click', () => renderPage(p));
    pagesContainer.appendChild(btn);
  }

  // Next button
  const next = document.createElement('button');
  next.className = 'page-arrow';
  next.textContent = '→';
  next.disabled = currentPage === totalPages;
  next.addEventListener('click', () => renderPage(currentPage + 1));
  pagesContainer.appendChild(next);
}

