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
    const current = window.location.pathname.split('/').pop() || 'about.html';
    document.querySelectorAll('.menu li').forEach(li => {
      const key = li.dataset.key || li.textContent.trim().toLowerCase();
      if (pageMap[key] === current) li.classList.add('active'); else li.classList.remove('active');
    });
  });
})();
