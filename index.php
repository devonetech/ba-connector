<?php
require_once __DIR__ . '/app/config/config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo APP_NAME; ?> - BridalLive WooCommerce Sync</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-900">

<!-- Header -->
<header class="bg-white shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-indigo-600"><?php echo APP_NAME; ?></h1>
        <div>
            <a href="pricing.php" class="mr-6 text-gray-700 hover:text-indigo-600">Pricing</a>
            <a href="login.php" class="mr-4 text-gray-700 hover:text-indigo-600">Login</a>
            <a href="register.php" class="bg-indigo-600 text-white px-4 py-2 rounded-lg">Get Started</a>
        </div>
    </div>
</header>

<!-- Hero -->
<section class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-24">
    <div class="max-w-5xl mx-auto text-center px-6">
        <h2 class="text-5xl font-bold mb-6">
            Seamless BridalLive to WooCommerce Sync
        </h2>
        <p class="text-xl mb-8">
            Automatically sync inventory, pricing, and products between BridalLive and WooCommerce — without manual work.
        </p>
        <a href="pricing.php" class="bg-white text-indigo-600 px-8 py-4 rounded-lg text-lg font-semibold">
            View Pricing
        </a>
    </div>
</section>

<!-- Features -->
<section class="py-20">
    <div class="max-w-6xl mx-auto grid md:grid-cols-3 gap-10 px-6">

        <div class="bg-white p-8 rounded-xl shadow">
            <h3 class="text-xl font-semibold mb-4">Auto Sync</h3>
            <p>Automatically sync products and inventory on schedule.</p>
        </div>

        <div class="bg-white p-8 rounded-xl shadow">
            <h3 class="text-xl font-semibold mb-4">Real-Time Updates</h3>
            <p>Stock and price updates instantly reflected in WooCommerce.</p>
        </div>

        <div class="bg-white p-8 rounded-xl shadow">
            <h3 class="text-xl font-semibold mb-4">License Managed</h3>
            <p>Secure activation system with domain validation.</p>
        </div>

    </div>
</section>

<!-- Footer -->
<footer class="bg-gray-900 text-white py-10 text-center">
    © <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. All rights reserved.
</footer>

</body>
</html>
