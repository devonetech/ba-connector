<?php
require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/core/Auth.php';
$isLoggedIn = Auth::check();
$role = $_SESSION['role'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo APP_NAME; ?> • Home</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-b from-indigo-50 to-white text-gray-900 overflow-x-hidden">
<?php
$__header = __DIR__ . '/partials/site_header.php';
if (file_exists($__header)) {
    include $__header;
} else {
?>
<header class="bg-white/80 backdrop-blur sticky top-0 z-40 border-b">
  <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
    <a href="/" class="flex items-center gap-2">
      <span class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-indigo-600 text-white text-xl">B</span>
      <span class="text-2xl font-bold text-indigo-700"><?php echo APP_NAME; ?></span>
    </a>
    <nav class="hidden md:flex items-center gap-8 text-sm">
      <a href="/" class="text-gray-700 hover:text-indigo-700">Home</a>
      <a href="features.php" class="text-gray-700 hover:text-indigo-700">Features</a>
      <a href="#how" class="text-gray-700 hover:text-indigo-700">How it works</a>
      <a href="pricing.php" class="text-gray-700 hover:text-indigo-700">Pricing</a>
      <a href="#testimonials" class="text-gray-700 hover:text-indigo-700">Testimonials</a>
      <a href="#faq" class="text-gray-700 hover:text-indigo-700">FAQ</a>
      <a href="contact.php" class="text-gray-700 hover:text-indigo-700">Contact</a>
    </nav>
    <div class="flex items-center gap-3">
      <?php if($isLoggedIn): ?>
        <?php if($role === 'admin'): ?>
          <a href="admin/" class="text-gray-700 hover:text-indigo-700">Admin</a>
        <?php else: ?>
          <a href="dashboard.php" class="text-gray-700 hover:text-indigo-700">Dashboard</a>
        <?php endif; ?>
        <a href="logout.php" class="hidden sm:inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Logout</a>
      <?php else: ?>
        <a href="login.php" class="text-gray-700 hover:text-indigo-700">Login</a>
        <a href="register.php" class="hidden sm:inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">Get Started</a>
      <?php endif; ?>
      <button id="mobileMenuBtn" class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border border-gray-300 text-gray-700">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
      </button>
    </div>
  </div>
  <div id="mobileMenu" class="md:hidden hidden border-t">
    <div class="max-w-7xl mx-auto px-6 py-4 grid gap-3 text-sm">
      <a href="/" class="text-gray-700 hover:text-indigo-700">Home</a>
      <a href="features.php" class="text-gray-700 hover:text-indigo-700">Features</a>
      <a href="#how" class="text-gray-700 hover:text-indigo-700">How it works</a>
      <a href="pricing.php" class="text-gray-700 hover:text-indigo-700">Pricing</a>
      <a href="#testimonials" class="text-gray-700 hover:text-indigo-700">Testimonials</a>
      <a href="#faq" class="text-gray-700 hover:text-indigo-700">FAQ</a>
      <a href="contact.php" class="text-gray-700 hover:text-indigo-700">Contact</a>
    </div>
  </div>
</header>
<script>
document.addEventListener('DOMContentLoaded', function(){
  var btn = document.getElementById('mobileMenuBtn');
  var menu = document.getElementById('mobileMenu');
  if (btn && menu) {
    btn.addEventListener('click', function(){
      if (menu.classList.contains('hidden')) {
        menu.classList.remove('hidden');
      } else {
        menu.classList.add('hidden');
      }
    });
  }
});
</script>
<?php } ?>

<section class="bg-gradient-to-b from-indigo-700 to-indigo-500 text-white">
  <div class="max-w-7xl mx-auto px-6 py-24 md:py-32 grid md:grid-cols-2 gap-12 items-center">
    <div>
      <h1 class="text-4xl md:text-6xl font-extrabold leading-tight mb-6">BridalLive ↔ WooCommerce Sync</h1>
      <p class="text-lg md:text-xl text-indigo-100 mb-8">Keep products, inventory, and pricing in sync with smart scheduling and logs.</p>
      <div class="flex flex-wrap gap-4">
        <a href="pricing.php" class="bg-white text-indigo-700 hover:text-indigo-800 px-6 py-3 rounded-lg font-semibold shadow">View Pricing</a>
        <a href="register.php" class="bg-indigo-900/40 hover:bg-indigo-900/60 text-white px-6 py-3 rounded-lg font-semibold">Get Started</a>
      </div>
    </div>
    <div class="bg-white/10 rounded-2xl p-6 md:p-10 border border-white/20 shadow-2xl">
      <div class="grid grid-cols-2 gap-4">
        <div class="bg-white/90 text-indigo-700 rounded-xl p-4">
          <div class="text-sm font-semibold">Licensing</div>
          <div class="text-2xl font-extrabold mt-2">Auto-Generate</div>
        </div>
        <div class="bg-white/10 rounded-xl p-4 border border-white/20">
          <div class="text-sm">Payment</div>
          <div class="text-lg font-bold mt-2">PayPal • Stripe</div>
        </div>
        <div class="bg-white/10 rounded-xl p-4 border border-white/20">
          <div class="text-sm">Sync</div>
          <div class="text-lg font-bold mt-2">WooCommerce</div>
        </div>
        <div class="bg-white/90 text-indigo-700 rounded-xl p-4">
          <div class="text-sm font-semibold">Security</div>
          <div class="text-2xl font-extrabold mt-2">Domain Lock</div>
        </div>
      </div>
    </div>
  </div>
  </section>

<section id="how" class="py-20">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-14">
      <h2 class="text-3xl md:text-4xl font-bold">How It Works</h2>
      <p class="text-gray-600 mt-3">Connect, configure, and let the sync run on schedule.</p>
    </div>
    <div class="grid md:grid-cols-3 gap-6">
      <div class="bg-white rounded-xl shadow p-6">
        <div class="text-sm text-indigo-700 font-semibold mb-2">Step 1</div>
        <div class="text-lg font-bold">Connect</div>
        <p class="text-gray-600 mt-2">Link BridalLive and WooCommerce.</p>
      </div>
      <div class="bg-white rounded-xl shadow p-6">
        <div class="text-sm text-indigo-700 font-semibold mb-2">Step 2</div>
        <div class="text-lg font-bold">Configure</div>
        <p class="text-gray-600 mt-2">Choose schedules and sync rules.</p>
      </div>
      <div class="bg-white rounded-xl shadow p-6">
        <div class="text-sm text-indigo-700 font-semibold mb-2">Step 3</div>
        <div class="text-lg font-bold">Sync</div>
        <p class="text-gray-600 mt-2">Monitor logs and inventory updates.</p>
      </div>
    </div>
  </div>
</section>

<section id="features" class="py-20 bg-white">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-14">
      <h2 class="text-3xl md:text-4xl font-bold">Key Features</h2>
      <p class="text-gray-600 mt-3">Everything you need to sell and manage your plugin reliably.</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
      <div class="rounded-xl border p-6 bg-white">
        <div class="text-sm font-semibold text-indigo-700 mb-1">BridalLive Sync</div>
        <div class="font-bold mb-1">Products & Inventory</div>
        <p class="text-gray-600 text-sm">Automated product, price, and stock updates from BridalLive to WooCommerce.</p>
      </div>
      <div class="rounded-xl border p-6 bg-white">
        <div class="text-sm font-semibold text-indigo-700 mb-1">Scheduling</div>
        <div class="font-bold mb-1">Smart Intervals</div>
        <p class="text-gray-600 text-sm">Run syncs hourly, daily, or on-demand with robust logging.</p>
      </div>
      <div class="rounded-xl border p-6 bg-white">
        <div class="text-sm font-semibold text-indigo-700 mb-1">Licensing</div>
        <div class="font-bold mb-1">Auto-Generate Keys</div>
        <p class="text-gray-600 text-sm">Secure keys with domain lock and activation tracking.</p>
      </div>
      <div class="rounded-xl border p-6 bg-white">
        <div class="text-sm font-semibold text-indigo-700 mb-1">Payments</div>
        <div class="font-bold mb-1">Stripe & PayPal</div>
        <p class="text-gray-600 text-sm">Accept payments with instant order fulfillment and license delivery.</p>
      </div>
      <div class="rounded-xl border p-6 bg-white">
        <div class="text-sm font-semibold text-indigo-700 mb-1">Email</div>
        <div class="font-bold mb-1">Branded Templates</div>
        <p class="text-gray-600 text-sm">Consistent emails for verification, receipts, and support.</p>
      </div>
      <div class="rounded-xl border p-6 bg-white">
        <div class="text-sm font-semibold text-indigo-700 mb-1">Support</div>
        <div class="font-bold mb-1">Built‑in Tickets</div>
        <p class="text-gray-600 text-sm">Users can contact you and track responses from their inbox.</p>
      </div>
    </div>
  </div>
</section>

<section class="py-16">
  <div class="max-w-7xl mx-auto px-6">
    <div class="bg-indigo-50 border border-indigo-100 rounded-2xl p-6 md:p-10">
      <div class="grid md:grid-cols-4 gap-6 text-center">
        <div>
          <div class="text-3xl font-extrabold text-indigo-700">99.9%</div>
          <div class="text-sm text-indigo-900/80">Uptime Target</div>
        </div>
        <div>
          <div class="text-3xl font-extrabold text-indigo-700">Minutes</div>
          <div class="text-sm text-indigo-900/80">To First Sync</div>
        </div>
        <div>
          <div class="text-3xl font-extrabold text-indigo-700">Zero</div>
          <div class="text-sm text-indigo-900/80">Code Needed</div>
        </div>
        <div>
          <div class="text-3xl font-extrabold text-indigo-700">Secure</div>
          <div class="text-sm text-indigo-900/80">License Keys</div>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="testimonials" class="py-20 bg-white">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-14">
      <h2 class="text-3xl md:text-4xl font-bold">Testimonials</h2>
      <p class="text-gray-600 mt-3">What users say</p>
    </div>
    <div class="grid md:grid-cols-3 gap-6">
      <div class="rounded-xl border p-6 bg-white">Reliable and easy to use.</div>
      <div class="rounded-xl border p-6 bg-white">Great support and clear logs.</div>
      <div class="rounded-xl border p-6 bg-white">Saved hours of manual work.</div>
    </div>
  </div>
</section>

<section id="faq" class="py-20">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-14">
      <h2 class="text-3xl md:text-4xl font-bold">FAQ</h2>
      <p class="text-gray-600 mt-3">Common questions</p>
    </div>
    <div class="max-w-3xl mx-auto space-y-4">
      <details class="bg-white rounded-xl border p-4">
        <summary class="font-semibold">Does it work with existing products?</summary>
        <p class="mt-2 text-gray-600">Yes. It syncs without duplicating items.</p>
      </details>
      <details class="bg-white rounded-xl border p-4">
        <summary class="font-semibold">Can I change the schedule?</summary>
        <p class="mt-2 text-gray-600">Yes. You control how often sync runs.</p>
      </details>
    </div>
  </div>
</section>

<section class="py-20 bg-white">
  <div class="max-w-7xl mx-auto px-6">
    <div class="text-center mb-14">
      <h2 class="text-3xl md:text-4xl font-bold">Why <?php echo APP_NAME; ?>?</h2>
      <p class="text-gray-600 mt-3">Designed specifically for BridalLive ↔ WooCommerce workflows.</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
      <div class="rounded-xl border p-6 bg-white">
        <div class="font-bold mb-1">Purpose‑Built</div>
        <p class="text-gray-600 text-sm">Handles BridalLive quirks so you don’t have to build from scratch.</p>
      </div>
      <div class="rounded-xl border p-6 bg-white">
        <div class="font-bold mb-1">Transparent Logs</div>
        <p class="text-gray-600 text-sm">Know exactly what synced and when—with clear error messages.</p>
      </div>
      <div class="rounded-xl border p-6 bg-white">
        <div class="font-bold mb-1">Fast Setup</div>
        <p class="text-gray-600 text-sm">Get started in minutes and iterate safely.</p>
      </div>
    </div>
  </div>
</section>

<section class="py-20">
  <div class="max-w-7xl mx-auto px-6">
    <div class="bg-gray-50 border rounded-2xl p-8 md:p-12 grid md:grid-cols-2 gap-8 items-center">
      <div>
        <h3 class="text-2xl font-bold mb-2">Security & Reliability</h3>
        <ul class="text-gray-700 space-y-2 text-sm list-disc pl-5">
          <li>Secure domain-locked license keys</li>
          <li>Single email provider enforcement with test emails</li>
          <li>Stripe & PayPal webhooks with verified delivery</li>
          <li>Admin dashboards for payments, licenses, and support</li>
        </ul>
      </div>
      <div>
        <h3 class="text-2xl font-bold mb-2">Built‑in Commerce</h3>
        <ul class="text-gray-700 space-y-2 text-sm list-disc pl-5">
          <li>One‑time and subscription friendly plans</li>
          <li>Automatic license generation after payment</li>
          <li>Branded email receipts and confirmations</li>
          <li>Easy plan and pricing management</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="py-16">
  <div class="max-w-7xl mx-auto px-6">
    <div class="bg-indigo-600 rounded-2xl p-8 md:p-12 text-white text-center">
      <h3 class="text-3xl font-extrabold mb-3">Ready to connect BridalLive and WooCommerce?</h3>
      <p class="text-indigo-100 mb-6">Create your account and start syncing in minutes.</p>
      <div class="flex flex-wrap justify-center gap-4">
        <a href="register.php" class="bg-white text-indigo-700 hover:text-indigo-800 px-6 py-3 rounded-lg font-semibold shadow">Get Started</a>
        <a href="pricing.php" class="bg-indigo-700/30 hover:bg-indigo-700/50 text-white px-6 py-3 rounded-lg font-semibold border border-white/30">View Pricing</a>
      </div>
    </div>
  </div>
</section>

</body>
</html>
