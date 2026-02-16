<?php
require_once __DIR__ . '/app/config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo APP_NAME; ?> • Features</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <meta name="description" content="BA Connection integrates BridalLive with WooCommerce to sync products, inventory, and pricing with smart scheduling and logs.">
</head>
<body class="bg-gray-50 text-gray-900">

<?php
$__header = __DIR__ . '/partials/site_header.php';
if (file_exists($__header)) {
    include $__header;
} else {
    require_once __DIR__ . '/app/core/Auth.php';
    $isLoggedIn = Auth::check();
    $role = $_SESSION['role'] ?? null;
    ?>
    <header class="bg-white/80 backdrop-blur sticky top-0 z-40 border-b">
      <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
        <a href="/" class="flex items-center gap-2">
          <span class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-indigo-600 text-white text-xl">B</span>
          <span class="text-2xl font-bold text-indigo-700"><?php echo APP_NAME; ?></span>
        </a>
        <nav class="hidden md:flex items-center gap-8 text-sm">
          <a href="/features.php" class="text-gray-700 hover:text-indigo-700">Features</a>
          <a href="/#how" class="text-gray-700 hover:text-indigo-700">How it works</a>
          <a href="/#testimonials" class="text-gray-700 hover:text-indigo-700">Testimonials</a>
          <a href="/#faq" class="text-gray-700 hover:text-indigo-700">FAQ</a>
          <a href="/pricing.php" class="text-gray-700 hover:text-indigo-700">Pricing</a>
        </nav>
        <div class="flex items-center gap-3">
          <?php if($isLoggedIn): ?>
            <?php if($role === 'admin'): ?>
              <a href="/admin/" class="text-gray-700 hover:text-indigo-700">Admin</a>
            <?php else: ?>
              <a href="/dashboard.php" class="text-gray-700 hover:text-indigo-700">Dashboard</a>
            <?php endif; ?>
            <a href="/logout.php" class="hidden sm:inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Logout</a>
          <?php else: ?>
            <a href="/login.php" class="text-gray-700 hover:text-indigo-700">Login</a>
            <a href="/register.php" class="hidden sm:inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Get Started</a>
          <?php endif; ?>
        </div>
      </div>
    </header>
    <?php
}
?>

<section class="bg-gradient-to-b from-indigo-700 to-indigo-500 text-white">
  <div class="max-w-7xl mx-auto px-6 py-20 md:py-28">
    <h1 class="text-4xl md:text-5xl font-extrabold mb-4">BridalLive ↔ WooCommerce, In Sync</h1>
    <p class="text-indigo-100 text-lg max-w-2xl">BA Connection keeps your product catalog, stock, and pricing aligned between BridalLive and WooCommerce—with automation, visibility, and control.</p>
    <div class="mt-8">
      <a href="pricing.php" class="inline-block bg-white text-indigo-700 hover:text-indigo-800 px-6 py-3 rounded-lg font-semibold shadow">See Pricing</a>
    </div>
  </div>
  <div class="border-t border-indigo-400/30"></div>
  <div class="max-w-7xl mx-auto px-6 py-8 grid grid-cols-2 md:grid-cols-4 gap-6 text-indigo-100 text-sm">
    <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 bg-emerald-400 rounded-full"></span> Product & Variations</div>
    <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 bg-emerald-400 rounded-full"></span> Inventory & Pricing</div>
    <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 bg-emerald-400 rounded-full"></span> Schedules & Auto‑Sync</div>
    <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 bg-emerald-400 rounded-full"></span> Logs & Alerts</div>
  </div>
</section>

