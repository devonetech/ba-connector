<?php
require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/core/Database.php';

$db = new Database();
$conn = $db->connect();

if (isset($_GET['token'])) {

    $token = $_GET['token'];

    $stmt = $conn->prepare("UPDATE users SET email_verified=1, verification_token=NULL WHERE verification_token=?");
    $stmt->execute([$token]);

    echo "Email verified successfully. <a href='login.php'>Login</a>";
}
