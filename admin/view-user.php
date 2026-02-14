<?php
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/core/Database.php';

Auth::requireAdmin();

if (!isset($_GET['id'])) {
    header("Location: users.php");
    exit();
}

$db = new Database();
$conn = $db->connect();

$user_id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "User not found.";
    exit();
}

$licenses = $conn->prepare("
    SELECT l.*, p.name as plan_name
    FROM licenses l
    JOIN orders o ON l.order_id = o.id
    JOIN plans p ON o.plan_id = p.id
    WHERE l.user_id=?
");
$licenses->execute([$user_id]);
$licenses = $licenses->fetchAll(PDO::FETCH_ASSOC);

$payments = $conn->prepare("
    SELECT o.*, p.name as plan_name
    FROM orders o
    JOIN plans p ON o.plan_id = p.id
    WHERE o.user_id=?
");
$payments->execute([$user_id]);
$payments = $payments->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>User Details</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

<!-- Sidebar -->
<div class="w-64 bg-indigo-700 text-white p-6">
    <h2 class="text-2xl font-bold mb-8">Admin Panel</h2>
    <ul class="space-y-4">
        <li><a href="index.php" class="block hover:text-gray-300">Dashboard</a></li>
        <li><a href="users.php" class="block hover:text-gray-300">Users</a></li>
        <li><a href="licenses.php" class="block hover:text-gray-300">Licenses</a></li>
        <li><a href="payments.php" class="block hover:text-gray-300">Payments</a></li>
        <li><a href="../dashboard.php" class="block hover:text-gray-300 mt-6">Back to User</a></li>
    </ul>
</div>

<!-- Main Content -->
<div class="flex-1 p-10">

<h1 class="text-3xl font-bold mb-8">User Profile</h1>

<!-- User Card -->
<div class="bg-white p-6 rounded-xl shadow mb-10">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-xl font-semibold"><?= htmlspecialchars($user['name']) ?></h2>
            <p class="text-gray-600"><?= htmlspecialchars($user['email']) ?></p>
        </div>
        <span class="px-4 py-1 rounded-full text-sm 
        <?= $user['role'] === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' ?>">
            <?= ucfirst($user['role']) ?>
        </span>
    </div>

    <div class="mt-4 text-sm text-gray-600">
        Email Verified: 
        <span class="<?= $user['email_verified'] ? 'text-green-600' : 'text-red-600' ?>">
            <?= $user['email_verified'] ? "Yes" : "No" ?>
        </span>
    </div>
</div>


<!-- Licenses -->
<h2 class="text-xl font-semibold mb-4">Licenses</h2>

<?php if(count($licenses) > 0): ?>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
<?php foreach($licenses as $l): ?>
<div class="bg-white p-6 rounded-xl shadow">
    <div class="flex justify-between items-center mb-2">
        <h3 class="font-semibold"><?= $l['plan_name'] ?></h3>
        <span class="<?= $l['status'] === 'active' ? 'text-green-600' : 'text-red-600' ?>">
            <?= ucfirst($l['status']) ?>
        </span>
    </div>

    <p class="text-sm text-gray-600 break-all"><?= $l['license_key'] ?></p>
    <p class="text-sm mt-2">Expires: <?= $l['expires_at'] ?></p>
</div>
<?php endforeach; ?>
</div>
<?php else: ?>
<p class="text-gray-500 mb-12">No licenses found.</p>
<?php endif; ?>


<!-- Payments -->
<h2 class="text-xl font-semibold mb-4">Payment History</h2>

<?php if(count($payments) > 0): ?>
<div class="bg-white rounded-xl shadow overflow-hidden">
<table class="w-full text-left">
<thead class="bg-gray-200">
<tr>
<th class="p-3">Plan</th>
<th class="p-3">Amount</th>
<th class="p-3">Status</th>
<th class="p-3">Date</th>
</tr>
</thead>
<tbody>
<?php foreach($payments as $p): ?>
<tr class="border-t">
<td class="p-3"><?= $p['plan_name'] ?></td>
<td class="p-3">$<?= number_format($p['amount'],2) ?></td>
<td class="p-3">
    <span class="<?= $p['status'] === 'paid' ? 'text-green-600' : 'text-yellow-600' ?>">
        <?= ucfirst($p['status']) ?>
    </span>
</td>
<td class="p-3"><?= $p['created_at'] ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php else: ?>
<p class="text-gray-500">No payments found.</p>
<?php endif; ?>

<br><br>
<a href="users.php" class="text-indigo-600 hover:underline">← Back to Users</a>

</div>
</div>

</body>
</html>
