<?php
require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/core/Database.php';
require_once __DIR__ . '/app/core/Auth.php';
require_once __DIR__ . '/app/core/Helper.php';
require_once __DIR__ . '/app/core/EmailTemplate.php';
require_once __DIR__ . '/app/core/Captcha.php';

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

$conn->exec("
CREATE TABLE IF NOT EXISTS support_attachments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ticket_id INT NOT NULL,
  reply_id INT NULL,
  path VARCHAR(255) NOT NULL,
  original_name VARCHAR(255) NOT NULL,
  mime VARCHAR(100) DEFAULT NULL,
  size INT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX(ticket_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Captcha::verifyFromPost($conn)) {
        $error = "Captcha verification failed.";
    } else {
    $user_id = Auth::check() ? ($_SESSION['user_id'] ?? null) : null;
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($user_id) {
        $u = $conn->prepare("SELECT name,email FROM users WHERE id=?");
        $u->execute([$user_id]);
        $row = $u->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $name = $row['name'];
            $email = $row['email'];
        }
    }

    if (!$name || !$email || !$subject || !$message) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please provide a valid email.";
    } else {
        $stmt = $conn->prepare("INSERT INTO support_tickets (user_id, name, email, subject, message) VALUES (?,?,?,?,?)");
        $stmt->execute([$user_id, $name, $email, $subject, $message]);
        $ticket_id = $conn->lastInsertId();

        if (!empty($_FILES['attachments']['name'][0])) {
            $uploadDir = __DIR__ . '/uploads/support';
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0775, true);
            }
            $count = count($_FILES['attachments']['name']);
            for ($i=0; $i<$count; $i++) {
                if ($_FILES['attachments']['error'][$i] !== UPLOAD_ERR_OK) continue;
                $tmp = $_FILES['attachments']['tmp_name'][$i];
                $orig = basename($_FILES['attachments']['name'][$i]);
                $type = mime_content_type($tmp) ?: null;
                $size = (int)$_FILES['attachments']['size'][$i];
                if ($size > 5*1024*1024) continue; // 5MB limit
                $safeName = preg_replace('/[^A-Za-z0-9_\.-]/', '_', $orig);
                $newName = uniqid('att_').'-'.$safeName;
                $dest = $uploadDir . '/' . $newName;
                if (move_uploaded_file($tmp, $dest)) {
                    $rel = 'uploads/support/' . $newName;
                    $ins = $conn->prepare("INSERT INTO support_attachments (ticket_id, reply_id, path, original_name, mime, size) VALUES (?,?,?,?,?,?)");
                    $ins->execute([$ticket_id, null, $rel, $orig, $type, $size]);
                }
            }
        }

        $success = true;

        list($subj, $html) = EmailTemplate::get('support_new', ['subject' => $subject, 'html' => '<p>We have received your request and will get back to you soon.</p>']);
        Helper::sendMail($email, $subj, $html);
    }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo APP_NAME; ?> • Contact</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900">
<?php
$__header = __DIR__ . '/partials/site_header.php';
if (file_exists($__header)) include $__header;
?>
<section class="bg-gradient-to-b from-indigo-700 to-indigo-500 text-white">
  <div class="max-w-5xl mx-auto px-6 py-16">
    <h1 class="text-4xl font-extrabold">Contact & Support</h1>
    <p class="text-indigo-100 mt-2">Have a question about BA Connection or need help? Create a support ticket.</p>
  </div>
  </section>

<div class="max-w-3xl mx-auto px-6 py-12">
  <div class="bg-white rounded-2xl shadow border p-8">
    <?php if($success): ?>
      <div class="mb-6 p-4 bg-emerald-50 text-emerald-700 rounded">Thanks! Your ticket has been created. We emailed you a confirmation.</div>
    <?php endif; ?>
    <?php if($error): ?>
      <div class="mb-6 p-4 bg-red-50 text-red-700 rounded"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" class="space-y-4" enctype="multipart/form-data">
      <?php if(!Auth::check()): ?>
      <div>
        <label class="block mb-1 text-sm font-medium">Your Name</label>
        <input name="name" class="w-full border p-3 rounded" placeholder="Jane Doe" required>
      </div>
      <div>
        <label class="block mb-1 text-sm font-medium">Email</label>
        <input type="email" name="email" class="w-full border p-3 rounded" placeholder="you@example.com" required>
      </div>
      <?php endif; ?>
      <div>
        <label class="block mb-1 text-sm font-medium">Subject</label>
        <input name="subject" class="w-full border p-3 rounded" placeholder="Describe your issue" required>
      </div>
      <div>
        <label class="block mb-1 text-sm font-medium">Message</label>
        <textarea name="message" rows="6" class="w-full border p-3 rounded" placeholder="Provide details..." required></textarea>
      </div>
      <div>
        <label class="block mb-1 text-sm font-medium">Attachments</label>
        <input type="file" name="attachments[]" multiple class="w-full border p-2 rounded">
        <p class="text-xs text-gray-500 mt-1">Up to 5MB each. Allowed types: images, pdf, zip, txt.</p>
      </div>
      <div>
        <?php echo Captcha::render($conn); ?>
      </div>
      <div>
        <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded">Submit Ticket</button>
      </div>
    </form>
  </div>
</div>
</body>
</html>
