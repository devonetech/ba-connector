<?php
class Captcha {
    public static function getConfig(PDO $conn) {
        $conn->exec("
            CREATE TABLE IF NOT EXISTS captcha_settings (
                id INT PRIMARY KEY DEFAULT 1,
                is_enabled TINYINT(1) NOT NULL DEFAULT 0,
                provider VARCHAR(20) NOT NULL DEFAULT 'recaptcha',
                site_key VARCHAR(255) DEFAULT NULL,
                secret_key VARCHAR(255) DEFAULT NULL,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        ");
        $row = $conn->query("SELECT * FROM captcha_settings WHERE id=1")->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            $conn->prepare("INSERT INTO captcha_settings (id, is_enabled, provider, site_key, secret_key) VALUES (1,0,'recaptcha',NULL,NULL)")->execute();
            $row = ['is_enabled'=>0,'provider'=>'recaptcha','site_key'=>null,'secret_key'=>null];
        }
        return $row;
    }

    public static function isEnabled(PDO $conn) {
        $cfg = self::getConfig($conn);
        return !empty($cfg['is_enabled']) && !empty($cfg['site_key']) && !empty($cfg['secret_key']);
    }

    public static function render(PDO $conn) {
        $cfg = self::getConfig($conn);
        if (empty($cfg['is_enabled']) || empty($cfg['site_key'])) return '';
        if ($cfg['provider'] === 'recaptcha') {
            $site = htmlspecialchars($cfg['site_key']);
            return '<script src="https://www.google.com/recaptcha/api.js" async defer></script><div class="g-recaptcha" data-sitekey="'.$site.'"></div>';
        }
        return '';
    }

    public static function verifyFromPost(PDO $conn) {
        $cfg = self::getConfig($conn);
        if (empty($cfg['is_enabled'])) return true;
        if ($cfg['provider'] === 'recaptcha') {
            $response = $_POST['g-recaptcha-response'] ?? '';
            if (!$response) return false;
            $secret = $cfg['secret_key'];
            $verifyUrl = 'https://www.google.com/recaptcha/api/siteverify';
            $data = http_build_query([
                'secret' => $secret,
                'response' => $response,
                'remoteip' => $_SERVER['REMOTE_ADDR'] ?? null
            ]);
            $opts = ['http' => ['method' => 'POST', 'header' => "Content-Type: application/x-www-form-urlencoded\r\n", 'content' => $data, 'timeout' => 5]];
            $res = @file_get_contents($verifyUrl, false, stream_context_create($opts));
            if (!$res) return false;
            $json = json_decode($res, true);
            return isset($json['success']) && $json['success'] === true;
        }
        return false;
    }
}
