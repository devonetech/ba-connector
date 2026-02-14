<?php
require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/core/Auth.php';
require_once __DIR__ . '/app/core/Database.php';

Auth::requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: dashboard.php");
    exit;
}

$db = new Database();
$conn = $db->connect();

$user_id = $_SESSION['user_id'];

$name  = trim($_POST['name']);
$email = trim($_POST['email']);

if (!$name || !$email) {
    header("Location: dashboard.php#profile");
    exit;
}

/* Check if email already used by another account */
$check = $conn->prepare("SELECT id FROM users WHERE email=? AND id!=?");
$check->execute([$email, $user_id]);

if ($check->fetch()) {
    header("Location: dashboard.php#profile");
    exit;
}

/* Update user */
$update = $conn->prepare("UPDATE users SET name=?, email=? WHERE id=?");
$update->execute([$name, $email, $user_id]);

header("Location: dashboard.php#profile");
exit;
