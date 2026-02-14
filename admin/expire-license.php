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

/* Expire license AND update status */
$stmt = $conn->prepare("
UPDATE licenses 
SET expires_at = NOW(), status = 'expired'
WHERE id = ?
");
$stmt->execute([$id]);

header("Location: licenses.php");
exit;
