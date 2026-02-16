<?php

class Helper {

    public static function sendMail($to, $subject, $body) {
        require_once __DIR__ . '/Email.php';
        return Email::send($to, $subject, $body);
    }
}
