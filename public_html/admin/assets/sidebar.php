<?php
// this file expects auth.php + config.php already required in parent, but can still be reused
?>
<div class="topbar">
  <button id="menuToggle" class="icon-btn">&#9776;</button>
  <div class="topbar-title">Agri-Hawk Admin</div>
  <button id="darkToggle" class="icon-btn" title="Toggle Dark Mode">&#9788;</button>
</div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="brand">Admin Panel</div>
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php">Dashboard</a>
        <a href="cookie_logs.php">Cookie Logs</a>
        <a href="contact_messages.php">Contact Messages</a>
        <a href="demo_requests.php">Demo Requests</a>
        <a href="distributor_applications.php">Distributor Forms</a>
        <a href="logout.php" class="logout-link">Logout</a>
    </nav>
</aside>
