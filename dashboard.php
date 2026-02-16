<?php
require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/core/Auth.php';
require_once __DIR__ . '/app/core/Database.php';

Auth::requireLogin();

$db = new Database();
$conn = $db->connect();

$user_id = $_SESSION['user_id'];

/* Fetch user */
$user_stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$user_stmt->execute([$user_id]);
$user = $user_stmt->fetch(PDO::FETCH_ASSOC);

/* Fetch licenses */
$license_stmt = $conn->prepare("
    SELECT l.*, p.name as plan_name, p.site_limit
    FROM licenses l
    JOIN orders o ON l.order_id = o.id
    JOIN plans p ON o.plan_id = p.id
    WHERE l.user_id=?
    ORDER BY l.id DESC
");
$license_stmt->execute([$user_id]);
$licenses = $license_stmt->fetchAll(PDO::FETCH_ASSOC);

/* Fetch payments */
$payment_stmt = $conn->prepare("
    SELECT o.*, p.name as plan_name
    FROM orders o
    JOIN plans p ON o.plan_id = p.id
    WHERE o.user_id=?
    ORDER BY o.id DESC
");
$payment_stmt->execute([$user_id]);
$payments = $payment_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

<!-- Sidebar -->
<div class="w-64 bg-indigo-700 text-white p-6">
    <h2 class="text-2xl font-bold mb-8">BA Connector</h2>

    <ul class="space-y-4">
        <li><a href="index.php" class="block hover:text-gray-300">← Back to Site</a></li>
        <li><a href="#overview" class="block hover:text-gray-300">Overview</a></li>
        <li><a href="#licenses" class="block hover:text-gray-300">Licenses</a></li>
        <li><a href="#payments" class="block hover:text-gray-300">Payments</a></li>
        <li><a href="#profile" class="block hover:text-gray-300">Profile</a></li>
        <li><a href="logout.php" class="block hover:text-red-300 mt-8">Logout</a></li>
    </ul>
</div>

<!-- Main Content -->
<div class="flex-1 p-10">

<h1 class="text-3xl font-bold mb-8">
Welcome, <?php echo htmlspecialchars($user['name']); ?>
</h1>

<!-- Overview -->
<section id="overview" class="mb-16">
<h2 class="text-xl font-semibold mb-4">Overview</h2>

<div class="grid grid-cols-3 gap-6">

<div class="bg-white p-6 rounded-lg shadow">
<p class="text-gray-500">Total Licenses</p>
<h3 class="text-2xl font-bold"><?php echo count($licenses); ?></h3>
</div>

<div class="bg-white p-6 rounded-lg shadow">
<p class="text-gray-500">Total Payments</p>
<h3 class="text-2xl font-bold"><?php echo count($payments); ?></h3>
</div>

<div class="bg-white p-6 rounded-lg shadow">
<p class="text-gray-500">Account Status</p>
<h3 class="text-2xl font-bold text-green-600">Active</h3>
</div>

</div>
</section>

<!-- Licenses -->
<section id="licenses" class="mb-16">
<h2 class="text-xl font-semibold mb-6">Your Licenses</h2>

<?php foreach($licenses as $license): ?>

<?php
$expiryTs = $license['expires_at'] ? strtotime($license['expires_at']) : null;
$is_expired = $expiryTs ? ($expiryTs < time()) : false;
$status = $expiryTs ? ($is_expired ? 'Expired' : 'Active') : 'Active';
$days_left = $expiryTs ? floor(($expiryTs - time()) / 86400) : null;

$activation_stmt = $conn->prepare("SELECT * FROM license_activations WHERE license_id=?");
$activation_stmt->execute([$license['id']]);
$activations = $activation_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="bg-white p-6 rounded-lg shadow mb-6">

<div class="flex justify-between items-center">
<h3 class="text-lg font-bold"><?php echo htmlspecialchars($license['plan_name']); ?></h3>

<span class="px-3 py-1 rounded text-sm font-semibold
<?php echo $is_expired ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600'; ?>">
<?php echo $status; ?>
</span>
</div>

<!-- License Key with Copy -->
<div class="mt-4">
<p class="text-gray-600 text-sm mb-2">License Key</p>

<div class="flex items-center gap-3">
<span id="key-<?php echo $license['id']; ?>" 
class="bg-gray-100 px-4 py-2 rounded font-mono text-sm">
<?php echo htmlspecialchars($license['license_key']); ?>
</span>

<button onclick="copyKey('key-<?php echo $license['id']; ?>')" 
class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-2 rounded text-sm">
Copy
</button>
</div>
</div>

<div class="mt-4 grid grid-cols-3 gap-6 text-sm">

<div>
<p class="text-gray-500">Expires</p>
<p class="font-semibold"><?php echo $license['expires_at'] ?: 'No expiry'; ?></p>
<?php if($days_left !== null && !$is_expired): ?>
<p class="text-xs text-gray-400"><?php echo $days_left; ?> days left</p>
<?php endif; ?>
</div>

<div>
<p class="text-gray-500">Sites Used</p>
<p class="font-semibold"><?php echo count($activations); ?> / <?php echo $license['site_limit']; ?></p>
</div>

<div>
<p class="text-gray-500">Plan Type</p>
<p class="font-semibold"><?php echo htmlspecialchars($license['plan_name']); ?></p>
</div>

</div>

<?php if(count($activations) > 0): ?>
<div class="mt-4">
<p class="text-gray-600 mb-2 text-sm">Activated Domains</p>
<ul class="space-y-2">
<?php foreach($activations as $act): ?>
<li class="flex justify-between bg-gray-50 px-4 py-2 rounded">
<?php echo htmlspecialchars($act['domain']); ?>

<form method="POST" action="deactivate.php">
<input type="hidden" name="activation_id" value="<?php echo $act['id']; ?>">
<button class="text-red-600 text-sm">Deactivate</button>
</form>
</li>
<?php endforeach; ?>
</ul>
</div>
<?php endif; ?>

</div>

<?php endforeach; ?>

</section>

<!-- Payments -->
<section id="payments" class="mb-16">
<h2 class="text-xl font-semibold mb-6">Payment History</h2>

<table class="w-full bg-white shadow rounded-lg overflow-hidden text-sm">
<thead class="bg-gray-200">
<tr>
<th class="p-3 text-left">Plan</th>
<th class="p-3 text-left">Amount</th>
<th class="p-3 text-left">Status</th>
<th class="p-3 text-left">Date</th>
</tr>
</thead>
<tbody>
<?php foreach($payments as $pay): ?>
<tr class="border-t">
<td class="p-3"><?php echo htmlspecialchars($pay['plan_name']); ?></td>
<td class="p-3">$<?php echo htmlspecialchars($pay['amount']); ?></td>
<td class="p-3"><?php echo ucfirst(htmlspecialchars($pay['status'])); ?></td>
<td class="p-3"><?php echo htmlspecialchars($pay['created_at']); ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</section>

<!-- Profile -->
<section id="profile">
<h2 class="text-xl font-semibold mb-6">Profile</h2>

<div class="bg-white p-6 rounded-lg shadow w-1/2">

<form method="POST" action="update-profile.php">

<label class="block mb-2 text-sm">Name</label>
<input type="text" name="name"
value="<?php echo htmlspecialchars($user['name']); ?>" 
class="w-full border p-2 rounded mb-4">

<label class="block mb-2 text-sm">Email</label>
<input type="email" name="email"
value="<?php echo htmlspecialchars($user['email']); ?>" 
class="w-full border p-2 rounded mb-4">

<button class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded">
Update Profile
</button>

</form>

</div>
</section>

</div>
</div>

<script>
function copyKey(id) {
    const text = document.getElementById(id).innerText;
    navigator.clipboard.writeText(text).then(function() {
        alert("License copied to clipboard!");
    });
}
</script>

</body>
</html>
