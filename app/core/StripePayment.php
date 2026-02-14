<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use Stripe\Stripe;
use Stripe\Checkout\Session;

class StripePayment {

    public static function createCheckout($plan, $user, $config, $order_id) {

        /* Validate Secret Key */
        if (empty($config['secret_key'])) {
            die("Stripe secret key missing.");
        }

        Stripe::setApiKey($config['secret_key']);

        $session = Session::create([
            'payment_method_types' => ['card'],
            'mode' => 'payment',

            'customer_email' => $user['email'],

            'metadata' => [
                'order_id' => $order_id,
                'user_id'  => $user['id'],
                'plan_id'  => $plan['id']
            ],

            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => $plan['name'],
                    ],
                    'unit_amount' => (int)($plan['price'] * 100),
                ],
                'quantity' => 1,
            ]],

            'success_url' => BASE_URL . 'success.php?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'  => BASE_URL . 'pricing.php',
        ]);

        return $session->url;
    }
}
