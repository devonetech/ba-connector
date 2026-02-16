<?php
require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/core/Auth.php';

Auth::requireLogin();
?>

<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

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
                <a href="features.php" class="text-gray-700 hover:text-indigo-700">Features</a>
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

<div class="max-w-2xl mx-auto py-16 px-6 bg-white rounded shadow text-center">

<h1 class="text-3xl font-bold mb-4 text-green-600">
Payment Successful 🎉
</h1>

<p class="mb-6">
Your license has been generated and is now available in your dashboard.
</p>

<a href="dashboard.php"
class="bg-indigo-600 text-white px-6 py-3 rounded-lg">
Go to Dashboard
</a>

</div>

</body>
</html>
