<?php
class AdminAuth {

    public static function requireAdmin() {

        if (!isset($_SESSION['user_id'])) {
            header("Location: ../login.php");
            exit;
        }

        require_once __DIR__ . '/Database.php';
        $db = new Database();
        $conn = $db->connect();

        $stmt = $conn->prepare("SELECT role FROM users WHERE id=?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || $user['role'] !== 'admin') {
            die("Access denied.");
        }
    }
}
