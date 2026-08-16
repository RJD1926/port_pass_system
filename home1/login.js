// login.js
(function () {
  // Sidebar mapping and active state
  const pageMap = {
    "home": "index.html",
    "about": "about.html",
    "help": "help.html",
    "login": "login.html",
    "register": "register.html"
  };

  function keyOf(li) { return (li.dataset.key || li.textContent || '').trim().toLowerCase(); }

  document.addEventListener('click', (e) => {
    const li = e.target.closest('.menu li');
    if (!li) return;
    document.querySelectorAll('.menu li').forEach(x => x.classList.remove('active'));
    li.classList.add('active');
    const key = keyOf(li);
    if (pageMap[key]) {
      const current = window.location.pathname.split('/').pop();
      if (current !== pageMap[key]) window.location.href = pageMap[key];
    }
  });

  document.addEventListener('DOMContentLoaded', () => {
    const current = window.location.pathname.split('/').pop() || 'login.html';
    document.querySelectorAll('.menu li').forEach(li => {
      if (pageMap[keyOf(li)] === current) li.classList.add('active'); else li.classList.remove('active');
    });

    // Demo auth using localStorage
    const form = document.getElementById('login-form');
    const status = document.getElementById('login-status');
    form && form.addEventListener('submit', (ev) => {
      ev.preventDefault();
      const username = document.getElementById('login-username').value.trim();
      const password = document.getElementById('login-password').value;
      const users = JSON.parse(localStorage.getItem('pp_users') || '[]');
      const user = users.find(u => (u.email === username || u.name === username) && u.password === password);
      if (!user) {
        status.textContent = 'Invalid credentials';
        status.style.color = 'var(--danger)';
        return;
      }
      localStorage.setItem('pp_session', JSON.stringify({ email: user.email, name: user.name, role: user.role }));
      status.textContent = 'Login successful — redirecting...';
      status.style.color = '';
      setTimeout(() => location.href = 'index.html', 700);
    });
  });
})();
