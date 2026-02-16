<?php
require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/core/Database.php';
require_once __DIR__ . '/app/core/Helper.php';
require_once __DIR__ . '/app/core/EmailTemplate.php';

$db = new Database();
$conn = $db->connect();

if (isset($_GET['token'])) {

    $token = $_GET['token'];

    $stmt = $conn->prepare("UPDATE users SET email_verified=1, verification_token=NULL WHERE verification_token=?");
    $stmt->execute([$token]);

    $u = $conn->prepare("SELECT email,name FROM users WHERE verification_token IS NULL AND email_verified=1 ORDER BY id DESC LIMIT 1");
    $u->execute();
    $user = $u->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        list($subject, $html) = EmailTemplate::get('email_verified', ['name' => $user['name'] ?? '']);
        Helper::sendMail($user['email'], $subject, $html);
    }

    echo "Email verified successfully. <a href='login.php'>Login</a>";
}
