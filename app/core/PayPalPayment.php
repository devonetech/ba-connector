<?php

class PayPalPayment {

    public static function createOrder($order, $gateway)
    {
        $config = json_decode($gateway['config'], true);

        if (!$config || empty($config['public_key']) || empty($config['secret_key'])) {
            return false;
        }

        $mode = $gateway['mode'] === 'live' ? 'live' : 'test';

        $base = $mode === 'live'
            ? "https://api-m.paypal.com"
            : "https://api-m.sandbox.paypal.com";

        /* ========================
           GET ACCESS TOKEN
        ======================== */
        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => $base . "/v1/oauth2/token",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERPWD => $config['public_key'] . ":" . $config['secret_key'],
            CURLOPT_POSTFIELDS => "grant_type=client_credentials",
            CURLOPT_POST => true
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        $json = json_decode($response, true);

        if (!isset($json['access_token'])) {
               return false;
           }

        $accessToken = $json['access_token'];

        /* ========================
           CREATE PAYPAL ORDER
        ======================== */
        $orderData = [
            "intent" => "CAPTURE",
            "purchase_units" => [[
                "reference_id" => "order_" . $order['id'],
                "amount" => [
                    "currency_code" => "USD",
                    "value" => number_format($order['amount'], 2, '.', '')
                ]
            ]],
            "application_context" => [
                "return_url" => BASE_URL . "paypal_success.php?order_id=" . $order['id'],
                "cancel_url" => BASE_URL . "pricing.php"
            ]
        ];

        $ch = curl_init();

        curl_setopt_array($ch, [
            CURLOPT_URL => $base . "/v2/checkout/orders",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                "Content-Type: application/json",
                "Authorization: Bearer " . $accessToken
            ],
            CURLOPT_POSTFIELDS => json_encode($orderData),
            CURLOPT_POST => true
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);

        if (!isset($result['links'])) {
            return false;
        }

        /* ========================
           RETURN APPROVAL URL
        ======================== */
        foreach ($result['links'] as $link) {
            if ($link['rel'] === 'approve') {
                return $link['href']; // ✅ THIS MUST BE STRING
            }
        }

        return false;
    }
}
