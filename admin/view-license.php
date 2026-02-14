<?php
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/core/Database.php';

Auth::requireAdmin();

if (!isset($_GET['id'])) {
    header("Location: licenses.php");
    exit;
}

$id = (int)$_GET['id'];

$db = new Database();
$conn = $db->connect();

$stmt = $conn->prepare("
SELECT l.*, u.email, p.name as plan_name
FROM licenses l
JOIN users u ON l.user_id = u.id
JOIN orders o ON l.order_id = o.id
JOIN plans p ON o.plan_id = p.id
WHERE l.id=?
");
$stmt->execute([$id]);
$license = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$license) {
    header("Location: licenses.php");
    exit;
}

include 'partials/header.php';
include 'partials/sidebar.php';
?>

<div class="flex-1 p-10">

<h1 class="text-3xl font-bold mb-8">License Details</h1>

<div class="bg-white shadow rounded p-6 space-y-4">

<p><strong>User:</strong> <?= htmlspecialchars($license['email']) ?></p>
<p><strong>Plan:</strong> <?= htmlspecialchars($license['plan_name']) ?></p>
<p><strong>License Key:</strong> <?= htmlspecialchars($license['license_key']) ?></p>
<p><strong>Status:</strong> <?= htmlspecialchars($license['status']) ?></p>
<p><strong>Expiry:</strong> <?= htmlspecialchars($license['expires_at']) ?></p>

</div>

</div>

</div>
</body>
</html>
