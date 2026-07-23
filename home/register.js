// register.js
(function () {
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
    const current = window.location.pathname.split('/').pop() || 'register.html';
    document.querySelectorAll('.menu li').forEach(li => {
      if (pageMap[keyOf(li)] === current) li.classList.add('active'); else li.classList.remove('active');
    });

    const form = document.getElementById('register-form');
    const status = document.getElementById('register-status');
    form && form.addEventListener('submit', (ev) => {
      ev.preventDefault();
      const role = document.getElementById('role').value;
      const name = document.getElementById('reg-name').value.trim();
      const email = document.getElementById('reg-email').value.trim();
      const phone = document.getElementById('reg-phone').value.trim();
      const password = document.getElementById('reg-password').value;
      const users = JSON.parse(localStorage.getItem('pp_users') || '[]');
      if (users.find(u => u.email === email)) {
        status.textContent = 'Email already registered';
        status.style.color = 'var(--danger)';
        return;
      }
      users.push({ role, name, email, phone, password });
      localStorage.setItem('pp_users', JSON.stringify(users));
      status.textContent = 'Registration successful — redirecting to login...';
      status.style.color = '';
      setTimeout(() => location.href = 'login.html', 900);
    });

    // prefill role if query param present
    const params = new URLSearchParams(location.search);
    const role = params.get('role');
    if (role) {
      const sel = document.getElementById('role');
      if (sel) sel.value = role;
    }
  });
})();
