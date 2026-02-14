<?php
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Database.php';

$db = new Database();
$conn = $db->connect();

/* Expire active licenses past expiry date */
$stmt = $conn->prepare("
    UPDATE licenses
    SET status = 'expired'
    WHERE status = 'active'
    AND expires_at < NOW()
");

$stmt->execute();

echo "Expired licenses updated: " . $stmt->rowCount();
