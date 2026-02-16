<?php
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Auth.php';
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
            <a href="/" class="text-gray-700 hover:text-indigo-700">Home</a>
            <a href="/features.php" class="text-gray-700 hover:text-indigo-700">Features</a>
            <a href="/#how" class="text-gray-700 hover:text-indigo-700">How it works</a>
            <a href="/pricing.php" class="text-gray-700 hover:text-indigo-700">Pricing</a>
            <a href="/#testimonials" class="text-gray-700 hover:text-indigo-700">Testimonials</a>
            <a href="/#faq" class="text-gray-700 hover:text-indigo-700">FAQ</a>
            <a href="/contact.php" class="text-gray-700 hover:text-indigo-700">Contact</a>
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
            <a href="/features.php" class="text-gray-700 hover:text-indigo-700">Features</a>
            <a href="/#how" class="text-gray-700 hover:text-indigo-700">How it works</a>
            <a href="/pricing.php" class="text-gray-700 hover:text-indigo-700">Pricing</a>
            <a href="/#testimonials" class="text-gray-700 hover:text-indigo-700">Testimonials</a>
            <a href="/#faq" class="text-gray-700 hover:text-indigo-700">FAQ</a>
            <a href="/contact.php" class="text-gray-700 hover:text-indigo-700">Contact</a>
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
