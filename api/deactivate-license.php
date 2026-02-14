<?php
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Database.php';

header('Content-Type: application/json');

$db = new Database();
$conn = $db->connect();

$license_key = $_POST['license_key'] ?? '';
$domain = $_POST['domain'] ?? '';

if (!$license_key || !$domain) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Missing parameters'
    ]);
    exit;
}

/* Find license */
$stmt = $conn->prepare("SELECT * FROM licenses WHERE license_key=?");
$stmt->execute([$license_key]);
$license = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$license) {
    echo json_encode([
        'status' => 'invalid',
        'message' => 'License not found'
    ]);
    exit;
}

/* Remove activation */
$delete = $conn->prepare("
    DELETE FROM license_activations 
    WHERE license_id=? AND domain=?
");
$delete->execute([$license['id'], $domain]);

if ($delete->rowCount() > 0) {
    echo json_encode([
        'status' => 'deactivated'
    ]);
} else {
    echo json_encode([
        'status' => 'not_found',
        'message' => 'Domain not activated'
    ]);
}
