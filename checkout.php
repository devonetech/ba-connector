<?php
require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/core/Database.php';
require_once __DIR__ . '/app/core/Auth.php';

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

/* Fetch Enabled Gateways */
$gateway_stmt = $conn->prepare("SELECT * FROM payment_gateways WHERE is_enabled=1");
$gateway_stmt->execute();
$gateways = $gateway_stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$gateways) {
    die("No payment method available.");
}
?>

<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-2xl mx-auto py-16 px-6 bg-white rounded shadow">

<h1 class="text-3xl font-bold mb-6">Checkout</h1>

<div class="mb-6 space-y-2">
<p><strong>Plan:</strong> <?= htmlspecialchars($plan['name']) ?></p>
<p><strong>Price:</strong> $<?= htmlspecialchars($plan['price']) ?></p>
<p><strong>Billing:</strong> <?= htmlspecialchars($plan['billing_type']) ?></p>
</div>

<h2 class="text-xl font-semibold mb-4">Select Payment Method</h2>

<div class="space-y-4">

<?php foreach($gateways as $gw): ?>

<?php if($gw['name'] === 'stripe'): ?>
<a href="stripe_checkout.php?plan_id=<?= $plan['id'] ?>"
class="block bg-indigo-600 text-white px-6 py-3 rounded-lg text-center">
Pay with Stripe
</a>
<?php endif; ?>

<?php if($gw['name'] === 'paypal'): ?>
<a href="paypal_checkout.php?plan_id=<?= $plan['id'] ?>"
class="block bg-blue-600 text-white px-6 py-3 rounded-lg text-center">
Pay with PayPal
</a>
<?php endif; ?>

<?php endforeach; ?>

</div>

</div>

</body>
</html>
