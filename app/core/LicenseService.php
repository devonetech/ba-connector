<?php

class LicenseService {

    public static function createLicense($conn, $user_id, $order_id, $plan) {

        if (!$conn) {
            die("Database connection missing.");
        }

        /* Check if license already exists */
        $check = $conn->prepare("SELECT id FROM licenses WHERE order_id=?");
        $check->execute([$order_id]);

        if ($check->fetch()) {
            return; // Already created
        }

        $license_key = strtoupper(bin2hex(random_bytes(8)));

        $expires_at = null;

        if ($plan['billing_type'] === 'yearly') {
            $expires_at = date('Y-m-d', strtotime('+1 year'));
        }

        if ($plan['billing_type'] === 'monthly') {
            $expires_at = date('Y-m-d', strtotime('+1 month'));
        }

        $stmt = $conn->prepare("
            INSERT INTO licenses 
            (user_id, order_id, license_key, status, expires_at)
            VALUES (?,?,?,?,?)
        ");

        $stmt->execute([
            $user_id,
            $order_id,
            $license_key,
            'active',
            $expires_at
        ]);
    }
}
