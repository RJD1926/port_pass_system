// Highlight active sidebar item based on current page
function setActiveSidebar() {
  const current = window.location.pathname.split('/').pop().toLowerCase();

  document.querySelectorAll('.sidebar ul li').forEach(li => {
    li.classList.remove('active');
    const text = li.textContent.trim().toLowerCase();

    if ((text === 'dashboard' && current === 'dashboard1.php') ||
        (text === 'profile' && current === 'profile.php') ||
        (text === 'reports' && current === 'reports.php') ||
        (text === 'help' && current === 'help.php')) {
      li.classList.add('active');
    }
  });
}

// Sidebar click navigation mapping
const pageMap = {
  "dashboard": "dashboard1.php",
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
      // Since all files are inside guard folder, direct file name is enough
      window.location.href = pageMap[key];
    }
  });
});

// Initialize sidebar when DOM ready
document.addEventListener('DOMContentLoaded', () => {
  setActiveSidebar();
});
