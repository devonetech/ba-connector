<?php
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Database.php';

header('Content-Type: application/json');

$db = new Database();
$conn = $db->connect();

$license_key = $_POST['license_key'] ?? '';

if (!$license_key) {
    echo json_encode(['status' => 'error', 'message' => 'License key required']);
    exit;
}

$stmt = $conn->prepare("SELECT * FROM licenses WHERE license_key=?");
$stmt->execute([$license_key]);
$license = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$license) {
    echo json_encode(['status' => 'invalid', 'message' => 'License not found']);
    exit;
}

if (($license['status'] ?? '') !== 'active') {
    echo json_encode(['status' => 'invalid', 'message' => 'License not active']);
    exit;
}

if (!empty($license['expires_at']) && strtotime($license['expires_at']) < time()) {
    echo json_encode(['status' => 'expired', 'message' => 'License expired']);
    exit;
}

echo json_encode([
    'status' => 'valid',
    'expires_at' => $license['expires_at']
]);
