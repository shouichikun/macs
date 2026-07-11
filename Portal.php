<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['email'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Client Dashboard</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f4f6fc;
    }

    header {
      background-color: white;
      padding: 20px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 1px solid #e6e6e6;
    }

    header h2 {
      margin: 0;
      font-size: 24px;
      font-weight: 700;
      color: #e74c3c;
    }

    header h2 span {
      color: #3498db;
      font-weight: 400;
    }

    .dashboard-container {
      display: flex;
      height: calc(100vh - 72px); /* Adjust for header height */
    }

    .sidebar {
      width: 250px;
      background-color: #253CF2;
      color: #fff;
      padding-top: 40px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .profile {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      margin-bottom: 30px;
    }

    .user-icon {
      font-size: 60px;
      color: #fff;
      margin-bottom: 10px;
    }

    .profile h2 {
      margin: 5px 0;
      font-size: 18px;
    }

    .profile p {
      margin: 0;
      font-size: 14px;
      color: #dfe6f3;
    }

    nav ul {
      list-style: none;
      padding: 0;
      width: 100%;
      margin-top: 30px;
    }

    nav ul li {
      padding: 14px 20px;
      color: white;
      margin: 6px 0;
      cursor: pointer;
      transition: background 0.3s;
      border-radius: 4px;
      text-align: left;
    }

    nav ul li:hover,
    nav ul li.active {
      background-color: #1e2dcf;
    }

    .main-content {
      flex: 1;
      padding: 40px;
      background-color: #f4f6fc;
      overflow-y: auto;
    }

    .panel {
      display: none;
    }

    .panel.active {
      display: block;
    }

    h1 {
      font-weight: 300;
      font-size: 28px;
      color: #333;
    }

    p {
      color: #666;
      font-size: 14px;
    }

    /* Additional styles for the settings form */
    .settings-container {
      max-width: 700px;
      margin: 100px auto;
      background: #fff;
      padding: 30px 40px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }

    .settings-title {
      font-size: 24px;
      font-weight: bold;
      margin-bottom: 30px;
      color: #333;
    }

    .row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 25px;
    }

    .row label {
      flex: 1;
      font-weight: 500;
      color: #555;
    }

    .row input {
      flex: 2;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    .row input[readonly], .row input[disabled] {
      background: #eee;
    }

    .change-btn {
      margin-left: 10px;
      background-color: #3498db;
      color: white;
      border: none;
      padding: 8px 12px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 13px;
    }

    .change-btn:hover {
      background-color: #2980b9;
    }

    .submit-btn {
      display: block;
      margin: 30px auto 0;
      padding: 12px 25px;
      background-color: #2ecc71;
      color: white;
      border: none;
      font-size: 16px;
      border-radius: 8px;
      cursor: pointer;
    }

    .submit-btn:hover {
      background-color: #27ae60;
    }
  </style>
</head>
<body>

<header>
  <h2>MAC'S <span>MEDICAL CLINIC</span></h2>
  <i class="fas fa-user-circle" style="font-size: 28px; color: #6c63ff;"></i>
</header>

<div class="dashboard-container">
  <aside class="sidebar">
    <div class="profile">
      <div class="user-icon">
        <i class="fas fa-user-circle"></i>
      </div>
      <h2><?php echo htmlspecialchars($_SESSION['username']); ?></h2>
      <p><?php echo htmlspecialchars($_SESSION['email']); ?></p>
    </div>
    <nav>
      <ul>
        <li class="active" data-section="settings">My Informations</li>
        <li data-section="appointments">Appointments</li>
        <li data-section="results">My Test Results</li>
        <li data-section="logout">Log Out</li>
      </ul>
    </nav>
  </aside>

  <main class="main-content">
    <div id="settings" class="panel active">
      <!-- Settings content will be loaded via AJAX here -->
    </div>

    <section id="appointments" class="panel">
      <h1>Appointments</h1>
      <p>Here’s a list of your upcoming and past appointments.</p>
    </section>

    <section id="results" class="panel">
      <h1>My Test Results</h1>
      <p>Access your medical test results here.</p>
    </section>

    <section id="logout" class="panel">
      <h1>Log Out</h1>
      <p>You have been logged out. <a href="login.php">Log in again</a>.</p>
    </section>
  </main>
</div>

<script>
  const navItems = document.querySelectorAll('nav ul li');
  const panels = document.querySelectorAll('.panel');

  function loadContent(section) {
    const panel = document.getElementById(section);
    if (panel) {
      fetch(`${section}.php`)
        .then(response => response.text())
        .then(data => {
          panel.innerHTML = data;
        })
        .catch(() => {
          panel.innerHTML = "<p>Failed to load content. Please try again later.</p>";
        });
    }
  }

  navItems.forEach(item => {
    item.addEventListener('click', () => {
      navItems.forEach(i => i.classList.remove('active'));
      item.classList.add('active');

      const target = item.getAttribute('data-section');
      panels.forEach(panel => panel.classList.remove('active'));

      if (target === "settings") {
        loadContent(target);
      } else {
        document.getElementById(target).classList.add('active');
      }
    });
  });

  loadContent('settings');
</script>

</body>
</html>
