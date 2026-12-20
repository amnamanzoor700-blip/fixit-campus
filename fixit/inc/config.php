<?php
/*
 * FixIt Campus - Campus Complaint and Maintenance Management System
 * Configuration and shared helper functions.
 * Developer: Shahzadi Amna Manzoor (BSE, FA23) - CSE-494 Software Project Management
 */

// ---------- Database settings (XAMPP defaults) ----------
define('DB_HOST', 'localhost');
define('DB_NAME', 'fixit_campus');
define('DB_USER', 'root');
define('DB_PASS', '');            // XAMPP root has an empty password by default

define('APP_NAME', 'FixIt Campus');
define('APP_SUBTITLE', 'COMSATS University Islamabad, Sahiwal Campus');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Karachi');

/** Single shared PDO connection (MySQL is the only database used). */
function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }
    return $pdo;
}

/** Escape output to prevent XSS. */
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function now(): string
{
    return date('Y-m-d H:i:s');
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

/** Redirect to login unless the logged-in user has the required role. */
function require_role(string $role): array
{
    $user = current_user();
    if (!$user || $user['role'] !== $role) {
        flash('Please log in with a ' . $role . ' account to continue.', 'error');
        header('Location: index.php');
        exit;
    }
    return $user;
}

function flash(?string $msg = null, string $type = 'success')
{
    if ($msg !== null) {
        $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
        return null;
    }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

/** CSRF protection for every form. */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function check_csrf(): void
{
    if (!hash_equals(csrf_token(), $_POST['csrf'] ?? '')) {
        http_response_code(400);
        exit('Invalid form token. Please go back and try again.');
    }
}

const STATUSES   = ['Pending', 'In Progress', 'Resolved', 'Rejected'];
const PRIORITIES = ['Low', 'Medium', 'High'];

/** Small icon for each facility category (shown in tables). */
function category_icon(string $name): string
{
    $icons = [
        'Classroom' => '🏫', 'Laboratory' => '🧪', 'Furniture' => '🪑',
        'Electricity' => '💡', 'Internet Connectivity' => '📶',
    ];
    return $icons[$name] ?? '🛠️';
}

/** Count complaints per status, optionally for one student only. */
function status_counts(?int $userId = null): array
{
    $counts = array_fill_keys(STATUSES, 0);
    $sql = 'SELECT status, COUNT(*) AS n FROM complaints' . ($userId ? ' WHERE user_id = ?' : '') . ' GROUP BY status';
    $stmt = db()->prepare($sql);
    $stmt->execute($userId ? [$userId] : []);
    foreach ($stmt as $r) {
        $counts[$r['status']] = (int)$r['n'];
    }
    return $counts;
}

function status_class(string $status): string
{
    return 'badge-' . strtolower(str_replace(' ', '-', $status));
}