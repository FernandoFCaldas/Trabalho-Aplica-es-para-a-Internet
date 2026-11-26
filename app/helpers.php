<?php

use App\Core\Session;

function config($key)
{
    static $config = null;

    if ($config === null) {
        $config = require ROOT_PATH . '/config/config.php';
    }

    return $config[$key] ?? null;
}

function base_url()
{
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));

    return rtrim($dir, '/');
}

function url($path = '')
{
    return base_url() . '/' . ltrim($path, '/');
}

function current_path()
{
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $base = base_url();

    if ($base !== '' && strpos($path, $base) === 0) {
        $path = substr($path, strlen($base));
    }

    return '/' . trim($path, '/');
}

function is_active($path)
{
    return strpos(current_path(), $path) === 0 ? 'active' : '';
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function old($field, $default = '')
{
    $old = Session::getFlash('old', []);

    return $old[$field] ?? $default;
}

function has_old()
{
    return !empty(Session::getFlash('old'));
}

function csrf_field()
{
    return '<input type="hidden" name="_token" value="' . e(Session::token()) . '">';
}

function field_error($field)
{
    $errors = Session::getFlash('errors', []);

    if (!isset($errors[$field])) {
        return '';
    }

    return '<small class="field-error">' . e($errors[$field]) . '</small>';
}

function error_class($field)
{
    $errors = Session::getFlash('errors', []);

    return isset($errors[$field]) ? ' has-error' : '';
}

function valid_date($date)
{
    $d = DateTime::createFromFormat('Y-m-d', $date);

    return $d && $d->format('Y-m-d') === $date;
}

function format_date($date)
{
    return $date ? date('d/m/Y', strtotime($date)) : '';
}