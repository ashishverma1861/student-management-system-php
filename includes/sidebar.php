<?php
$cp  = basename($_SERVER['PHP_SELF'], '.php');
$cd  = basename(dirname($_SERVER['PHP_SELF']));
function navA(string $page, string $dir = ''): string {
    global $cp, $cd;
    return ($dir ? $cd === $dir : $cp === $page) ? 'active' : '';
}
?>
<nav id="sidebar" class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-icon"><i class="fa-solid fa-graduation-cap"></i></div>
    <div class="brand-text">
      <span class="brand-name">Student<span class="brand-accent">MS</span></span>
      <span class="brand-sub">Management System</span>
    </div>
  </div>
  <div class="sidebar-profile">
    <div class="profile-avatar"><i class="fa-solid fa-user-shield"></i></div>
    <div class="profile-info">
      <span class="profile-name"><?= e(adminName()) ?></span>
      <span class="profile-role">Administrator</span>
    </div>
  </div>
  <hr class="sidebar-divider">
  <ul class="sidebar-nav">
    <li class="nav-section-label">Main</li>
    <li><a href="<?= BASE_URL ?>dashboard.php" class="nav-link-sidebar <?= navA('dashboard') ?>">
      <i class="fa-solid fa-gauge-high"></i><span>Dashboard</span></a></li>
    <li class="nav-section-label">Students</li>
    <li><a href="<?= BASE_URL ?>students/view.php" class="nav-link-sidebar <?= navA('view','students') ?>">
      <i class="fa-solid fa-users"></i><span>All Students</span></a></li>
    <li><a href="<?= BASE_URL ?>students/add.php" class="nav-link-sidebar <?= navA('add','students') ?>">
      <i class="fa-solid fa-user-plus"></i><span>Add Student</span></a></li>
    <li class="nav-section-label">Account</li>
    <li><a href="<?= BASE_URL ?>logout.php" class="nav-link-sidebar text-danger-soft"
       onclick="return confirm('Logout?')">
      <i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a></li>
  </ul>
  <div class="sidebar-footer">
    <span><i class="fa-solid fa-circle text-success me-1" style="font-size:.5rem"></i>Online</span>
    <span><?= date('d M Y') ?></span>
  </div>
</nav>
<div id="sidebarOverlay" class="sidebar-overlay" onclick="toggleSidebar()"></div>
