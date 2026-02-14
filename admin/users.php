<?php
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/core/Database.php';

Auth::requireAdmin();

$db = new Database();
$conn = $db->connect();

/* Pagination Setup */
$limit = 10;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;

/* Search */
$search = $_GET['search'] ?? '';
$search_sql = "";
$params = [];

if ($search) {
    $search_sql = "WHERE name LIKE ? OR email LIKE ?";
    $params = ["%$search%", "%$search%"];
}

/* Count total users */
$count_stmt = $conn->prepare("SELECT COUNT(*) FROM users $search_sql");
$count_stmt->execute($params);
$total_users = $count_stmt->fetchColumn();
$total_pages = ceil($total_users / $limit);

/* Fetch users */
$stmt = $conn->prepare("
    SELECT u.*,
    (SELECT COUNT(*) FROM licenses l WHERE l.user_id = u.id) as license_count,
    (SELECT COUNT(*) FROM orders o WHERE o.user_id = u.id) as payment_count
    FROM users u
    $search_sql
    ORDER BY u.id DESC
    LIMIT $limit OFFSET $offset
");
$stmt->execute($params);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>User Management</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <?php include 'partials/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="flex-1 p-10">

        <h1 class="text-3xl font-bold mb-8">User Management</h1>

        <!-- Search -->
        <form method="GET" class="mb-6 flex gap-4">
            <input type="text" name="search"
                value="<?= htmlspecialchars($search) ?>"
                placeholder="Search name or email..."
                class="border p-2 rounded w-64">
            <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                Search
            </button>
        </form>

        <div class="bg-white rounded-xl shadow overflow-hidden">

            <table class="w-full text-left">
                <thead class="bg-gray-100 text-sm uppercase tracking-wider">
                    <tr>
                        <th class="p-4">ID</th>
                        <th class="p-4">User</th>
                        <th class="p-4">Role</th>
                        <th class="p-4">Licenses</th>
                        <th class="p-4">Payments</th>
                        <th class="p-4">Verified</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-sm">

                    <?php foreach ($users as $user): ?>
                    <tr class="border-t hover:bg-gray-50 transition">

                        <td class="p-4"><?= $user['id'] ?></td>

                        <td class="p-4">
                            <div class="font-semibold"><?= htmlspecialchars($user['name']) ?></div>
                            <div class="text-gray-500 text-xs"><?= htmlspecialchars($user['email']) ?></div>
                        </td>

                        <td class="p-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                <?= $user['role'] === 'admin'
                                    ? 'bg-purple-100 text-purple-700'
                                    : 'bg-blue-100 text-blue-700' ?>">
                                <?= ucfirst($user['role']) ?>
                            </span>
                        </td>

                        <td class="p-4 font-semibold"><?= $user['license_count'] ?></td>
                        <td class="p-4 font-semibold"><?= $user['payment_count'] ?></td>

                        <td class="p-4">
                            <?= $user['email_verified']
                                ? '<span class="text-green-600 font-semibold text-xs">Yes</span>'
                                : '<span class="text-red-600 font-semibold text-xs">No</span>' ?>
                        </td>

                        <!-- Professional Buttons -->
                        <td class="p-4 space-x-2 whitespace-nowrap">

                            <a href="view-user.php?id=<?= $user['id'] ?>"
                               class="inline-block px-3 py-1 text-xs bg-blue-100 text-blue-700 rounded hover:bg-blue-200">
                                View
                            </a>

                            <a href="edit-user.php?id=<?= $user['id'] ?>"
                               class="inline-block px-3 py-1 text-xs bg-yellow-100 text-yellow-700 rounded hover:bg-yellow-200">
                                Edit
                            </a>

                            <a href="toggle-user.php?id=<?= $user['id'] ?>"
                               class="inline-block px-3 py-1 text-xs bg-orange-100 text-orange-700 rounded hover:bg-orange-200">
                                <?= isset($user['suspended']) && $user['suspended'] ? 'Activate' : 'Suspend' ?>
                            </a>

                            <?php if ($user['role'] !== 'admin'): ?>
                            <a href="delete-user.php?id=<?= $user['id'] ?>"
                               onclick="return confirm('Delete this user?')"
                               class="inline-block px-3 py-1 text-xs bg-red-100 text-red-700 rounded hover:bg-red-200">
                                Delete
                            </a>
                            <?php endif; ?>

                        </td>
                    </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6 flex gap-2">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"
                   class="px-3 py-1 rounded text-sm
                   <?= $i == $page
                        ? 'bg-indigo-600 text-white'
                        : 'bg-gray-200 hover:bg-gray-300' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>

    </div>
</div>

</body>
</html>
