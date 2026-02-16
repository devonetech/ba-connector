<?php
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Auth.php';

Auth::requireAdmin();

$db = new Database();
$conn = $db->connect();

/* Get PayPal Gateway */
$stmt = $conn->prepare("SELECT * FROM payment_gateways WHERE name='paypal' LIMIT 1");
$stmt->execute();
$paypal = $stmt->fetch(PDO::FETCH_ASSOC);

$config = $paypal && $paypal['config']
    ? json_decode($paypal['config'], true)
    : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $mode = ($_POST['mode'] ?? 'sandbox') === 'live' ? 'live' : 'test';

    $json = json_encode([
        'client_id' => $_POST['client_id'] ?? '',
        'client_secret' => $_POST['client_secret'] ?? ''
    ]);

    $update = $conn->prepare("
        UPDATE payment_gateways 
        SET config=?, is_enabled=?, mode=?
        WHERE name='paypal'
    ");

    $update->execute([
        $json,
        isset($_POST['enabled']) ? 1 : 0,
        $mode
    ]);

    header("Location: paypal.php?success=1");
    exit;
}
?>

<h1 class="text-2xl font-bold mb-6">PayPal Settings</h1>

<?php if(isset($_GET['success'])): ?>
<div class="bg-green-100 text-green-700 p-3 rounded mb-4">
Settings saved successfully.
</div>
<?php endif; ?>

<form method="POST" class="bg-white p-6 rounded shadow w-1/2">

<label class="block mb-2 font-semibold">Enable PayPal</label>
<input type="checkbox" name="enabled"
<?= isset($paypal['is_enabled']) && $paypal['is_enabled'] ? 'checked' : '' ?>>
<br><br>

<label class="block mb-2 font-semibold">Mode</label>
<select name="mode" class="border p-2 rounded w-full mb-4">
<option value="sandbox" <?= ($paypal['mode'] ?? '')=='test'?'selected':'' ?>>Sandbox</option>
<option value="live" <?= ($paypal['mode'] ?? '')=='live'?'selected':'' ?>>Live</option>
</select>

<label class="block mb-2 font-semibold">Client ID</label>
<input type="text" name="client_id"
value="<?= $config['client_id'] ?? '' ?>"
class="border p-2 rounded w-full mb-4">

<label class="block mb-2 font-semibold">Client Secret</label>
<input type="text" name="client_secret"
value="<?= $config['client_secret'] ?? '' ?>"
class="border p-2 rounded w-full mb-6">

<button class="bg-indigo-600 text-white px-6 py-2 rounded">
Save Settings
</button>

</form>
