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

<a href="?tab=email"
class="<?= $tab=='email' ? 'font-bold text-indigo-600' : 'text-gray-600' ?>">
Email
</a>

<a href="?tab=system"
class="<?= $tab=='system' ? 'font-bold text-indigo-600' : 'text-gray-600' ?>">
System Info
</a>

<a href="?tab=security"
class="<?= $tab=='security' ? 'font-bold text-indigo-600' : 'text-gray-600' ?>">
Security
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
   EMAIL TAB
if ($tab == 'email'):


$conn->exec("
CREATE TABLE IF NOT EXISTS email_settings (
    id INT PRIMARY KEY DEFAULT 1,
    provider VARCHAR(20) NOT NULL DEFAULT 'smtp',
    is_enabled TINYINT(1) NOT NULL DEFAULT 1,
    config TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['send_test'])) {
        require_once __DIR__ . '/../app/core/Helper.php';
        $test_email = trim($_POST['test_email'] ?? '');
        if ($test_email && filter_var($test_email, FILTER_VALIDATE_EMAIL)) {
            $sent = Helper::sendMail($test_email, "Test Email - " . APP_NAME, "<p>This is a test email from ".APP_NAME.".</p>");
            if ($sent) {
                echo "<div class='mb-4 text-green-600 font-semibold'>Test email sent to ".htmlspecialchars($test_email)."</div>";
            } else {
                echo "<div class='mb-4 text-red-600 font-semibold'>Failed to send test email. Check your provider configuration.</div>";
            }
        } else {
            echo "<div class='mb-4 text-red-600 font-semibold'>Enter a valid test email address.</div>";
        }
    } else {
        $provider = $_POST['provider'] ?? 'smtp';
        $is_enabled = isset($_POST['is_enabled']) ? 1 : 0;
        $config = [];
        $config['from_name']  = $_POST['from_name'] ?? APP_NAME;
        $config['from_email'] = $_POST['from_email'] ?? '';
        $config['reply_to']   = $_POST['reply_to'] ?? '';
        if ($provider === 'brevo') {
            $config['api_key'] = $_POST['brevo_api_key'] ?? '';
        } else {
            $config['host'] = $_POST['smtp_host'] ?? '';
            $config['port'] = $_POST['smtp_port'] ?? '';
            $config['username'] = $_POST['smtp_username'] ?? '';
            $config['password'] = $_POST['smtp_password'] ?? '';
            $config['encryption'] = $_POST['smtp_encryption'] ?? '';
            $config['region'] = $_POST['ses_region'] ?? '';
        }
        $json = json_encode($config);
        $exists = $conn->query("SELECT COUNT(*) FROM email_settings WHERE id=1")->fetchColumn();
        if ($exists) {
            $stmt = $conn->prepare("UPDATE email_settings SET provider=?, is_enabled=?, config=? WHERE id=1");
            $stmt->execute([$provider, $is_enabled, $json]);
        } else {
            $stmt = $conn->prepare("INSERT INTO email_settings (id, provider, is_enabled, config) VALUES (1,?,?,?)");
            $stmt->execute([$provider, $is_enabled, $json]);
        }
        echo "<div class='mb-4 text-green-600 font-semibold'>Email settings saved</div>";
    }
}

$row = $conn->query("SELECT * FROM email_settings WHERE id=1")->fetch(PDO::FETCH_ASSOC);
$provider = $row['provider'] ?? 'smtp';
$cfg = json_decode($row['config'] ?? '{}', true);
?>

<div class="bg-white p-8 rounded shadow max-w-4xl space-y-6">

<form method="POST" class="space-y-6">

<div class="flex items-center gap-4">
    <label class="font-semibold">Enable Email</label>
    <input type="checkbox" name="is_enabled" <?= ($row['is_enabled'] ?? 0) ? 'checked' : '' ?>>
</div>

