<?php
require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/core/Database.php';

$db = new Database();
$conn = $db->connect();

/* Fetch active features (up to 10 for display) */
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

$features = $conn->query("SELECT * FROM features WHERE active=1 ORDER BY sort, id LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
$plans = $conn->query("SELECT * FROM plans ORDER BY price ASC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900 overflow-x-hidden">

<?php
$__header = __DIR__ . '/partials/site_header.php';
if (file_exists($__header)) include $__header;
?>

<section class="bg-gradient-to-b from-indigo-700 to-indigo-500 text-white">
    <div class="max-w-7xl mx-auto px-6 py-20 md:py-28 text-center">
        <h1 class="text-4xl md:text-5xl font-extrabold mb-4">Simple, Transparent Pricing</h1>
        <p class="text-indigo-100 text-lg">Choose the plan that fits your plugin business. No hidden fees.</p>
    </div>
</section>

<div class="max-w-7xl mx-auto py-16 px-6">

<div class="text-center mb-10">
    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-sm font-semibold">✔ Included • ✖ Not Included</div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 md:gap-8">

<?php foreach($plans as $plan): ?>

<?php
    $map_stmt = $conn->prepare("
        SELECT pf.feature_id, pf.included
        FROM plan_features pf
        JOIN features f ON f.id = pf.feature_id AND f.active=1
        WHERE pf.plan_id=?
    ");
    $map_stmt->execute([$plan['id']]);
    $inc_map = [];
    foreach($map_stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $inc_map[(int)$row['feature_id']] = (int)$row['included'];
    }
?>

<div class="bg-white rounded-2xl shadow border overflow-hidden flex flex-col">
    <div class="p-8 text-center bg-gradient-to-b from-white to-gray-50">
        <h2 class="text-2xl font-bold mb-2"><?php echo htmlspecialchars($plan['name']); ?></h2>
        <div class="text-5xl font-extrabold text-indigo-600 mb-2">$<?php echo htmlspecialchars($plan['price']); ?></div>
        <div class="text-gray-500 text-sm">
            <?php echo (int)$plan['site_limit']; ?> Sites • <?php echo (int)$plan['duration_days']; ?> Days
        </div>
    </div>

    <ul class="px-8 py-6 space-y-3 flex-1">
        <?php if(empty($features)): ?>
            <li class="text-gray-500">No features configured yet.</li>
        <?php else: ?>
            <?php foreach($features as $f): 
                $fid = (int)$f['id'];
                $included = $inc_map[$fid] ?? 0;
            ?>
            <li class="flex items-start gap-3 text-sm">
                <span class="inline-flex w-6 h-6 items-center justify-center rounded-full <?= $included ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' ?>">
                    <?= $included ? '✔' : '✖' ?>
                </span>
                <span class="<?= $included ? 'text-gray-800' : 'text-gray-500 line-through' ?>">
                    <?= htmlspecialchars($f['name']) ?>
                </span>
            </li>
            <?php endforeach; ?>
        <?php endif; ?>
    </ul>

    <div class="p-8 pt-0">
        <a href="checkout.php?plan_id=<?php echo (int)$plan['id']; ?>" 
           class="block text-center bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-semibold">
           Choose Plan
        </a>
    </div>

    </div>

<?php endforeach; ?>

</div>

</div>

</body>
</html>
