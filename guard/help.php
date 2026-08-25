<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Help - PPMS</title>
  <link rel="stylesheet" href="help.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
</head>
<body>
  <div class="container">
     <?php include("sidebar.php"); ?>
    <!-- <aside class="sidebar">
      <div><img src="../images/logo.png" alt="PortPass Logo" class="logo"></div>
      <ul>
        <li><i class="fas fa-home"></i> Dashboard</li>
        <li><i class="fas fa-id-card"></i> Pass Requests</li>
        <li><i class="fas fa-user-shield"></i> Guards</li>
        <li><i class="fas fa-chart-bar"></i> Reports</li>
        <li><i class="fas fa-question-circle"></i> Help</li>
      </ul>
      <button class="signout"><i class="fas fa-sign-out-alt"></i> Sign Out</button>
    </aside> -->

    <main class="content">
      <header class="page-header">
        <div>
          <h1>Help & Support</h1>
          <p>Find answers, guides, and contact support for PortPass.</p>
        </div>
        <div class="filters">
          <input id="faq-search" type="text" placeholder="Search help topics..." class="search-bar">
        </div>
      </header>

      <section class="help-section">
        <div class="help-grid">
          <div class="card faq-card">
            <h2>Frequently Asked Questions</h2>
            <div id="faq-list" class="accordion">
              <div class="accordion-item">
                <button class="accordion-toggle">How do I approve a pass?</button>
                <div class="accordion-body">Open the pass request, click the approve icon or use the Approve action in the row actions. Approved passes will show a green status.</div>
              </div>
              <div class="accordion-item">
                <button class="accordion-toggle">How do I mark IN/OUT time?</button>
                <div class="accordion-body">Open the visitor detail page and use the "Mark IN Time" and "Mark OUT Time" buttons. Times are saved to the database.</div>
              </div>
              <div class="accordion-item">
                <button class="accordion-toggle">How do I search and filter passes?</button>
                <div class="accordion-body">Use the search box and status filter on the dashboard. The table updates instantly to match your query.</div>
              </div>
              <div class="accordion-item">
                <button class="accordion-toggle">How do I export data?</button>
                <div class="accordion-body">Export functionality is not enabled by default. Contact your administrator to enable exports or to provide CSV/Excel reports.</div>
              </div>
            </div>
          </div>

          <div class="card contact-card">
            <h2>Contact Support</h2>
            <p>If you need help that isn't covered in the FAQs, send a message to our support team.</p>

            <form id="support-form" class="support-form" autocomplete="off">
              <label for="name">Your name</label>
              <input id="name" name="name" type="text" required>

              <label for="email">Email</label>
              <input id="email" name="email" type="email" required>

              <label for="subject">Subject</label>
              <input id="subject" name="subject" type="text" required>

              <label for="message">Message</label>
              <textarea id="message" name="message" rows="5" required></textarea>

              <div class="form-actions">
                <button type="submit" class="btn btn-primary">Send Message</button>
                <button type="button" id="clear-form" class="btn btn-secondary">Clear</button>
              </div>

              <div id="form-status" class="form-status" aria-live="polite"></div>
            </form>

            <div class="support-info">
              <p><strong>Phone</strong>: +91 98765 43210</p>
              <p><strong>Email</strong>: support@portpass.example</p>
              <p><strong>Working hours</strong>: Mon–Fri, 09:00–18:00 IST</p>
            </div>
          </div>
        </div>

        <div class="card guides-card">
          <h2>Quick Guides</h2>
          <ul class="guides-list">
            <li><strong>Getting started</strong> — How to approve passes and manage guards.</li>
            <li><strong>Visitor details</strong> — Where to find ID proof, contact and IN/OUT times.</li>
            <li><strong>Reports</strong> — How to view daily and monthly pass reports.</li>
          </ul>
        </div>
      </section>
    </main>
  </div>

  <script src="help.js"></script>
</body>
</html>
