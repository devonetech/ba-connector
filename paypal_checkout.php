<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/core/Database.php';
require_once __DIR__ . '/app/core/Auth.php';
require_once __DIR__ . '/app/core/PayPalPayment.php';

Auth::requireLogin();

$db = new Database();
$conn = $db->connect();

$plan_id = $_GET['plan_id'] ?? null;

if (!$plan_id) {
    die("Invalid plan.");
}

/* ===============================
   FETCH PLAN
================================ */
$stmt = $conn->prepare("SELECT * FROM plans WHERE id=?");
$stmt->execute([$plan_id]);
$plan = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$plan) {
    die("Plan not found.");
}

/* ===============================
   FETCH USER
================================ */
$user_stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$user_stmt->execute([$_SESSION['user_id']]);
$user = $user_stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found.");
}

/* ===============================
   FETCH PAYPAL GATEWAY
================================ */
$gatewayStmt = $conn->prepare("
    SELECT * FROM payment_gateways 
    WHERE name='paypal' AND is_enabled=1
");
$gatewayStmt->execute();
$gateway = $gatewayStmt->fetch(PDO::FETCH_ASSOC);

if (!$gateway) {
    die("PayPal not enabled.");
}

/* ===============================
   CREATE PENDING ORDER
================================ */
$orderStmt = $conn->prepare("
    INSERT INTO orders (user_id, plan_id, amount, status, payment_method)
    VALUES (?, ?, ?, 'pending', 'paypal')
");

$orderStmt->execute([
    $user['id'],
    $plan['id'],
    $plan['price']
]);

$order_id = $conn->lastInsertId();

/* ===============================
   BUILD ORDER ARRAY
================================ */
$order = [
    'id'     => $order_id,
    'amount' => $plan['price']
];

/* ===============================
   CREATE PAYPAL ORDER
================================ */
$url = PayPalPayment::createOrder($order, $gateway);

if (!$url) {
    die("PayPal order creation failed.");
}

header("Location: " . $url);
exit;
