<?php
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/core/Database.php';

Auth::requireAdmin();

$db = new Database();
$conn = $db->connect();

include 'partials/header.php';
include 'partials/sidebar.php';

/* Search */
$search = $_GET['search'] ?? '';

/* Pagination */
$limit = 10;
$page = isset($_GET['page']) ? max(1,(int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

/* Count total records */
$count_sql = "
SELECT COUNT(*) 
FROM licenses l
JOIN users u ON l.user_id = u.id
";

if ($search) {
    $count_sql .= " WHERE u.email LIKE :search OR l.license_key LIKE :search ";
}

$count_stmt = $conn->prepare($count_sql);

if ($search) {
    $count_stmt->bindValue(':search', "%$search%");
}

$count_stmt->execute();
$total_records = $count_stmt->fetchColumn();
$total_pages = ceil($total_records / $limit);

/* Fetch licenses */
$sql = "
SELECT 
    l.*, 
    u.email, 
    p.name as plan_name,
    p.site_limit,
    (
        SELECT COUNT(*) 
        FROM license_activations la 
        WHERE la.license_id = l.id
    ) as activations
FROM licenses l
JOIN users u ON l.user_id = u.id
JOIN orders o ON l.order_id = o.id
JOIN plans p ON o.plan_id = p.id
";

if ($search) {
    $sql .= " WHERE u.email LIKE :search OR l.license_key LIKE :search ";
}

$sql .= " ORDER BY l.id DESC LIMIT :limit OFFSET :offset ";

$stmt = $conn->prepare($sql);

if ($search) {
    $stmt->bindValue(':search', "%$search%");
}

$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();
$licenses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="flex-1 p-10">

<h1 class="text-3xl font-bold mb-8">License Management</h1>

<!-- Search -->
<form method="GET" class="mb-6 flex gap-4">
    <input type="text" name="search"
        placeholder="Search email or license key"
        value="<?= htmlspecialchars($search) ?>"
        class="border px-4 py-2 rounded w-80">

    <button class="bg-indigo-600 text-white px-4 py-2 rounded">
        Search
    </button>
</form>

<div class="bg-white rounded-xl shadow overflow-hidden">

<table class="w-full text-left">
<thead class="bg-gray-100">
<tr>
<th class="p-4">User</th>
<th class="p-4">Plan</th>
<th class="p-4">License Key</th>
<th class="p-4">Status</th>
<th class="p-4">Expiry</th>
<th class="p-4">Sites</th>
<th class="p-4">Actions</th>
</tr>
</thead>
<tbody>

<?php foreach($licenses as $license): 

$status = $license['status'] ?? 'active';
$expiryTs = !empty($license['expires_at']) ? strtotime($license['expires_at']) : null;
if ($status === 'active' && $expiryTs && $expiryTs < time()) {
    $status = 'expired';
}

$site_limit = $license['site_limit'] ?? 0;
$activations = $license['activations'] ?? 0;

?>

<tr class="border-t hover:bg-gray-50">

<td class="p-4"><?= htmlspecialchars($license['email'] ?? '') ?></td>

<td class="p-4"><?= htmlspecialchars($license['plan_name'] ?? '') ?></td>

<td class="p-4 font-mono text-xs">
<?= htmlspecialchars($license['license_key'] ?? '') ?>
</td>

<td class="p-4">
<?php if($status === 'active'): ?>
<span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm">Active</span>
<?php elseif($status === 'expired'): ?>
<span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-sm">Expired</span>
<?php else: ?>
<span class="px-3 py-1 bg-gray-200 text-gray-700 rounded-full text-sm">
<?= ucfirst($status) ?>
</span>
<?php endif; ?>
</td>

<td class="p-4"><?= htmlspecialchars($license['expires_at'] ?? 'No expiry') ?></td>

<td class="p-4 font-semibold">
<?= $activations ?> / <?= $site_limit ?>
</td>

<td class="p-4 space-x-2">

<a href="view-license.php?id=<?= $license['id'] ?>"
class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded text-xs">
View
</a>

<a href="toggle-license.php?id=<?= $license['id'] ?>"
class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded text-xs">
<?= $license['status'] === 'active' ? 'Revoke' : 'Activate' ?>
</a>

<a href="expire-license.php?id=<?= $license['id'] ?>"
class="px-3 py-1 bg-red-100 text-red-700 rounded text-xs">
Expire
</a>

<a href="reset-activations.php?id=<?= $license['id'] ?>"
class="px-3 py-1 bg-gray-200 text-gray-700 rounded text-xs">
Reset Sites
</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>
</table>
</div>

<!-- Pagination -->
<div class="mt-6 flex gap-2">
<?php for ($i=1;$i<=$total_pages;$i++): ?>
<a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"
class="px-3 py-1 rounded 
<?= $i==$page ? 'bg-indigo-600 text-white' : 'bg-gray-200' ?>">
<?= $i ?>
</a>
<?php endfor; ?>
</div>

</div>

</div>
</body>
</html>
