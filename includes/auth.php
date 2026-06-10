<?php
// Session + auth helpers. Include at the top of every page.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function current_user_id() {
    return $_SESSION['user_id'] ?? null;
}

function current_user_name() {
    return $_SESSION['user_name'] ?? '';
}

// Redirect to login if not authenticated.
function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

// Redirect non-admins away.
function require_admin() {
    if (!is_admin()) {
        header('Location: ../login.php');
        exit;
    }
}

// Escape output to prevent XSS.
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
