<?php

define('ROOT_PATH', dirname(__DIR__));

date_default_timezone_set('America/Sao_Paulo');

spl_autoload_register(function ($class) {
    $prefix = 'App\\';

    if (strpos($class, $prefix) !== 0) {
        return;
    }

    $file = ROOT_PATH . '/app/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

require ROOT_PATH . '/app/helpers.php';

set_exception_handler(function ($e) {
    error_log((string) $e);

    http_response_code(500);
    App\Core\View::render('errors/page', [
        'title' => 'Erro 500',
        'code' => 500,
        'message' => 'Algo deu errado por aqui. Tente novamente em instantes.',
    ], 'auth');
});

App\Core\Session::start();