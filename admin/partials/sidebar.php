<?php
$user_name = $_SESSION['user_name'] ?? 'Admin';
$current = basename($_SERVER['PHP_SELF']);
?>

<div class="w-64 bg-indigo-700 text-white min-h-screen flex flex-col justify-between">

    <div>
        <div class="p-6 text-2xl font-bold border-b border-indigo-500">
            Admin Panel
        </div>

        <ul class="mt-6 space-y-1 px-4">

            <li>
                <a href="index.php"
                class="block px-4 py-2 rounded <?= $current=='index.php' ? 'bg-indigo-900' : 'hover:bg-indigo-600' ?>">
                    Dashboard
                </a>
            </li>

            <li>
                <a href="users.php"
                class="block px-4 py-2 rounded <?= $current=='users.php' ? 'bg-indigo-900' : 'hover:bg-indigo-600' ?>">
                    Users
                </a>
            </li>

            <li>
                <a href="licenses.php"
                class="block px-4 py-2 rounded <?= $current=='licenses.php' ? 'bg-indigo-900' : 'hover:bg-indigo-600' ?>">
                    Licenses
                </a>
            </li>

            <li>
                <a href="payments.php"
                class="block px-4 py-2 rounded <?= $current=='payments.php' ? 'bg-indigo-900' : 'hover:bg-indigo-600' ?>">
                    Payments
                </a>
            </li>

            <li>
                <a href="plans.php"
                class="block px-4 py-2 rounded <?= $current=='plans.php' ? 'bg-indigo-900' : 'hover:bg-indigo-600' ?>">
                    Plans
                </a>
            </li>

            <li>
                <a href="settings.php"
                class="block px-4 py-2 rounded <?= $current=='settings.php' ? 'bg-indigo-900' : 'hover:bg-indigo-600' ?>">
                    Settings
                </a>
            </li>

            <div class="mt-6 text-xs uppercase text-indigo-200 px-4">
                Payment Methods
            </div>

            <li>
                <a href="stripe.php"
                class="block px-4 py-2 rounded <?= $current=='stripe.php' ? 'bg-indigo-900' : 'hover:bg-indigo-600' ?>">
                    Stripe Settings
                </a>
            </li>
			<li>
                <a href="paypal.php" class="block hover:text-gray-300">
                   PayPal Settings
                 </a>
            </li>


            <li class="mt-4">
                <a href="../dashboard.php"
                class="block px-4 py-2 rounded hover:bg-indigo-600">
                    Back to User
                </a>
            </li>

        </ul>
    </div>

    <div class="p-6 border-t border-indigo-500">
        <div class="text-sm text-indigo-200 mb-3">
            Logged in as <br>
            <span class="font-semibold text-white">
                <?= htmlspecialchars($user_name) ?>
            </span>
        </div>

        <a href="../logout.php"
        class="block text-center bg-red-600 hover:bg-red-700 text-white py-2 rounded">
            Logout
        </a>
    </div>

</div>
