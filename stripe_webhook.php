<?php
require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/core/Database.php';
require_once __DIR__ . '/app/core/Helper.php';
require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/app/core/EmailTemplate.php';

use Stripe\Webhook;

$db = new Database();
$conn = $db->connect();

$stmt = $conn->prepare("SELECT * FROM payment_gateways WHERE name='stripe' LIMIT 1");
$stmt->execute();
$stripe = $stmt->fetch(PDO::FETCH_ASSOC);

$config = json_decode($stripe['config'], true);
$endpoint_secret = $config['webhook'] ?? null;

if (!$endpoint_secret) {
    http_response_code(400);
    exit("Webhook secret not configured.");
}


$payload = @file_get_contents("php://input");
$sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';

file_put_contents("webhook_log.txt", "\n\n---- NEW EVENT ----\n", FILE_APPEND);
file_put_contents("webhook_log.txt", $payload, FILE_APPEND);

if (!$sig_header) {
    file_put_contents("webhook_log.txt", "\nNo signature header\n", FILE_APPEND);
    http_response_code(400);
    exit();
}

try {
    $event = Webhook::constructEvent($payload, $sig_header, $endpoint_secret);
} catch(Exception $e) {
    file_put_contents("webhook_log.txt", "\nSignature error: ".$e->getMessage(), FILE_APPEND);
    http_response_code(400);
    exit();
}

if ($event->type === 'checkout.session.completed') {

    $session = $event->data->object;
    $email = $session->customer_email;
    $payment_intent = $session->payment_intent;

    file_put_contents("webhook_log.txt", "\nCheckout completed for: ".$email, FILE_APPEND);

    $user_stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $user_stmt->execute([$email]);
    $user = $user_stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {

        $order_stmt = $conn->prepare("
            SELECT * FROM orders 
            WHERE user_id=? AND status='pending'
            ORDER BY id DESC LIMIT 1
        ");
        $order_stmt->execute([$user['id']]);
        $order = $order_stmt->fetch(PDO::FETCH_ASSOC);

        if ($order) {

            // ✅ Corrected update
            $update = $conn->prepare("
                UPDATE orders 
                SET status='paid',
                    payment_method='stripe',
                    transaction_id=? 
                WHERE id=?
            ");

            $result = $update->execute([$payment_intent, $order['id']]);

            if($result){
                file_put_contents("webhook_log.txt", "\nUpdate executed OK\n", FILE_APPEND);
            } else {
                file_put_contents("webhook_log.txt", "\nUpdate FAILED\n", FILE_APPEND);
            }

            // Get plan
            $plan_stmt = $conn->prepare("SELECT * FROM plans WHERE id=?");
            $plan_stmt->execute([$order['plan_id']]);
            $plan = $plan_stmt->fetch(PDO::FETCH_ASSOC);

            // Safe expiry calculation
            $days = (int)$plan['duration_days'];
            if ($days <= 0) $days = 365;

            $expiry = date('Y-m-d', strtotime("+$days days"));

            // Generate license
            $license_key = strtoupper(
                substr(bin2hex(random_bytes(16)), 0, 8) . '-' .
                substr(bin2hex(random_bytes(16)), 0, 8) . '-' .
                substr(bin2hex(random_bytes(16)), 0, 8)
            );

            $license_stmt = $conn->prepare("
                INSERT INTO licenses 
                (user_id, order_id, license_key, status, expires_at) 
                VALUES (?,?,?,?,?)
            ");

            $license_stmt->execute([
                $user['id'],
                $order['id'],
                $license_key,
                'active',
                $expiry
            ]);

            file_put_contents("webhook_log.txt", "\nLicense generated: ".$license_key."\n", FILE_APPEND);

            list($subj, $html) = EmailTemplate::get('payment_success', ['plan_name' => $plan['name'] ?? '', 'license_key' => $license_key]);
            Helper::sendMail($email, $subj, $html);
        }
    }
}

if ($event->type === 'payment_intent.payment_failed') {
    $obj = $event->data->object;
    $email = $obj->charges->data[0]->billing_details->email ?? null;
    if ($email) {
        list($subj, $html) = EmailTemplate::get('payment_failed', []);
        Helper::sendMail($email, $subj, $html);
    }
}

if ($event->type === 'payment_intent.processing' || $event->type === 'checkout.session.async_payment_succeeded') {
    $obj = $event->data->object;
    $email = $obj->customer_email ?? ($obj->charges->data[0]->billing_details->email ?? null);
    if ($email) {
        list($subj, $html) = EmailTemplate::get('payment_pending', []);
        Helper::sendMail($email, $subj, $html);
    }
}

http_response_code(200);
