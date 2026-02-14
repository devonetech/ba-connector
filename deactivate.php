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
$activation_id = $_POST['activation_id'] ?? null;

if (!$activation_id) {
    header("Location: dashboard.php");
    exit;
}

/* Make sure activation belongs to this user */
$stmt = $conn->prepare("
    SELECT la.*
    FROM license_activations la
    JOIN licenses l ON la.license_id = l.id
    WHERE la.id=? AND l.user_id=?
");
$stmt->execute([$activation_id, $user_id]);
$activation = $stmt->fetch(PDO::FETCH_ASSOC);

if ($activation) {
    $delete = $conn->prepare("DELETE FROM license_activations WHERE id=?");
    $delete->execute([$activation_id]);
}

header("Location: dashboard.php#licenses");
exit;
