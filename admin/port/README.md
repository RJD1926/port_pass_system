# ⚓ PortPass Admin Portal Frontend (PPMS)

A modern, high-end **Port Pass Management System (PPMS)** Admin Portal Frontend built with **HTML5, SCSS, compiled CSS3, and JavaScript**, strictly matching the visual layout, color grade, and official **PortPass** emblem logo branding.

![PortPass Emblem](assets/logo.svg)

---

## 🌟 Key Features

- **Security Control Center Dashboard**: Welcome banner, 4 vibrant statistics cards (*Total Visitors: 3,822*, *Pending Requests: 4,339*, *Approved Passes: 3,355*, *Active Guards: 4,275*), recent pass requests table, and modal forms.
- **Pending Approval Queue**: Interactive table with Approve (date range pickers) and Reject with reason modals (supporting re-applications like `PASS-101-1`).
- **Master Pass Registry**: Log of all passes (*Approved*, *Used*, *Rejected*, *Expired*) with gate Check-In / Check-Out timestamps.
- **Visitor Directory**: Directory with tools to edit visitor details, delete records, and inspect pass request history.
- **Admin Profile & Settings**: Security clearance badge and password update controls.
- **Split Glassmorphic Login Page**: Ocean gradient hero backdrop with a frosted white glass card and role selector pills (*Admin*, *Visitor*, *Guard*).
- **Public Landing Page**: Modern landing page with hero introduction, feature grid, and dark navy footer.

---

## 📁 Repository Structure

```
port/
├── assets/
│   └── logo.svg                # Official PortPass Vector Shield Logo
├── scss/                       # SCSS Source Modules
│   ├── _variables.scss         # Design tokens & color grade
│   ├── _mixins.scss            # Mixins (glassmorphism, flex helpers)
│   ├── _layout.scss            # Sidebar, topbar, responsive rules
│   ├── _components.scss        # Stat cards, welcome banner, buttons, badges
│   ├── _tables.scss            # Glassmorphism data tables
│   ├── _modals.scss            # Modal dialogs & inputs
│   └── style.scss              # SCSS master entry
├── css/
│   └── style.css               # Compiled production CSS
├── js/
│   └── main.js                 # UI controller (modals, search, status filters)
├── admin/
│   ├── dashboard.html          # Admin Dashboard
│   ├── pending_requests.html   # Pending Approval Queue
│   ├── passes.html             # Master Pass Registry
│   ├── visitors.html           # Visitor Directory & History
│   └── profile.html            # Admin Profile
├── login.html                  # Split Glassmorphic Login Page
└── index.html                  # Public Landing Page
```

---

## 🚀 How to Run Locally

Open any of the `.html` files in your browser of choice:
- **Landing Page**: `index.html`
- **Login Page**: `login.html`
- **Admin Dashboard**: `admin/dashboard.html`

---

## 📤 Push to GitHub Commands

To upload this repository to GitHub (`https://github.com/RJD1926/port_Admin_portal_--fornted-`):

```bash
git init
git add .
git commit -m "Initial commit: PortPass Admin Portal Frontend HTML, SCSS, CSS, JS and Logo Assets"
git branch -M main
git remote add origin https://github.com/RJD1926/port_Admin_portal_--fornted-.git
git push -u origin main
```
