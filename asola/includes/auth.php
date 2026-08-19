<?php
/**
 * Session + auth helper functions.
 * Include this AFTER config/db.php on every protected page.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in(): bool {
    return isset($_SESSION['user_id']);
}

function current_user_role(): ?string {
    return $_SESSION['role'] ?? null;
}

/**
 * @param string $loginPath relative path (from the CALLING script) back to index.php
 */
function require_login(string $loginPath = 'index.php'): void {
    if (!is_logged_in()) {
        header('Location: ' . $loginPath);
        exit;
    }
}

/**
 * @param string $loginPath   relative path back to index.php if not logged in at all
 * @param string $studentPath relative path to student dashboard if logged in but not admin
 */
function require_admin(string $loginPath = '../index.php', string $studentPath = '../student/dashboard.php'): void {
    require_login($loginPath);
    if (current_user_role() !== 'admin') {
        header('Location: ' . $studentPath);
        exit;
    }
}

function require_student(string $loginPath = '../index.php', string $adminPath = '../admin/dashboard.php'): void {
    require_login($loginPath);
    if (current_user_role() === 'admin') {
        header('Location: ' . $adminPath);
        exit;
    }
}

function generate_ticket_code(PDO $pdo): string {
    $year = date('Y');
    $stmt = $pdo->query("SELECT COUNT(*) AS cnt FROM tickets WHERE YEAR(created_at) = {$year}");
    $count = (int)$stmt->fetch()['cnt'] + 1;
    return sprintf('TSU-%s-%04d', $year, $count);
}

function flash(string $key, ?string $message = null) {
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }
    if (!empty($_SESSION['flash'][$key])) {
        $msg = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $msg;
    }
    return null;
}

function h(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
