<?php

class EmailTemplate {
    private static function layout($title, $content) {
        $app = APP_NAME;
        $style = '<div style="background:#f8fafc;padding:24px"><div style="max-width:640px;margin:0 auto;background:#ffffff;border:1px solid #e5e7eb;border-radius:12px;overflow:hidden"><div style="background:#4f46e5;color:#fff;padding:20px 24px;font-weight:700;font-size:18px">'.$app.'</div><div style="padding:24px;color:#111827;font-family:Arial,Helvetica,sans-serif">'.$content.'</div><div style="background:#f3f4f6;color:#6b7280;padding:16px 24px;font-size:12px">'.$app.'</div></div></div>';
        return $style;
    }

    public static function get($key, $data = []) {
        $app = APP_NAME;
        if ($key === 'verify_email') {
            $link = $data['verify_link'] ?? '#';
            $title = 'Verify your email';
            $body = '<h2 style="margin:0 0 12px">'.$title.'</h2><p style="margin:0 0 16px">Click the button below to verify your email and activate your account.</p><p style="margin:16px 0"><a href="'.$link.'" style="display:inline-block;background:#4f46e5;color:#fff;text-decoration:none;padding:10px 16px;border-radius:8px">Verify Email</a></p><p style="margin:16px 0;font-size:12px;color:#6b7280">If the button does not work, copy and paste this URL:<br>'.$link.'</p>';
            return [$title.' - '.$app, self::layout($title, $body)];
        }
        if ($key === 'welcome') {
            $name = $data['name'] ?? '';
            $title = 'Welcome to '.$app;
            $body = '<h2 style="margin:0 0 12px">'.$title.'</h2><p style="margin:0 0 16px">Hi '.htmlspecialchars($name).', your account has been created. Please verify your email to access your dashboard.</p>';
            return [$title, self::layout($title, $body)];
        }
        if ($key === 'email_verified') {
            $name = $data['name'] ?? '';
            $title = 'Email verified';
            $body = '<h2 style="margin:0 0 12px">'.$title.'</h2><p style="margin:0 0 16px">Hi '.htmlspecialchars($name).', your email has been verified. You can now log in to your account.</p>';
            return [$title.' - '.$app, self::layout($title, $body)];
        }
        if ($key === 'payment_success') {
            $plan = $data['plan_name'] ?? 'Your Plan';
            $license = $data['license_key'] ?? '';
            $title = 'Payment successful';
            $body = '<h2 style="margin:0 0 12px">'.$title.'</h2><p style="margin:0 0 8px">Thank you for your purchase of <strong>'.htmlspecialchars($plan).'</strong>.</p><p style="margin:0 0 8px"><strong>License Key:</strong> '.$license.'</p><p style="margin:0">You can view your license in your dashboard.</p>';
            return [$title.' - '.$app, self::layout($title, $body)];
        }
        if ($key === 'payment_failed') {
            $title = 'Payment failed';
            $body = '<h2 style="margin:0 0 12px">'.$title.'</h2><p style="margin:0">Your payment could not be processed. Please try again.</p>';
            return [$title.' - '.$app, self::layout($title, $body)];
        }
        if ($key === 'payment_pending') {
            $title = 'Payment pending';
            $body = '<h2 style="margin:0 0 12px">'.$title.'</h2><p style="margin:0">Your payment is being processed. We will notify you once it completes.</p>';
            return [$title.' - '.$app, self::layout($title, $body)];
        }
        if ($key === 'license_activated') {
            $license = $data['license_key'] ?? '';
            $domain = $data['domain'] ?? '';
            $title = 'License activated';
            $body = '<h2 style="margin:0 0 12px">'.$title.'</h2><p style="margin:0 0 8px">Your license <strong>'.$license.'</strong> has been activated for <strong>'.htmlspecialchars($domain).'</strong>.</p>';
            return [$title.' - '.$app, self::layout($title, $body)];
        }
        if ($key === 'license_expiry') {
            $plan = $data['plan_name'] ?? 'Your Plan';
            $expires = $data['expires_at'] ?? '';
            $title = 'License expiring soon';
            $body = '<h2 style="margin:0 0 12px">'.$title.'</h2><p style="margin:0">Your license for <strong>'.htmlspecialchars($plan).'</strong> expires on <strong>'.htmlspecialchars($expires).'</strong>.</p>';
            return [$title.' - '.$app, self::layout($title, $body)];
        }
        if ($key === 'support_new') {
            $subject = $data['subject'] ?? 'Support ticket received';
            $bodyHtml = $data['html'] ?? '<p>We have received your request.</p>';
            return [$subject.' - '.$app, self::layout($subject, $bodyHtml)];
        }
        if ($key === 'support_reply') {
            $subject = 'Support reply';
            $message = $data['message'] ?? '';
            $bodyHtml = '<h2 style="margin:0 0 12px">Support Team Reply</h2><div>'.nl2br(htmlspecialchars($message)).'</div>';
            return [$subject.' - '.$app, self::layout($subject, $bodyHtml)];
        }
        $title = $data['subject'] ?? ('Notification - '.$app);
        $content = $data['html'] ?? '<p></p>';
        return [$title, self::layout($title, $content)];
    }
}
