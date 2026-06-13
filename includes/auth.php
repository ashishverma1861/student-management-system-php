<?php
/**
 * Authentication Guard  –  includes/auth.php
 */

if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_strict_mode', 1);
    session_start();
}
require_once __DIR__ . '/../config/db.php';

function requireAuth(): void {
    // Session timeout
    if (!empty($_SESSION['admin_id']) && isset($_SESSION['last_activity'])) {
        if ((time() - $_SESSION['last_activity']) > SESSION_TIMEOUT) {
            session_unset(); session_destroy();
            redirect(BASE_URL . 'index.php?timeout=1');
        }
    }
    $_SESSION['last_activity'] = time();

    if (empty($_SESSION['admin_id'])) {
        redirect(BASE_URL . 'index.php?redirect=1');
    }
}

function isLoggedIn(): bool { return !empty($_SESSION['admin_id']); }
function adminName(): string { return $_SESSION['admin_name'] ?? 'Admin'; }

function attemptLogin(string $username, string $password): bool {
    $db   = getDB();
    $stmt = $db->prepare('SELECT id, username, password, full_name FROM admins WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $admin = $stmt->fetch();
    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id']       = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_name']     = $admin['full_name'];
        $_SESSION['last_activity']  = time();
        return true;
    }
    return false;
}

function logout(): void {
    session_unset(); session_destroy();
    redirect(BASE_URL . 'index.php?logout=1');
}
