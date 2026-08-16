// Sidebar mapping and active state (self-contained)
(function () {
  const pageMap = {
    "dashboard": "index.html",
    "pass requests": "dashboard1.html",
    "guards": "guards.html",
    "reports": "reports.html",
    "help": "help_main.html",
    "about": "about.html"
  };

  document.addEventListener('click', (e) => {
    const li = e.target.closest('.menu li');
    if (!li) return;
    const key = li.dataset.key || li.textContent.trim().toLowerCase();
    document.querySelectorAll('.menu li').forEach(x => x.classList.remove('active'));
    li.classList.add('active');
    if (pageMap[key]) {
      const current = window.location.pathname.split('/').pop();
      if (current !== pageMap[key]) window.location.href = pageMap[key];
    }
  });

  document.addEventListener('DOMContentLoaded', () => {
    const current = window.location.pathname.split('/').pop() || 'index.html';
    let matched = false;
    document.querySelectorAll('.menu li').forEach(li => {
      const key = li.dataset.key || li.textContent.trim().toLowerCase();
      if (pageMap[key] === current) { li.classList.add('active'); matched = true; }
      else li.classList.remove('active');
    });
    if (!matched) document.querySelector('.menu li[data-key="dashboard"]').classList.add('active');

    // Demo stats (replace with real fetch)
    document.getElementById('stat-total').textContent = '12';
    document.getElementById('stat-in').textContent = '4';
    document.getElementById('stat-out').textContent = '3';
  });
})();
