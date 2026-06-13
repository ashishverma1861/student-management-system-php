<?php
/**
 * Login Page  —  index.php
 */
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    session_start();
}
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';

// Already logged in → dashboard
if (isLoggedIn()) { redirect(BASE_URL . 'dashboard.php'); }

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = trim($_POST['password'] ?? '');
    if (!$user || !$pass) {
        $error = 'Please enter both username and password.';
    } elseif (attemptLogin($user, $pass)) {
        redirect(BASE_URL . 'dashboard.php');
    } else {
        $error = 'Invalid credentials. Please try again.';
    }
}
if (isset($_GET['logout']))   $success = 'You have been logged out successfully.';
if (isset($_GET['timeout']))  $error   = 'Your session expired. Please log in again.';
if (isset($_GET['redirect'])) $error   = 'Please log in to access the dashboard.';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Login — Student Record Management System</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700;800&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<div class="login-page">
  <div class="login-card">
    <div class="login-logo"><i class="fa-solid fa-graduation-cap"></i></div>
    <h1 class="login-title">Student Record MS</h1>
    <p class="login-subtitle">Sign in to your admin account</p>

    <?php if ($error): ?>
      <div class="alert alert-danger mb-3"><i class="fa-solid fa-circle-xmark"></i><?= e($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
      <div class="alert alert-success mb-3"><i class="fa-solid fa-circle-check"></i><?= e($success) ?></div>
    <?php endif; ?>

    <form method="POST" novalidate>
      <div class="mb-3">
        <label class="form-label"><i class="fa-solid fa-user me-1"></i>Username</label>
        <input type="text" name="username" class="form-control"
               placeholder="Enter username" value="<?= e($_POST['username'] ?? '') ?>"
               required autocomplete="username">
      </div>
      <div class="mb-3">
        <label class="form-label"><i class="fa-solid fa-lock me-1"></i>Password</label>
        <div class="position-relative">
          <input type="password" name="password" id="pwdField" class="form-control"
                 placeholder="Enter password" required autocomplete="current-password"
                 style="padding-right:2.75rem">
          <button type="button" onclick="togglePwd()" style="position:absolute;right:.75rem;top:50%;
            transform:translateY(-50%);background:none;border:none;color:rgba(255,255,255,.4);cursor:pointer">
            <i class="fa-solid fa-eye" id="pwdIco"></i>
          </button>
        </div>
      </div>
      <button type="submit" class="btn-login">
        <i class="fa-solid fa-right-to-bracket me-2"></i>Sign In
      </button>
    </form>
    <div class="login-hint">
      <i class="fa-solid fa-circle-info me-1" style="color:#6366f1"></i>
      Default: <code>admin</code> / <code>admin123</code>
    </div>
  </div>
</div>
<script>
function togglePwd(){
  var f=document.getElementById('pwdField'),i=document.getElementById('pwdIco');
  if(f.type==='password'){f.type='text';i.className='fa-solid fa-eye-slash';}
  else{f.type='password';i.className='fa-solid fa-eye';}
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
