<?php
session_start();

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'pharmacare');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8', DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

function isLoggedIn() {
    return !empty($_SESSION['user']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: index.php');
        exit;
    }
}

function currentUser() {
    return $_SESSION['user'] ?? null;
}

function userRole() {
    return currentUser()['role'] ?? 'guest';
}

function requireRole($role) {
    if (userRole() !== $role) {
        flash('Access denied. Insufficient permissions.', 'danger');
        header('Location: dashboard.php');
        exit;
    }
}

function canAccess($roles) {
    return in_array(userRole(), (array)$roles);
}

function escape($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function flash($message, $type = 'success') {
    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type
    ];
}

function getFlash() {
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}
