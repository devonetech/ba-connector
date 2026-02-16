<?php
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Helper.php';
require_once __DIR__ . '/../app/core/EmailTemplate.php';

header('Content-Type: application/json');

$db = new Database();
$conn = $db->connect();

$license_key = $_POST['license_key'] ?? '';
$domain = $_POST['domain'] ?? '';

if (!$license_key || !$domain) {
    echo json_encode(['status' => 'error', 'message' => 'Missing parameters']);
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
    echo json_encode(['status' => 'invalid', 'message' => 'License inactive']);
    exit;
}

if (!empty($license['expires_at']) && strtotime($license['expires_at']) < time()) {
    echo json_encode(['status' => 'expired', 'message' => 'License expired']);
    exit;
}

/* Get plan limit */
$order_stmt = $conn->prepare("SELECT * FROM orders WHERE id=?");
$order_stmt->execute([$license['order_id']]);
$order = $order_stmt->fetch(PDO::FETCH_ASSOC);

$plan_stmt = $conn->prepare("SELECT * FROM plans WHERE id=?");
$plan_stmt->execute([$order['plan_id']]);
$plan = $plan_stmt->fetch(PDO::FETCH_ASSOC);

$site_limit = (int)$plan['site_limit'];

/* Check existing activations */
$count_stmt = $conn->prepare("SELECT COUNT(*) FROM license_activations WHERE license_id=?");
$count_stmt->execute([$license['id']]);
$current_count = $count_stmt->fetchColumn();

/* Check if domain already activated */
$domain_stmt = $conn->prepare("SELECT * FROM license_activations WHERE license_id=? AND domain=?");
$domain_stmt->execute([$license['id'], $domain]);
$existing = $domain_stmt->fetch(PDO::FETCH_ASSOC);

if ($existing) {
    echo json_encode(['status' => 'already_active']);
    exit;
}

if ($current_count >= $site_limit) {
    echo json_encode([
        'status' => 'limit_reached',
        'message' => 'Activation limit reached'
    ]);
    exit;
}

/* Insert activation */
$insert = $conn->prepare("
    INSERT INTO license_activations (license_id, domain) 
    VALUES (?,?)
");
$insert->execute([$license['id'], $domain]);

/* Send activation confirmation with license key and domain */
$user_stmt = $conn->prepare("SELECT email FROM users WHERE id=?");
$user_stmt->execute([$license['user_id']]);
$email = $user_stmt->fetchColumn();
if ($email) {
    list($subj, $html) = EmailTemplate::get('license_activated', ['license_key' => $license['license_key'], 'domain' => $domain]);
    Helper::sendMail($email, $subj, $html);
}

echo json_encode(['status' => 'activated']);
