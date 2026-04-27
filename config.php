<?php
// ── Database configuration ───────────────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_NAME', 'gpa_system');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');
define('SESSION_TIMEOUT', 1800); // 30 minutes

// ── PDO singleton ────────────────────────────────────────────────────────────
function pdo(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    }
    return $pdo;
}

// ── Session guard ─────────────────────────────────────────────────────────────
function requireRole(string $expected): void {
    if (!isset($_SESSION['role']) ||
        !isset($_SESSION['last_activity']) ||
        (time() - $_SESSION['last_activity']) > SESSION_TIMEOUT) {
        session_destroy();
        header('Location: index.php?page=login');
        exit;
    }
    if ($_SESSION['role'] !== $expected) {
        http_response_code(403);
        echo '<!DOCTYPE html><html><head><title>Access Denied</title>
              <link rel="stylesheet" href="public/css/style.css"></head><body>
              <div class="error-page"><h1>403 — Access Denied</h1>
              <p>You do not have permission to access this page.</p>
              <a href="index.php?page=login">Return to Login</a></div></body></html>';
        exit;
    }
    $_SESSION['last_activity'] = time(); // reset timeout
}

// ── Flash messages ────────────────────────────────────────────────────────────
function flash(string $type, string $msg): void {
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function renderFlash(): string {
    if (!isset($_SESSION['flash'])) return '';
    $f   = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $map = ['success' => 'alert-success', 'error' => 'alert-danger',
            'warning' => 'alert-warning', 'info'  => 'alert-info'];
    $cls = $map[$f['type']] ?? 'alert-info';
    $msg = htmlspecialchars($f['msg'], ENT_QUOTES, 'UTF-8');
    return "<div class=\"alert {$cls} alert-dismissible fade show\" role=\"alert\">
                {$msg}
                <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"alert\"></button>
            </div>";
}

// ── Helpers ──────────────────────────────────────────────────────────────────
function h(mixed $val): string {
    return htmlspecialchars((string)$val, ENT_QUOTES, 'UTF-8');
}

function redirect(string $page): void {
    header("Location: index.php?page={$page}");
    exit;
}