<div>
    <label class="block mb-2">Provider (choose one)</label>
    <div class="flex flex-col gap-2">
        <label class="inline-flex items-center gap-2">
            <input type="radio" name="provider" value="smtp" <?= $provider==='smtp'?'checked':'' ?>>
            <span>SMTP</span>
        </label>
        <label class="inline-flex items-center gap-2">
            <input type="radio" name="provider" value="ses" <?= $provider==='ses'?'checked':'' ?>>
            <span>Amazon SES</span>
        </label>
        <label class="inline-flex items-center gap-2">
            <input type="radio" name="provider" value="brevo" <?= $provider==='brevo'?'checked':'' ?>>
            <span>Brevo API</span>
        </label>
    </div>
    <p class="text-sm text-gray-500 mt-1">Only the selected provider will be used when email is enabled.</p>
</div>

<div class="grid md:grid-cols-2 gap-4">
    <div>
        <label class="block mb-2">From Name</label>
        <input name="from_name" value="<?= htmlspecialchars($cfg['from_name'] ?? APP_NAME) ?>" class="border px-4 py-2 rounded w-full">
    </div>
    <div>
        <label class="block mb-2">From Email</label>
        <input name="from_email" value="<?= htmlspecialchars($cfg['from_email'] ?? '') ?>" class="border px-4 py-2 rounded w-full">
    </div>
</div>

<div>
    <label class="block mb-2">Reply-To (optional)</label>
    <input name="reply_to" value="<?= htmlspecialchars($cfg['reply_to'] ?? '') ?>" class="border px-4 py-2 rounded w-full">
</div>

<div class="border-t pt-4" data-provider-fields="smtp ses">
    <h3 class="font-semibold mb-2">SMTP / SES</h3>
    <div class="grid md:grid-cols-2 gap-4">
        <div>
            <label class="block mb-2">SMTP Host</label>
            <input name="smtp_host" value="<?= htmlspecialchars($cfg['host'] ?? '') ?>" class="border px-4 py-2 rounded w-full">
        </div>
        <div>
            <label class="block mb-2">SMTP Port</label>
            <input name="smtp_port" value="<?= htmlspecialchars($cfg['port'] ?? '') ?>" class="border px-4 py-2 rounded w-full">
        </div>
        <div>
            <label class="block mb-2">SMTP Username</label>
            <input name="smtp_username" value="<?= htmlspecialchars($cfg['username'] ?? '') ?>" class="border px-4 py-2 rounded w-full">
        </div>
        <div>
            <label class="block mb-2">SMTP Password</label>
            <input name="smtp_password" type="password" value="<?= htmlspecialchars($cfg['password'] ?? '') ?>" class="border px-4 py-2 rounded w-full">
        </div>
        <div>
            <label class="block mb-2">Encryption</label>
            <select name="smtp_encryption" class="border px-4 py-2 rounded w-full">
                <option value="" <?= empty($cfg['encryption'])?'selected':'' ?>>None</option>
                <option value="tls" <?= ($cfg['encryption'] ?? '')==='tls'?'selected':'' ?>>TLS</option>
                <option value="ssl" <?= ($cfg['encryption'] ?? '')==='ssl'?'selected':'' ?>>SSL</option>
            </select>
        </div>
        <div>
            <label class="block mb-2">SES Region (optional)</label>
            <input name="ses_region" value="<?= htmlspecialchars($cfg['region'] ?? '') ?>" class="border px-4 py-2 rounded w-full">
        </div>
    </div>
</div>

<div class="border-t pt-4" data-provider-fields="brevo">
    <h3 class="font-semibold mb-2">Brevo API</h3>
    <div>
        <label class="block mb-2">Brevo API Key</label>
        <input name="brevo_api_key" value="<?= htmlspecialchars($cfg['api_key'] ?? '') ?>" class="border px-4 py-2 rounded w-full">
    </div>
</div>

<div class="pt-4">
    <button class="bg-indigo-600 text-white px-6 py-2 rounded">Save Email Settings</button>
</div>

</form>

