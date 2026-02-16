<?php
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/core/Database.php';

Auth::requireAdmin();

$db = new Database();
$conn = $db->connect();

$conn->exec("
CREATE TABLE IF NOT EXISTS support_tickets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  subject VARCHAR(255) NOT NULL,
  message TEXT NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'open',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

include 'partials/header.php';
include 'partials/sidebar.php';

$status = $_GET['status'] ?? 'all';
$search = trim($_GET['search'] ?? '');

$where = "1=1";
$params = [];
if ($status !== 'all') {
    $where .= " AND status = ?";
    $params[] = $status;
}
if ($search) {
    $where .= " AND (email LIKE ? OR subject LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$stmt = $conn->prepare("SELECT * FROM support_tickets WHERE $where ORDER BY id DESC");
$stmt->execute($params);
$tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="flex-1 p-10">
  <h1 class="text-3xl font-bold mb-6">Support Tickets</h1>
  <form method="GET" class="mb-6 flex gap-4 items-end">
    <div>
      <label class="block mb-1">Status</label>
      <select name="status" class="border px-3 py-2 rounded">
        <option value="all" <?= $status==='all'?'selected':'' ?>>All</option>
        <option value="open" <?= $status==='open'?'selected':'' ?>>Open</option>
        <option value="closed" <?= $status==='closed'?'selected':'' ?>>Closed</option>
      </select>
    </div>
    <div class="flex-1">
      <label class="block mb-1">Search</label>
      <input name="search" value="<?= htmlspecialchars($search) ?>" class="border px-3 py-2 rounded w-full" placeholder="Email or Subject">
    </div>
    <div>
      <button class="bg-indigo-600 text-white px-4 py-2 rounded">Filter</button>
    </div>
  </form>

  <div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-left">
      <thead class="bg-gray-100">
        <tr>
          <th class="p-3">ID</th>
          <th class="p-3">User</th>
          <th class="p-3">Email</th>
          <th class="p-3">Subject</th>
          <th class="p-3">Status</th>
          <th class="p-3">Created</th>
          <th class="p-3"></th>
        </tr>
      </thead>
      <tbody>
      <?php foreach($tickets as $t): ?>
        <tr class="border-t">
          <td class="p-3"><?= (int)$t['id'] ?></td>
          <td class="p-3"><?= htmlspecialchars($t['name']) ?></td>
          <td class="p-3"><?= htmlspecialchars($t['email']) ?></td>
          <td class="p-3"><?= htmlspecialchars($t['subject']) ?></td>
          <td class="p-3">
            <span class="px-2 py-1 text-xs rounded <?= $t['status']==='open'?'bg-green-100 text-green-700':'bg-gray-200 text-gray-700' ?>">
              <?= ucfirst($t['status']) ?>
            </span>
          </td>
          <td class="p-3"><?= htmlspecialchars($t['created_at']) ?></td>
          <td class="p-3">
            <a href="view-ticket.php?id=<?= (int)$t['id'] ?>" class="text-indigo-600 hover:underline text-sm">View</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
</div>
</body>
</html>
