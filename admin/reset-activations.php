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

/* Delete activation records */
$stmt = $conn->prepare("DELETE FROM license_activations WHERE license_id=?");
$stmt->execute([$id]);

header("Location: licenses.php");
exit;