<div class="bg-white p-6 rounded shadow max-w-4xl mt-6">
    <h3 class="font-semibold mb-3">Send Test Email</h3>
    <form method="POST" class="flex items-end gap-4">
        <div class="flex-1">
            <label class="block mb-2">Test Recipient Email</label>
            <input name="test_email" type="email" placeholder="you@example.com" class="border px-4 py-2 rounded w-full">
        </div>
        <div>
            <button class="bg-gray-800 text-white px-6 py-2 rounded" name="send_test" value="1">Send Test Email</button>
        </div>
    </form>
    <p class="text-sm text-gray-500 mt-2">Sends using the currently saved provider and settings.</p>
</div>

<script>
(function(){
  function updateVisibility() {
    var provider = (document.querySelector('input[name="provider"]:checked')||{}).value || 'smtp';
    document.querySelectorAll('[data-provider-fields]').forEach(function(section){
      var set = (section.getAttribute('data-provider-fields')||'').split(/\s+/);
      if (set.indexOf(provider) !== -1) {
        section.style.display = '';
      } else {
        section.style.display = 'none';
      }
    });
  }
  document.querySelectorAll('input[name="provider"]').forEach(function(r){
    r.addEventListener('change', updateVisibility);
  });
  updateVisibility();
})();
</script>
</div>

<?php endif; ?>


<?php
/* =========================
   SECURITY TAB
========================= */
if ($tab == 'security'):
    $conn->exec("
    CREATE TABLE IF NOT EXISTS captcha_settings (
        id INT PRIMARY KEY DEFAULT 1,
        is_enabled TINYINT(1) NOT NULL DEFAULT 0,
        provider VARCHAR(20) NOT NULL DEFAULT 'recaptcha',
        site_key VARCHAR(255) DEFAULT NULL,
        secret_key VARCHAR(255) DEFAULT NULL,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $enabled = isset($_POST['captcha_enabled']) ? 1 : 0;
        $provider = $_POST['captcha_provider'] ?? 'recaptcha';
        $site = trim($_POST['captcha_site_key'] ?? '');
        $secret = trim($_POST['captcha_secret_key'] ?? '');
        $exists = $conn->query("SELECT COUNT(*) FROM captcha_settings WHERE id=1")->fetchColumn();
        if ($exists) {
            $s = $conn->prepare("UPDATE captcha_settings SET is_enabled=?, provider=?, site_key=?, secret_key=? WHERE id=1");
            $s->execute([$enabled, $provider, $site, $secret]);
        } else {
            $s = $conn->prepare("INSERT INTO captcha_settings (id, is_enabled, provider, site_key, secret_key) VALUES (1,?,?,?,?)");
            $s->execute([$enabled, $provider, $site, $secret]);
        }
        echo "<div class='mb-4 text-green-600 font-semibold'>Captcha settings saved</div>";
    }
    $row = $conn->query("SELECT * FROM captcha_settings WHERE id=1")->fetch(PDO::FETCH_ASSOC);
?>
<div class="bg-white p-8 rounded shadow max-w-3xl">
  <h2 class="text-xl font-semibold mb-6">Captcha</h2>
  <form method="POST" class="space-y-4">
    <div class="flex items-center gap-3">
      <label class="font-semibold">Enable Captcha</label>
      <input type="checkbox" name="captcha_enabled" <?= ($row['is_enabled'] ?? 0) ? 'checked' : '' ?>>
    </div>
    <div>
      <label class="block mb-2">Provider</label>
      <select name="captcha_provider" class="border px-4 py-2 rounded w-full">
        <option value="recaptcha" <?= ($row['provider'] ?? 'recaptcha')==='recaptcha'?'selected':'' ?>>Google reCAPTCHA v2</option>
      </select>
    </div>
    <div>
      <label class="block mb-2">Site Key</label>
      <input name="captcha_site_key" value="<?= htmlspecialchars($row['site_key'] ?? '') ?>" class="border px-4 py-2 rounded w-full">
    </div>
    <div>
      <label class="block mb-2">Secret Key</label>
      <input name="captcha_secret_key" value="<?= htmlspecialchars($row['secret_key'] ?? '') ?>" class="border px-4 py-2 rounded w-full">
    </div>
    <button class="bg-indigo-600 text-white px-6 py-2 rounded">Save</button>
  </form>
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
