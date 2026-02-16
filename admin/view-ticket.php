<?php
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Helper.php';
require_once __DIR__ . '/../app/core/EmailTemplate.php';
require_once __DIR__ . '/../app/core/Database.php';

Auth::requireAdmin();

$db = new Database();
$conn = $db->connect();

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: tickets.php");
    exit;
}

$conn->exec("
CREATE TABLE IF NOT EXISTS support_replies (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ticket_id INT NOT NULL,
  user_id INT NULL,
  is_admin TINYINT(1) NOT NULL DEFAULT 0,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(ticket_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

$ticketStmt = $conn->prepare("SELECT * FROM support_tickets WHERE id=?");
$ticketStmt->execute([$id]);
$ticket = $ticketStmt->fetch(PDO::FETCH_ASSOC);
if (!$ticket) {
    header("Location: tickets.php");
    exit;
}

$notice = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['reply_message'])) {
        $msg = trim($_POST['reply_message']);
        if ($msg) {
            $ins = $conn->prepare("INSERT INTO support_replies (ticket_id, user_id, is_admin, message) VALUES (?, NULL, 1, ?)");
            $ins->execute([$ticket['id'], $msg]);
            list($subj, $html) = EmailTemplate::get('support_reply', ['message' => $msg]);
            Helper::sendMail($ticket['email'], $subj, $html);
            $notice = 'Reply sent to user.';
        }
    } elseif (isset($_POST['set_status'])) {
        $newStatus = in_array($_POST['set_status'], ['open','closed']) ? $_POST['set_status'] : 'open';
        $up = $conn->prepare("UPDATE support_tickets SET status=? WHERE id=?");
        $up->execute([$newStatus, $ticket['id']]);
        $ticket['status'] = $newStatus;
        $notice = 'Status updated.';
    }
}

$rep = $conn->prepare("SELECT * FROM support_replies WHERE ticket_id=? ORDER BY id ASC");
$rep->execute([$ticket['id']]);
$replies = $rep->fetchAll(PDO::FETCH_ASSOC);

$att = $conn->prepare("SELECT * FROM support_attachments WHERE ticket_id=? AND reply_id IS NULL ORDER BY id ASC");
$att->execute([$ticket['id']]);
$attachments = $att->fetchAll(PDO::FETCH_ASSOC);

include 'partials/header.php';
include 'partials/sidebar.php';
?>
<div class="flex-1 p-10">
  <a href="tickets.php" class="text-sm text-indigo-600 hover:underline">&larr; Back to tickets</a>
  <h1 class="text-3xl font-bold mt-2 mb-4">Ticket #<?= (int)$ticket['id'] ?></h1>
  <?php if($notice): ?>
    <div class="mb-4 p-3 bg-emerald-50 text-emerald-700 rounded"><?= htmlspecialchars($notice) ?></div>
  <?php endif; ?>
  <div class="grid md:grid-cols-3 gap-6">
    <div class="md:col-span-2 space-y-4">
      <div class="bg-white p-6 rounded shadow">
        <div class="flex justify-between items-start">
          <div>
            <div class="text-sm text-gray-500"><?= htmlspecialchars($ticket['created_at']) ?></div>
            <div class="text-lg font-semibold mt-1"><?= htmlspecialchars($ticket['subject']) ?></div>
            <div class="text-sm text-gray-600"><?= htmlspecialchars($ticket['name']) ?> • <?= htmlspecialchars($ticket['email']) ?></div>
          </div>
          <span class="px-2 py-1 text-xs rounded <?= $ticket['status']==='open'?'bg-green-100 text-green-700':'bg-gray-200 text-gray-700' ?>">
            <?= ucfirst($ticket['status']) ?>
          </span>
        </div>
        <div class="prose max-w-none mt-4 whitespace-pre-wrap"><?= nl2br(htmlspecialchars($ticket['message'])) ?></div>
        <?php if(!empty($attachments)): ?>
        <div class="mt-4">
          <div class="text-sm font-semibold mb-2">Attachments</div>
          <ul class="list-disc pl-5">
            <?php foreach($attachments as $a): ?>
              <li><a class="text-indigo-600 hover:underline" href="/<?= htmlspecialchars($a['path']) ?>" target="_blank"><?= htmlspecialchars($a['original_name']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <?php endif; ?>
      </div>

      <?php foreach($replies as $r): ?>
      <div class="bg-white p-6 rounded shadow border-l-4 <?= $r['is_admin']?'border-indigo-500':'border-gray-300' ?>">
        <div class="flex justify-between items-center">
          <div class="text-sm font-semibold"><?= $r['is_admin'] ? 'Admin' : 'User' ?></div>
          <div class="text-xs text-gray-500"><?= htmlspecialchars($r['created_at']) ?></div>
        </div>
        <div class="mt-2 whitespace-pre-wrap"><?= nl2br(htmlspecialchars($r['message'])) ?></div>
      </div>
      <?php endforeach; ?>

      <div class="bg-white p-6 rounded shadow">
        <form method="POST" class="space-y-3">
          <div>
            <label class="block text-sm font-medium mb-1">Reply</label>
            <textarea name="reply_message" rows="5" class="w-full border rounded p-3" placeholder="Write your message to the user..."></textarea>
          </div>
          <button class="bg-indigo-600 text-white px-6 py-2 rounded">Send Reply</button>
        </form>
      </div>
    </div>
    <div class="space-y-4">
      <div class="bg-white p-6 rounded shadow">
        <div class="font-semibold mb-2">Actions</div>
        <form method="POST" class="flex gap-2">
          <?php if($ticket['status']==='open'): ?>
            <button name="set_status" value="closed" class="bg-gray-800 text-white px-4 py-2 rounded">Close Ticket</button>
          <?php else: ?>
            <button name="set_status" value="open" class="bg-green-600 text-white px-4 py-2 rounded">Reopen</button>
          <?php endif; ?>
        </form>
      </div>
    </div>
  </div>
</div>
</div>
</body>
</html>
