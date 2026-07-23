// help.js

// Sidebar active mapping and navigation
(function () {
  const pageMap = {
    "dashboard": "dashboard1.html",
    "pass requests": "pass_requests.html",
    "guards": "guards.html",
    "reports": "reports.html",
    "help": "help.html"
  };

  document.querySelectorAll('.sidebar ul li').forEach(item => {
    item.addEventListener('click', () => {
      document.querySelectorAll('.sidebar ul li').forEach(li => li.classList.remove('active'));
      item.classList.add('active');
      const key = item.textContent.trim().toLowerCase();
      if (pageMap[key]) window.location.href = pageMap[key];
    });
  });

  // set active based on current file
  const current = window.location.pathname.split('/').pop();
  let matched = false;
  document.querySelectorAll('.sidebar ul li').forEach(li => {
    const key = li.textContent.trim().toLowerCase();
    if (pageMap[key] === current) {
      li.classList.add('active');
      matched = true;
    }
  });
  if (!matched) {
    const dash = Array.from(document.querySelectorAll('.sidebar ul li'))
      .find(li => li.textContent.trim().toLowerCase() === 'dashboard');
    if (dash) dash.classList.add('active');
  }
})();

// Accordion behavior for FAQs
(function () {
  const faqList = document.getElementById('faq-list');
  if (!faqList) return;

  faqList.addEventListener('click', (e) => {
    const toggle = e.target.closest('.accordion-toggle');
    if (!toggle) return;
    const item = toggle.parentElement;
    const body = item.querySelector('.accordion-body');

    // collapse other items (optional)
    faqList.querySelectorAll('.accordion-toggle').forEach(t => {
      if (t !== toggle) {
        t.classList.remove('active');
        const b = t.parentElement.querySelector('.accordion-body');
        if (b) b.style.display = 'none';
      }
    });

    const isActive = toggle.classList.toggle('active');
    body.style.display = isActive ? 'block' : 'none';
  });
})();

// FAQ search filter
(function () {
  const searchInput = document.getElementById('faq-search');
  const faqItems = Array.from(document.querySelectorAll('#faq-list .accordion-item'));

  if (!searchInput) return;
  searchInput.addEventListener('input', () => {
    const q = searchInput.value.trim().toLowerCase();
    faqItems.forEach(item => {
      const title = item.querySelector('.accordion-toggle').textContent.toLowerCase();
      const body = item.querySelector('.accordion-body').textContent.toLowerCase();
      const match = title.includes(q) || body.includes(q);
      item.style.display = match ? '' : 'none';
    });
  });
})();

// Support form handling (client-side validation + example POST)
(function () {
  const form = document.getElementById('support-form');
  const statusEl = document.getElementById('form-status');
  const clearBtn = document.getElementById('clear-form');

  if (!form) return;

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    statusEl.textContent = '';

    const formData = new FormData(form);
    const payload = {
      name: formData.get('name') || '',
      email: formData.get('email') || '',
      subject: formData.get('subject') || '',
      message: formData.get('message') || ''
    };

    // basic validation
    if (!payload.name || !payload.email || !payload.subject || !payload.message) {
      statusEl.textContent = 'Please fill in all fields.';
      return;
    }

    // show sending state
    statusEl.textContent = 'Sending message...';

    try {
      // Example endpoint: contactSupport.php (create on server to accept POST JSON)
      const res = await fetch('contactSupport.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });

      const data = await res.json();
      if (data && data.success) {
        statusEl.textContent = 'Message sent. Our support team will contact you soon.';
        form.reset();
      } else {
        statusEl.textContent = data && data.error ? data.error : 'Failed to send message.';
      }
    } catch (err) {
      console.error(err);
      statusEl.textContent = 'Network error. Please try again later.';
    }
  });

  clearBtn.addEventListener('click', () => {
    form.reset();
    statusEl.textContent = '';
  });
})();