<section class="py-16">
  <div class="max-w-7xl mx-auto px-6">
    <h2 class="text-3xl md:text-4xl font-bold text-center mb-12">Core Capabilities</h2>
    <div class="grid md:grid-cols-3 gap-6">
      <div class="bg-white rounded-2xl p-8 shadow border">
        <div class="w-12 h-12 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center text-xl mb-4">🔌</div>
        <h3 class="text-xl font-semibold mb-2">One‑Click BridalLive Connect</h3>
        <p class="text-gray-600">Connect your BridalLive API and map to WooCommerce in minutes.</p>
      </div>
      <div class="bg-white rounded-2xl p-8 shadow border">
        <div class="w-12 h-12 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center text-xl mb-4">📦</div>
        <h3 class="text-xl font-semibold mb-2">Product & Attribute Mapping</h3>
        <p class="text-gray-600">Sync titles, descriptions, categories, attributes, and variations with flexible mapping.</p>
      </div>
      <div class="bg-white rounded-2xl p-8 shadow border">
        <div class="w-12 h-12 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center text-xl mb-4">🖼️</div>
        <h3 class="text-xl font-semibold mb-2">Image & Gallery Sync</h3>
        <p class="text-gray-600">Keep product images updated from BridalLive, including galleries.</p>
      </div>
      <div class="bg-white rounded-2xl p-8 shadow border">
        <div class="w-12 h-12 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center text-xl mb-4">📊</div>
        <h3 class="text-xl font-semibold mb-2">Inventory & Price Updates</h3>
        <p class="text-gray-600">Real‑time or scheduled sync for stock levels and pricing changes.</p>
      </div>
      <div class="bg-white rounded-2xl p-8 shadow border">
        <div class="w-12 h-12 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center text-xl mb-4">⏱️</div>
        <h3 class="text-xl font-semibold mb-2">Auto‑Sync Scheduling</h3>
        <p class="text-gray-600">Set sync intervals (e.g., hourly, daily) with safe retries and timeouts.</p>
      </div>
      <div class="bg-white rounded-2xl p-8 shadow border">
        <div class="w-12 h-12 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center text-xl mb-4">🧭</div>
        <h3 class="text-xl font-semibold mb-2">Selective & Bulk Sync</h3>
        <p class="text-gray-600">Run full catalog syncs or target specific collections/brands/SKUs.</p>
      </div>
      <div class="bg-white rounded-2xl p-8 shadow border">
        <div class="w-12 h-12 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center text-xl mb-4">🧩</div>
        <h3 class="text-xl font-semibold mb-2">Conflict Rules</h3>
        <p class="text-gray-600">Choose BridalLive‑overrides or WooCommerce‑preserve for certain fields.</p>
      </div>
      <div class="bg-white rounded-2xl p-8 shadow border">
        <div class="w-12 h-12 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center text-xl mb-4">🪪</div>
        <h3 class="text-xl font-semibold mb-2">License‑Aware Access</h3>
        <p class="text-gray-600">Secure activation and usage limits through your built‑in licensing system.</p>
      </div>
      <div class="bg-white rounded-2xl p-8 shadow border">
        <div class="w-12 h-12 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center text-xl mb-4">🧾</div>
        <h3 class="text-xl font-semibold mb-2">Logs & Notifications</h3>
        <p class="text-gray-600">Detailed sync logs with optional email alerts for failures.</p>
      </div>
    </div>
  </div>
  </section>

<section class="py-16 bg-gradient-to-b from-white to-gray-100">
  <div class="max-w-7xl mx-auto px-6">
    <div class="grid md:grid-cols-2 gap-10 items-center">
      <div>
        <h3 class="text-2xl font-bold mb-3">What gets synced?</h3>
        <ul class="space-y-2 text-gray-700">
          <li>• Product names, descriptions, categories</li>
          <li>• Attributes and variations (sizes, colors, styles)</li>
          <li>• Images and galleries</li>
          <li>• Stock quantities and pricing</li>
          <li>• New product creation and updates</li>
        </ul>
      </div>
      <div class="bg-white rounded-2xl border shadow p-8">
        <h4 class="text-xl font-semibold mb-3">Scheduling Examples</h4>
        <ul class="text-gray-700 space-y-2">
          <li>• Hourly inventory updates</li>
          <li>• Nightly full catalog sync</li>
          <li>• On‑demand manual sync for a brand/SKU</li>
        </ul>
        <p class="text-sm text-gray-500 mt-4">Scheduling depends on your hosting cron availability.</p>
      </div>
    </div>
  </div>
</section>

<section class="py-16">
  <div class="max-w-7xl mx-auto px-6 text-center">
    <div class="bg-indigo-50 border border-indigo-100 rounded-3xl p-12 md:p-16">
      <h3 class="text-3xl md:text-4xl font-bold mb-4">Connect BridalLive to WooCommerce Today</h3>
      <p class="text-gray-700 mb-8">Start syncing products and inventory automatically with BA Connection.</p>
      <div class="flex flex-wrap justify-center gap-4">
        <a href="pricing.php" class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-lg font-semibold">See Pricing</a>
        <a href="register.php" class="bg-white border border-indigo-200 text-indigo-700 hover:bg-indigo-50 px-8 py-3 rounded-lg font-semibold">Create Account</a>
      </div>
    </div>
  </div>
</section>

</body>
</html>
