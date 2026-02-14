<?php
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Auth.php';

Auth::requireAdmin();

$db = new Database();
$conn = $db->connect();

$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $mode = $_POST['mode'] ?? 'test';
    $test_pk = $_POST['test_pk'] ?? '';
    $test_sk = $_POST['test_sk'] ?? '';
    $live_pk = $_POST['live_pk'] ?? '';
    $live_sk = $_POST['live_sk'] ?? '';
    $webhook = $_POST['webhook_secret'] ?? '';

    $stmt = $conn->prepare("UPDATE stripe_settings 
        SET mode=?, 
            test_publishable_key=?, 
            test_secret_key=?, 
            live_publishable_key=?, 
            live_secret_key=?, 
            webhook_secret=? 
        WHERE id=1");

    $stmt->execute([$mode,$test_pk,$test_sk,$live_pk,$live_sk,$webhook]);

    $success = true;
}

$settings = $conn->query("SELECT * FROM stripe_settings WHERE id=1")->fetch(PDO::FETCH_ASSOC);
?>

<?php include 'partials/header.php'; ?>
<?php include 'partials/sidebar.php'; ?>

<div class="flex-1 p-10">

<h1 class="text-3xl font-bold mb-8">Stripe Settings</h1>

<?php if($success): ?>
<div class="mb-6 p-4 bg-green-100 text-green-700 rounded-lg">
Stripe settings updated successfully.
</div>
<?php endif; ?>

<div class="bg-white p-8 rounded-xl shadow max-w-3xl">

<form method="POST" class="space-y-6">

<!-- Mode -->
<div>
<label class="block font-semibold mb-2">Mode</label>
<select name="mode" class="w-full border p-3 rounded">
    <option value="test" <?= $settings['mode']=='test' ? 'selected' : '' ?>>Test Mode</option>
    <option value="live" <?= $settings['mode']=='live' ? 'selected' : '' ?>>Live Mode</option>
</select>
</div>

<hr>

<h2 class="text-lg font-semibold">Test Keys</h2>

<div>
<label class="block mb-2">Test Publishable Key</label>
<input type="text" name="test_pk"
value="<?= htmlspecialchars($settings['test_publishable_key'] ?? '') ?>"
class="w-full border p-3 rounded">
</div>

<div>
<label class="block mb-2">Test Secret Key</label>
<input type="password" name="test_sk"
value="<?= htmlspecialchars($settings['test_secret_key'] ?? '') ?>"
class="w-full border p-3 rounded">
</div>

<hr>

<h2 class="text-lg font-semibold">Live Keys</h2>

<div>
<label class="block mb-2">Live Publishable Key</label>
<input type="text" name="live_pk"
value="<?= htmlspecialchars($settings['live_publishable_key'] ?? '') ?>"
class="w-full border p-3 rounded">
</div>

<div>
<label class="block mb-2">Live Secret Key</label>
<input type="password" name="live_sk"
value="<?= htmlspecialchars($settings['live_secret_key'] ?? '') ?>"
class="w-full border p-3 rounded">
</div>

<hr>

<h2 class="text-lg font-semibold">Webhook</h2>

<div>
<label class="block mb-2">Webhook Secret</label>
<input type="text" name="webhook_secret"
value="<?= htmlspecialchars($settings['webhook_secret'] ?? '') ?>"
class="w-full border p-3 rounded">
</div>

<div class="pt-4">
<button type="submit"
class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-semibold">
Save Settings
</button>
</div>

</form>
</div>

</div>
</div>
</body>
</html>
