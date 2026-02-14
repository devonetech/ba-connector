<?php

class Auth
{
    public static function start()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function login($user)
    {
        self::start();

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role']    = $user['role'];
        $_SESSION['name']    = $user['name'];
    }

    public static function logout()
    {
        self::start();
        session_unset();
        session_destroy();
    }

    public static function check()
    {
        self::start();
        return isset($_SESSION['user_id']);
    }

    public static function requireLogin()
    {
        self::start();

        if (!isset($_SESSION['user_id'])) {
            header("Location: /login.php");
            exit();
        }
    }

    public static function requireAdmin()
    {
        self::start();

        if (!isset($_SESSION['user_id'])) {
            header("Location: /login.php");
            exit();
        }

        if ($_SESSION['role'] !== 'admin') {
            header("Location: /dashboard.php");
            exit();
        }
    }
}
