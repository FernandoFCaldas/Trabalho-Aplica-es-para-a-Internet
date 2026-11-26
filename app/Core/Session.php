<?php

namespace App\Core;

class Session
{
    private static $flashed = [];

    public static function start()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        self::$flashed = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
    }

    public static function get($key, $default = null)
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function set($key, $value)
    {
        $_SESSION[$key] = $value;
    }

    public static function remove($key)
    {
        unset($_SESSION[$key]);
    }

    public static function flash($key, $value)
    {
        $_SESSION['_flash'][$key] = $value;
    }

    public static function getFlash($key, $default = null)
    {
        return self::$flashed[$key] ?? $default;
    }

    public static function token()
    {
        if (empty($_SESSION['_token'])) {
            $_SESSION['_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['_token'];
    }

    public static function checkToken($token)
    {
        return !empty($_SESSION['_token']) && hash_equals($_SESSION['_token'], (string) $token);
    }
}