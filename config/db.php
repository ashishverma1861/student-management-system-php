<?php
/**
 * Database Configuration  –  config/db.php
 * Laragon 6.0 defaults: host=localhost, user=root, pass=(empty)
 */

define('DB_HOST',    'localhost');
define('DB_NAME',    'student_db');
define('DB_USER',    'root');
define('DB_PASS',    '');
define('DB_CHARSET', 'utf8mb4');

define('SITE_NAME',   'Student Record MS');
define('BASE_URL',    'http://localhost/student_management/');
define('UPLOAD_DIR',  __DIR__ . '/../uploads/profiles/');
define('UPLOAD_URL',  BASE_URL . 'uploads/profiles/');
define('MAX_FILE_SIZE', 2 * 1024 * 1024);   // 2 MB
define('SESSION_TIMEOUT', 1800);             // 30 minutes

/** Return a shared PDO connection (created once per request). */
function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die('<div style="font-family:sans-serif;max-width:600px;margin:3rem auto;padding:2rem;
                             background:#fee2e2;border-radius:12px;color:#991b1b;">
                    <h2>&#9888; Database Connection Failed</h2>
                    <p><strong>Error:</strong> ' . htmlspecialchars($e->getMessage()) . '</p>
                    <hr>
                    <ol>
                      <li>Make sure Laragon is running (Apache + MySQL green).</li>
                      <li>Import <code>database/student_db.sql</code> via phpMyAdmin.</li>
                      <li>Check credentials in <code>config/db.php</code>.</li>
                    </ol>
                 </div>');
        }
    }
    return $pdo;
}

/** HTML-escape a string for safe output. */
function e(string $v): string {
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

/** Redirect to URL and stop. */
function redirect(string $url): never {
    header('Location: ' . $url);
    exit;
}

/** Store a one-time flash message. */
function setFlash(string $type, string $msg): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $msg];
}

/** Retrieve and delete the flash message. */
function getFlash(): ?array {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}
