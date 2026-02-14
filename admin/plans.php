<?php

require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Auth.php';

Auth::requireLogin();

if ($_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$db = new Database();
$conn = $db->connect();

if (isset($_POST['create'])) {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $site_limit = $_POST['site_limit'];
    $duration = $_POST['duration'];
    $billing = $_POST['billing_type'];

    $stmt = $conn->prepare("INSERT INTO plans (name,price,site_limit,duration_days,billing_type) VALUES (?,?,?,?,?)");
    $stmt->execute([$name,$price,$site_limit,$duration,$billing]);
}

$plans = $conn->query("SELECT * FROM plans ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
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
        <li><a href="logout.php">Logout</a></li>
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

<table class="w-full bg-white rounded shadow">
    <tr class="bg-gray-200">
        <th class="p-3 text-left">Name</th>
        <th class="p-3">Price</th>
        <th class="p-3">Sites</th>
        <th class="p-3">Duration</th>
        <th class="p-3">Type</th>
    </tr>

<?php foreach($plans as $plan): ?>
<tr class="border-t">
    <td class="p-3"><?php echo $plan['name']; ?></td>
    <td class="p-3 text-center">$<?php echo $plan['price']; ?></td>
    <td class="p-3 text-center"><?php echo $plan['site_limit']; ?></td>
    <td class="p-3 text-center"><?php echo $plan['duration_days']; ?> days</td>
    <td class="p-3 text-center"><?php echo $plan['billing_type']; ?></td>
</tr>
<?php endforeach; ?>

</table>

</div>
</div>

</body>
</html>
