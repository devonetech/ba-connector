<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/Database.php';

class Email {

    private static function getConfig() {
        $db = new Database();
        $conn = $db->connect();
        $conn->exec("
            CREATE TABLE IF NOT EXISTS email_settings (
                id INT PRIMARY KEY DEFAULT 1,
                provider VARCHAR(20) NOT NULL DEFAULT 'smtp',
                is_enabled TINYINT(1) NOT NULL DEFAULT 1,
                config TEXT,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        ");
        $stmt = $conn->prepare("SELECT * FROM email_settings WHERE id=1");
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            $ins = $conn->prepare("INSERT INTO email_settings (id, provider, is_enabled, config) VALUES (1,'smtp',0,'{}')");
            $ins->execute();
            $row = ['provider' => 'smtp', 'is_enabled' => 0, 'config' => '{}'];
        }
        $cfg = json_decode($row['config'] ?? '{}', true);
        return [
            'provider' => $row['provider'] ?? 'smtp',
            'enabled'  => (int)($row['is_enabled'] ?? 0),
            'config'   => is_array($cfg) ? $cfg : []
        ];
    }

    public static function send($to, $subject, $html, $text = null) {
        $settings = self::getConfig();
        if (!$settings['enabled']) {
            return false;
        }
        $provider = $settings['provider'];
        if ($provider === 'brevo') {
            return self::sendBrevo($settings['config'], $to, $subject, $html, $text);
        }
        if ($provider === 'ses' || $provider === 'smtp') {
            $cfg = $settings['config'];
            if (!empty($cfg['host']) && !empty($cfg['username'])) {
                return self::sendSMTP($cfg, $to, $subject, $html, $text);
            }
            return self::sendMailNative($cfg, $to, $subject, $html, $text);
        }
        return self::sendMailNative($settings['config'], $to, $subject, $html, $text);
    }

    private static function sendBrevo($cfg, $to, $subject, $html, $text) {
        $apiKey = $cfg['api_key'] ?? '';
        $fromEmail = $cfg['from_email'] ?? ('no-reply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost'));
        $fromName  = $cfg['from_name'] ?? APP_NAME;
        $payload = [
            'sender' => ['email' => $fromEmail, 'name' => $fromName],
            'to'     => [['email' => $to]],
            'subject' => $subject,
            'htmlContent' => $html,
        ];
        if ($text) {
            $payload['textContent'] = $text;
        }
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.brevo.com/v3/smtp/email");
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "api-key: ".$apiKey,
            "Content-Type: application/json",
            "accept: application/json"
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $resp = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return $code >= 200 && $code < 300;
    }

    private static function sendMailNative($cfg, $to, $subject, $html, $text) {
        $fromEmail = $cfg['from_email'] ?? ('no-reply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost'));
        $fromName  = $cfg['from_name'] ?? APP_NAME;
        $headers = [];
        $headers[] = "MIME-Version: 1.0";
        $headers[] = "Content-type:text/html;charset=UTF-8";
        $headers[] = "From: {$fromName} <{$fromEmail}>";
        if (!empty($cfg['reply_to'])) {
            $headers[] = "Reply-To: ".$cfg['reply_to'];
        }
        return mail($to, $subject, $html, implode("\r\n", $headers));
    }

    private static function sendSMTP($cfg, $to, $subject, $html, $text) {
        $host = $cfg['host'] ?? '';
        $port = (int)($cfg['port'] ?? 587);
        $username = $cfg['username'] ?? '';
        $password = $cfg['password'] ?? '';
        $encryption = strtolower($cfg['encryption'] ?? 'tls');
        $fromEmail = $cfg['from_email'] ?? ('no-reply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost'));
        $fromName  = $cfg['from_name'] ?? APP_NAME;
        $replyTo   = $cfg['reply_to'] ?? '';
        $transport = ($encryption === 'ssl') ? 'ssl://' : 'tcp://';
        $fp = @stream_socket_client($transport.$host.':'.$port, $errno, $errstr, 15, STREAM_CLIENT_CONNECT);
        if (!$fp) return false;
        stream_set_timeout($fp, 15);
        $r = fgets($fp, 515);
        fputs($fp, "EHLO ".$_SERVER['HTTP_HOST']."\r\n");
        $r = fgets($fp, 515);
        if ($encryption === 'tls') {
            fputs($fp, "STARTTLS\r\n");
            $r = fgets($fp, 515);
            stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
            fputs($fp, "EHLO ".$_SERVER['HTTP_HOST']."\r\n");
            $r = fgets($fp, 515);
        }
        fputs($fp, "AUTH LOGIN\r\n");
        $r = fgets($fp, 515);
        fputs($fp, base64_encode($username)."\r\n");
        $r = fgets($fp, 515);
        fputs($fp, base64_encode($password)."\r\n");
        $r = fgets($fp, 515);
        fputs($fp, "MAIL FROM:<".$fromEmail.">\r\n");
        $r = fgets($fp, 515);
        fputs($fp, "RCPT TO:<".$to.">\r\n");
        $r = fgets($fp, 515);
        fputs($fp, "DATA\r\n");
        $r = fgets($fp, 515);
        $headers = [];
        $headers[] = "From: ".$fromName." <".$fromEmail.">";
        $headers[] = "To: <".$to.">";
        $headers[] = "Subject: ".$subject;
        $headers[] = "MIME-Version: 1.0";
        $headers[] = "Content-Type: text/html; charset=UTF-8";
        if ($replyTo) {
            $headers[] = "Reply-To: ".$replyTo;
        }
        $data = implode("\r\n", $headers)."\r\n\r\n".$html."\r\n.\r\n";
        fputs($fp, $data);
        $r = fgets($fp, 515);
        fputs($fp, "QUIT\r\n");
        fclose($fp);
        return true;
    }
}

