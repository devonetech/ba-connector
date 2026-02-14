<?php
require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/core/Database.php';
require_once __DIR__ . '/app/core/Auth.php';
require_once __DIR__ . '/app/core/StripePayment.php';

Auth::requireLogin();

$db = new Database();
$conn = $db->connect();

/* Validate Plan */
if (!isset($_GET['plan_id'])) {
    die("Invalid plan.");
}

$plan_id = (int)$_GET['plan_id'];

$stmt = $conn->prepare("SELECT * FROM plans WHERE id=?");
$stmt->execute([$plan_id]);
$plan = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$plan) {
    die("Plan not found.");
}

/* Get Logged User */
$user_stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$user_stmt->execute([$_SESSION['user_id']]);
$user = $user_stmt->fetch(PDO::FETCH_ASSOC);

/* Load Stripe Gateway From payment_gateways */
$stmt = $conn->prepare("SELECT * FROM payment_gateways WHERE name='stripe' LIMIT 1");
$stmt->execute();
$stripe = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$stripe || !$stripe['is_enabled']) {
    die("Stripe payment is not enabled.");
}

$config = json_decode($stripe['config'], true);

if (empty($config['secret_key'])) {
    die("Stripe secret key not configured.");
}

/* Create Pending Order */
$order_stmt = $conn->prepare("
    INSERT INTO orders (user_id, plan_id, amount, status)
    VALUES (?,?,?, 'pending')
");
$order_stmt->execute([
    $user['id'],
    $plan['id'],
    $plan['price']
]);

$order_id = $conn->lastInsertId();

/* Pass Stripe Config + Order ID */
$url = StripePayment::createCheckout(
    $plan,
    $user,
    $config,
    $order_id
);

/* Redirect to Stripe */
header("Location: " . $url);
exit;
