<?php
require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/core/Database.php';
require_once __DIR__ . '/app/core/Auth.php';
require_once __DIR__ . '/app/core/LicenseService.php';
require_once __DIR__ . '/app/core/Helper.php';
require_once __DIR__ . '/app/core/EmailTemplate.php';

Auth::requireLogin();

$db = new Database();
$conn = $db->connect();

$orderId = $_GET['token'] ?? null;

if (!$orderId) {
    die("Invalid PayPal order.");
}

/* Get PayPal settings */
$stmt = $conn->prepare("SELECT * FROM payment_gateways WHERE name='paypal' LIMIT 1");
$stmt->execute();
$paypal = $stmt->fetch(PDO::FETCH_ASSOC);

$config = json_decode($paypal['config'], true);

$mode = ($paypal['mode'] ?? 'test') === 'live' ? 'live' : 'test';
$base = $mode === 'live'
    ? 'https://api-m.paypal.com'
    : 'https://api-m.sandbox.paypal.com';

 $logFile = __DIR__ . '/paypal_log.txt';
/* Get Access Token */
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $base . "/v1/oauth2/token");
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Accept: application/json",
    "Accept-Language: en_US"
]);
curl_setopt($ch, CURLOPT_USERPWD, $config['client_id'] . ":" . $config['client_secret']);
curl_setopt($ch, CURLOPT_POSTFIELDS, "grant_type=client_credentials");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$result = json_decode($response, true);

$accessToken = $result['access_token'];

/* Capture Order */
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $base . "/v2/checkout/orders/" . $orderId . "/capture");
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer " . $accessToken
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$capture = json_decode($response, true);

if (!isset($capture['status']) || $capture['status'] !== 'COMPLETED') {
    @file_put_contents($logFile, "[".date('c')."] capture_error ".$response."\n", FILE_APPEND);
    die("Payment not completed.");
}

/* Update Latest Pending Order */
$order_stmt = $conn->prepare("
UPDATE orders 
SET status='paid'
WHERE user_id=? AND status='pending' AND payment_method='paypal'
ORDER BY id DESC LIMIT 1
");
$order_stmt->execute([$_SESSION['user_id']]);

/* Get order */
$get_order = $conn->prepare("
SELECT * FROM orders
WHERE user_id=? AND payment_method='paypal'
ORDER BY id DESC LIMIT 1
");
$get_order->execute([$_SESSION['user_id']]);
$order = $get_order->fetch(PDO::FETCH_ASSOC);

$plan_stmt = $conn->prepare("SELECT * FROM plans WHERE id=?");
$plan_stmt->execute([$order['plan_id']]);
$plan = $plan_stmt->fetch(PDO::FETCH_ASSOC);

LicenseService::createLicense($conn, $order['user_id'], $order['id'], $plan);

/* Send email with license key */
$lk = $conn->prepare("SELECT license_key FROM licenses WHERE order_id=?");
$lk->execute([$order['id']]);
$license_key = $lk->fetchColumn();

$user_stmt = $conn->prepare("SELECT email FROM users WHERE id=?");
$user_stmt->execute([$order['user_id']]);
$email = $user_stmt->fetchColumn();

if ($email && $license_key) {
    list($subj, $html) = EmailTemplate::get('payment_success', ['plan_name' => $plan['name'] ?? '', 'license_key' => $license_key]);
    Helper::sendMail($email, $subj, $html);
}

?>

<h1>Payment Successful 🎉</h1>
<p>Your license has been generated.</p>
<a href="dashboard.php">Go to Dashboard</a>
