<?php
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/core/Database.php';

Auth::requireAdmin();

if (!isset($_GET['id'])) {
    header("Location: licenses.php");
    exit;
}

$id = (int)$_GET['id'];

$db = new Database();
$conn = $db->connect();

/* Get current status */
$stmt = $conn->prepare("SELECT status FROM licenses WHERE id=?");
$stmt->execute([$id]);
$license = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$license) {
    header("Location: licenses.php");
    exit;
}

$new_status = $license['status'] === 'active' ? 'revoked' : 'active';

if ($new_status === 'active') {
    $update = $conn->prepare("
        UPDATE licenses 
        SET status='active', expires_at=DATE_ADD(NOW(), INTERVAL 1 YEAR)
        WHERE id=?
    ");
    $update->execute([$id]);
} else {
    $update = $conn->prepare("UPDATE licenses SET status='revoked' WHERE id=?");
    $update->execute([$id]);
}


$update = $conn->prepare("UPDATE licenses SET status=? WHERE id=?");
$update->execute([$new_status, $id]);

header("Location: licenses.php");
exit;
