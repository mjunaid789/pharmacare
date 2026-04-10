<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    flash('Please provide username and password.', 'danger');
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, username, password, role, fullname FROM users WHERE username = ?');
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {
    unset($user['password']);
    $_SESSION['user'] = $user;
    header('Location: dashboard.php');
    exit;
}

flash('Invalid username or password.', 'danger');
header('Location: index.php');
exit;
