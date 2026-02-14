<?php
require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/core/Auth.php';

Auth::requireLogin();
?>

<!DOCTYPE html>
<html>
<head>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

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
