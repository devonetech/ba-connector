<?php
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/core/Database.php';

Auth::requireAdmin();

$db = new Database();
$conn = $db->connect();

include 'partials/header.php';
include 'partials/sidebar.php';

$tab = $_GET['tab'] ?? 'payments';
?>

<div class="flex-1 p-10">

<h1 class="text-3xl font-bold mb-8">Settings</h1>

<!-- Tabs -->
<div class="mb-8 flex gap-6 border-b pb-4">

<a href="?tab=payments"
class="<?= $tab=='payments' ? 'font-bold text-indigo-600' : 'text-gray-600' ?>">
Payment Methods
</a>

<a href="?tab=license"
class="<?= $tab=='license' ? 'font-bold text-indigo-600' : 'text-gray-600' ?>">
License System
</a>

<a href="?tab=system"
class="<?= $tab=='system' ? 'font-bold text-indigo-600' : 'text-gray-600' ?>">
System Info
</a>

</div>

<?php
/* =========================
   PAYMENT METHODS TAB
========================= */
if ($tab == 'payments'):

/* Handle Save */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $gateway = $_POST['gateway'];
    $enabled = isset($_POST['is_enabled']) ? 1 : 0;
    $mode = $_POST['mode'];

    /* Build config based on gateway */
if ($gateway === 'paypal') {

    $config = json_encode([
        'client_id'     => $_POST['public_key'] ?? '',
        'client_secret' => $_POST['secret_key'] ?? ''
    ]);

} else {

    // Stripe (and future gateways using key/secret)
    $config = json_encode([
        'public_key'  => $_POST['public_key'] ?? '',
        'secret_key'  => $_POST['secret_key'] ?? '',
        'webhook'     => $_POST['webhook'] ?? ''
    ]);
}


    $stmt = $conn->prepare("
        UPDATE payment_gateways
        SET is_enabled=?, mode=?, config=?
        WHERE name=?
    ");

    $stmt->execute([$enabled, $mode, $config, $gateway]);

    echo "<div class='mb-4 text-green-600 font-semibold'>Gateway Updated</div>";
}

/* Fetch gateways */
$gateways = $conn->query("SELECT * FROM payment_gateways")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="space-y-8">

<?php foreach($gateways as $gw): 
$config = json_decode($gw['config'] ?? '{}', true);
?>

<div class="bg-white p-8 rounded shadow max-w-4xl">

<h2 class="text-xl font-semibold mb-6 capitalize">
<?= $gw['name'] ?> Settings
</h2>

<form method="POST" class="space-y-6">

<input type="hidden" name="gateway" value="<?= $gw['name'] ?>">

<div class="flex items-center gap-4">
<label class="font-semibold">Enable</label>
<input type="checkbox" name="is_enabled"
<?= $gw['is_enabled'] ? 'checked' : '' ?>>
</div>

<div>
<label class="block mb-2">Mode</label>
<select name="mode" class="border px-4 py-2 rounded w-full">
<option value="test" <?= $gw['mode']=='test'?'selected':'' ?>>Test</option>
<option value="live" <?= $gw['mode']=='live'?'selected':'' ?>>Live</option>
</select>
</div>

<div>
<label class="block mb-2">Public Key / Client ID</label>
<input name="public_key"
value="<?= htmlspecialchars($config['public_key'] ?? '') ?>"
class="border px-4 py-2 rounded w-full">
</div>

<div>
<label class="block mb-2">Secret Key</label>
<input name="secret_key"
value="<?= htmlspecialchars($config['secret_key'] ?? '') ?>"
class="border px-4 py-2 rounded w-full">
</div>

<div>
<label class="block mb-2">Webhook Secret</label>
<input name="webhook"
value="<?= htmlspecialchars($config['webhook'] ?? '') ?>"
class="border px-4 py-2 rounded w-full">
</div>

<button class="bg-indigo-600 text-white px-6 py-2 rounded">
Save <?= ucfirst($gw['name']) ?>
</button>

</form>

</div>

<?php endforeach; ?>

</div>

<?php endif; ?>


<?php
/* =========================
   LICENSE SYSTEM TAB
========================= */
if ($tab == 'license'):

$cron_path = $_SERVER['DOCUMENT_ROOT'] . "/cron/license-expiry.php";
?>

<div class="bg-white p-8 rounded shadow max-w-4xl">

<h2 class="text-xl font-semibold mb-6">License Expiry Cron</h2>

<p class="mb-4 text-gray-600">
Run this cron once per day to automatically expire licenses.
</p>

<div class="bg-gray-100 p-4 rounded font-mono text-sm break-all mb-4">
/usr/bin/php <?= $cron_path ?>
</div>

<div class="bg-gray-100 p-4 rounded font-mono text-sm">
0 2 * * *
</div>

</div>

<?php endif; ?>

<?php
/* =========================
   SYSTEM INFO TAB
========================= */
if ($tab == 'system'):
?>

<div class="bg-white p-8 rounded shadow max-w-4xl space-y-4">

<h2 class="text-xl font-semibold mb-4">System Information</h2>

<p><strong>PHP Version:</strong> <?= phpversion() ?></p>
<p><strong>Server Software:</strong> <?= $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown' ?></p>
<p><strong>Document Root:</strong> <?= $_SERVER['DOCUMENT_ROOT'] ?></p>

</div>

<?php endif; ?>

</div>

</div>
</body>
</html>
