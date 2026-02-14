<?php
require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/core/Database.php';

$db = new Database();
$conn = $db->connect();

$plans = $conn->query("SELECT * FROM plans ORDER BY price ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-6xl mx-auto py-16 px-6">

<h1 class="text-4xl font-bold text-center mb-12">Pricing</h1>

<div class="grid md:grid-cols-3 gap-8">

<?php foreach($plans as $plan): ?>

<div class="bg-white rounded-xl shadow p-8 text-center">

    <h2 class="text-2xl font-bold mb-4"><?php echo $plan['name']; ?></h2>

    <div class="text-4xl font-bold text-indigo-600 mb-4">
        $<?php echo $plan['price']; ?>
    </div>

    <p class="mb-2"><?php echo $plan['site_limit']; ?> Sites</p>
    <p class="mb-6"><?php echo $plan['duration_days']; ?> Days</p>

    <a href="checkout.php?plan_id=<?php echo $plan['id']; ?>" 
       class="bg-indigo-600 text-white px-6 py-3 rounded-lg block">
       Buy Now
    </a>

</div>

<?php endforeach; ?>

</div>

</div>

</body>
</html>
