<?php

require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Auth.php';

Auth::requireAdmin();

$db = new Database();
$conn = $db->connect();

/* Ensure features tables exist */
$conn->exec("
CREATE TABLE IF NOT EXISTS features (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  sort INT DEFAULT 0,
  active TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

$conn->exec("
CREATE TABLE IF NOT EXISTS plan_features (
  plan_id INT NOT NULL,
  feature_id INT NOT NULL,
  included TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (plan_id, feature_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

if (isset($_POST['create'])) {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $site_limit = $_POST['site_limit'];
    $duration = $_POST['duration'];
    $billing = $_POST['billing_type'];

    $stmt = $conn->prepare("INSERT INTO plans (name,price,site_limit,duration_days,billing_type) VALUES (?,?,?,?,?)");
    $stmt->execute([$name,$price,$site_limit,$duration,$billing]);
}

/* Update Plan */
if (isset($_POST['update_plan'])) {
    $plan_id = (int)$_POST['plan_id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $site_limit = $_POST['site_limit'];
    $duration = $_POST['duration_days'];
    $billing = $_POST['billing_type'];

    $stmt = $conn->prepare("
        UPDATE plans 
        SET name=?, price=?, site_limit=?, duration_days=?, billing_type=?
        WHERE id=?
    ");
    $stmt->execute([$name, $price, $site_limit, $duration, $billing, $plan_id]);
    header("Location: plans.php?edit=".$plan_id."&updated=1");
    exit;
}

/* Delete Plan */
if (isset($_POST['delete_plan'])) {
    $plan_id = (int)$_POST['plan_id'];
    $delMap = $conn->prepare("DELETE FROM plan_features WHERE plan_id=?");
    $delMap->execute([$plan_id]);
    $delPlan = $conn->prepare("DELETE FROM plans WHERE id=?");
    $delPlan->execute([$plan_id]);
    header("Location: plans.php?deleted=1");
    exit;
}

/* Add Feature */
if (isset($_POST['add_feature'])) {
    $fname = trim($_POST['feature_name']);
    if ($fname !== '') {
        $sort = (int)($_POST['sort'] ?? 0);
        $stmt = $conn->prepare("INSERT INTO features (name, sort, active) VALUES (?,?,1)");
        $stmt->execute([$fname, $sort]);
    }
}

/* Toggle Feature Active */
if (isset($_POST['toggle_feature'])) {
    $fid = (int)$_POST['feature_id'];
    $conn->exec("UPDATE features SET active = 1 - active WHERE id = {$fid}");
}

/* Save Plan Feature Mapping */
if (isset($_POST['save_plan_features'])) {
    $plan_id = (int)$_POST['plan_id'];
    $features = $conn->query("SELECT id FROM features ORDER BY sort, id")->fetchAll(PDO::FETCH_COLUMN);

    $del = $conn->prepare("DELETE FROM plan_features WHERE plan_id=?");
    $del->execute([$plan_id]);

    $ins = $conn->prepare("INSERT INTO plan_features (plan_id, feature_id, included) VALUES (?,?,?)");

    foreach ($features as $fid) {
        $included = isset($_POST['feature_'.$fid]) ? 1 : 0;
        $ins->execute([$plan_id, $fid, $included]);
    }
    header("Location: plans.php?edit=".$plan_id."&saved=1");
    exit;
}

$plans = $conn->query("SELECT * FROM plans ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$features = $conn->query("SELECT * FROM features ORDER BY sort, id")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex">

<div class="w-64 bg-gray-900 text-white min-h-screen p-6">
    <h2 class="text-xl font-bold mb-8">BA Connector Admin</h2>
    <ul class="space-y-4">
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="plans.php">Plans</a></li>
        <li><a href="../logout.php">Logout</a></li>
    </ul>
</div>

<div class="flex-1 p-10">

<h1 class="text-3xl font-bold mb-6">Manage Plans</h1>

<form method="POST" class="bg-white p-6 rounded shadow mb-10 grid grid-cols-2 gap-4">
    <input name="name" placeholder="Plan Name" required class="p-2 border rounded">
    <input name="price" placeholder="Price (USD)" required class="p-2 border rounded">
    <input name="site_limit" placeholder="Site Limit" required class="p-2 border rounded">
    <input name="duration" placeholder="Duration (days)" required class="p-2 border rounded">

    <select name="billing_type" class="p-2 border rounded">
        <option value="subscription">Subscription</option>
        <option value="one_time">One Time</option>
    </select>

    <button name="create" class="bg-indigo-600 text-white p-2 rounded">Create Plan</button>
</form>

<!-- Global Features -->
<div class="bg-white p-6 rounded shadow mb-10">
    <h2 class="text-xl font-semibold mb-4">Features (Global)</h2>
    <form method="POST" class="flex items-end gap-4 mb-6">
        <div class="flex-1">
            <label class="block mb-1 text-sm text-gray-600">Feature name</label>
            <input name="feature_name" class="w-full p-2 border rounded" placeholder="e.g., Automatic Updates">
        </div>
        <div class="w-32">
            <label class="block mb-1 text-sm text-gray-600">Sort</label>
            <input name="sort" type="number" value="0" class="w-full p-2 border rounded">
        </div>
        <button name="add_feature" class="bg-indigo-600 text-white px-4 py-2 rounded">Add Feature</button>
    </form>

    <?php if(empty($features)): ?>
        <div class="text-gray-500">No features added yet.</div>
    <?php else: ?>
    <table class="w-full">
        <tr class="text-left text-sm text-gray-600">
            <th class="p-2">Name</th>
            <th class="p-2 text-center">Sort</th>
            <th class="p-2 text-center">Active</th>
            <th class="p-2 text-right"></th>
        </tr>
        <?php foreach($features as $f): ?>
        <tr class="border-t">
            <td class="p-2"><?= htmlspecialchars($f['name']) ?></td>
            <td class="p-2 text-center"><?= (int)$f['sort'] ?></td>
            <td class="p-2 text-center">
                <span class="inline-block px-2 py-1 text-xs rounded <?= $f['active'] ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-200 text-gray-700' ?>">
                    <?= $f['active'] ? 'Active' : 'Disabled' ?>
                </span>
            </td>
            <td class="p-2 text-right">
                <form method="POST" class="inline">
                    <input type="hidden" name="feature_id" value="<?= (int)$f['id'] ?>">
                    <button name="toggle_feature" class="text-indigo-600 hover:underline text-sm">Toggle</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>
</div>

<table class="w-full bg-white rounded shadow">
    <tr class="bg-gray-200">
        <th class="p-3 text-left">Name</th>
        <th class="p-3">Price</th>
        <th class="p-3">Sites</th>
        <th class="p-3">Duration</th>
        <th class="p-3">Type</th>
        <th class="p-3"></th>
    </tr>

<?php foreach($plans as $plan): ?>
<tr class="border-t">
    <td class="p-3">
        <a href="plans.php?edit=<?= (int)$plan['id'] ?>" class="text-indigo-700 hover:underline">
            <?php echo htmlspecialchars($plan['name']); ?>
        </a>
    </td>
    <td class="p-3 text-center">$<?php echo $plan['price']; ?></td>
    <td class="p-3 text-center"><?php echo $plan['site_limit']; ?></td>
    <td class="p-3 text-center"><?php echo $plan['duration_days']; ?> days</td>
    <td class="p-3 text-center"><?php echo $plan['billing_type']; ?></td>
    <td class="p-3 text-right">
        <a href="plans.php?edit=<?= (int)$plan['id'] ?>" class="text-indigo-600 hover:underline text-sm">Edit Features</a>
    </td>
</tr>
<?php endforeach; ?>

</table>

<?php if(isset($_GET['edit'])): 
    $edit_id = (int)$_GET['edit'];
    $pstmt = $conn->prepare("SELECT * FROM plans WHERE id=?");
    $pstmt->execute([$edit_id]);
    $edit_plan = $pstmt->fetch(PDO::FETCH_ASSOC);
    if ($edit_plan):
        $map_stmt = $conn->prepare("SELECT feature_id, included FROM plan_features WHERE plan_id=?");
        $map_stmt->execute([$edit_id]);
        $map = [];
        foreach($map_stmt->fetchAll(PDO::FETCH_ASSOC) as $row){ $map[(int)$row['feature_id']] = (int)$row['included']; }
?>
<div class="mt-10 bg-white p-6 rounded shadow">
    <h2 class="text-xl font-semibold mb-4">Edit Plan</h2>
    <?php if(isset($_GET['updated'])): ?>
        <div class="mb-4 text-emerald-700 bg-emerald-100 p-2 rounded">Plan updated.</div>
    <?php endif; ?>
    <form method="POST" class="grid md:grid-cols-2 gap-4 mb-6">
        <input type="hidden" name="plan_id" value="<?= (int)$edit_plan['id'] ?>">
        <div>
            <label class="block text-sm mb-1">Name</label>
            <input name="name" value="<?= htmlspecialchars($edit_plan['name']) ?>" class="w-full p-2 border rounded">
        </div>
        <div>
            <label class="block text-sm mb-1">Price (USD)</label>
            <input name="price" value="<?= htmlspecialchars($edit_plan['price']) ?>" class="w-full p-2 border rounded">
        </div>
        <div>
            <label class="block text-sm mb-1">Site Limit</label>
            <input name="site_limit" value="<?= (int)$edit_plan['site_limit'] ?>" class="w-full p-2 border rounded">
        </div>
        <div>
            <label class="block text-sm mb-1">Duration (days)</label>
            <input name="duration_days" value="<?= (int)$edit_plan['duration_days'] ?>" class="w-full p-2 border rounded">
        </div>
        <div>
            <label class="block text-sm mb-1">Billing Type</label>
            <select name="billing_type" class="w-full p-2 border rounded">
                <option value="subscription" <?= $edit_plan['billing_type']=='subscription'?'selected':'' ?>>Subscription</option>
                <option value="one_time" <?= $edit_plan['billing_type']=='one_time'?'selected':'' ?>>One Time</option>
            </select>
        </div>
        <div class="flex items-end gap-3">
            <button name="update_plan" class="bg-indigo-600 text-white px-6 py-2 rounded">Save Plan</button>
            <button name="delete_plan" class="bg-red-600 text-white px-6 py-2 rounded" onclick="return confirm('Delete this plan? This will remove its feature mapping.');">Delete Plan</button>
        </div>
    </form>
    <h2 class="text-xl font-semibold mb-4">Edit Features for: <span class="font-bold"><?= htmlspecialchars($edit_plan['name']) ?></span></h2>
    <?php if(isset($_GET['saved'])): ?>
        <div class="mb-4 text-emerald-700 bg-emerald-100 p-2 rounded">Saved.</div>
    <?php endif; ?>
    <?php if(empty($features)): ?>
        <div class="text-gray-500">No features available. Add some above first.</div>
    <?php else: ?>
    <form method="POST" class="grid md:grid-cols-2 gap-4">
        <input type="hidden" name="plan_id" value="<?= (int)$edit_plan['id'] ?>">
        <?php foreach($features as $f): 
            if(!$f['active']) continue;
            $fid = (int)$f['id'];
            $checked = isset($map[$fid]) ? (bool)$map[$fid] : false;
        ?>
        <label class="flex items-center gap-3 border rounded p-3">
            <input type="checkbox" name="feature_<?= $fid ?>" <?= $checked ? 'checked' : '' ?>>
            <span><?= htmlspecialchars($f['name']) ?></span>
        </label>
        <?php endforeach; ?>
        <div class="md:col-span-2">
            <button name="save_plan_features" class="bg-indigo-600 text-white px-6 py-2 rounded">Save Features</button>
        </div>
    </form>
    <?php endif; ?>
</div>
<?php endif; endif; ?>

</div>
</div>

</body>
</html>
