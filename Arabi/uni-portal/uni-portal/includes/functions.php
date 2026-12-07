<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/db.php';

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function redirect($url) { header("Location: $url"); exit; }
function flash($msg = null, $type = 'success') {
    if ($msg !== null) { $_SESSION['flash'] = [$msg, $type]; return; }
    if (!empty($_SESSION['flash'])) { [$m, $t] = $_SESSION['flash']; unset($_SESSION['flash']); return "<div class='alert $t'>" . e($m) . "</div>"; }
}
function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field() { return "<input type='hidden' name='csrf' value='" . csrf_token() . "'>"; }
function csrf_check() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) die('Invalid CSRF token');
}
function is_logged_in() { return !empty($_SESSION['user']); }
function is_admin() { return is_logged_in() && $_SESSION['user']['role'] === 'admin'; }
function require_login() { if (!is_logged_in()) redirect('/login.php'); }
function require_admin() { if (!is_admin()) redirect('/login.php'); }

// Marks -> [grade, grade point] (standard 4.00 scale)
function grade_from_marks($m) {
    if ($m >= 80) return ['A+', 4.00];
    if ($m >= 75) return ['A', 3.75];
    if ($m >= 70) return ['A-', 3.50];
    if ($m >= 65) return ['B+', 3.25];
    if ($m >= 60) return ['B', 3.00];
    if ($m >= 55) return ['B-', 2.75];
    if ($m >= 50) return ['C+', 2.50];
    if ($m >= 45) return ['C', 2.25];
    if ($m >= 40) return ['D', 2.00];
    return ['F', 0.00];
}
