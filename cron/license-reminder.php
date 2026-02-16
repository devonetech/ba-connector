<?php
require_once __DIR__ . '/../app/config/config.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Helper.php';
require_once __DIR__ . '/../app/core/EmailTemplate.php';

$db = new Database();
$conn = $db->connect();

$conn->exec("
CREATE TABLE IF NOT EXISTS license_notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    license_id INT NOT NULL,
    type VARCHAR(32) NOT NULL,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_notice (license_id, type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
");

$stmt = $conn->prepare("
SELECT l.id, l.license_key, l.expires_at, u.email, p.name AS plan_name
FROM licenses l
JOIN users u ON l.user_id = u.id
JOIN orders o ON l.order_id = o.id
JOIN plans p ON o.plan_id = p.id
WHERE l.status='active'
AND l.expires_at IS NOT NULL
AND DATE(l.expires_at) = DATE(DATE_ADD(CURDATE(), INTERVAL 7 DAY))
");
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sent = 0;
foreach ($rows as $r) {
    $exists = $conn->prepare("SELECT id FROM license_notifications WHERE license_id=? AND type='expiry_notice'");
    $exists->execute([$r['id']]);
    if ($exists->fetch()) {
        continue;
    }
    list($subj, $html) = EmailTemplate::get('license_expiry', ['plan_name' => $r['plan_name'], 'expires_at' => $r['expires_at']]);
    if (Helper::sendMail($r['email'], $subj, $html)) {
        $ins = $conn->prepare("INSERT INTO license_notifications (license_id, type) VALUES (?, 'expiry_notice')");
        $ins->execute([$r['id']]);
        $sent++;
    }
}

echo "Reminders sent: ".$sent;
