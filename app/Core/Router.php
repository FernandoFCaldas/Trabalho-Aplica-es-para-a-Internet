<?php

namespace App\Core;

class Router
{
    private $routes = [];

    public function get($path, $action)
    {
        $this->add('GET', $path, $action);
    }

    public function post($path, $action)
    {
        $this->add('POST', $path, $action);
    }

    private function add($method, $path, $action)
    {
        $pattern = preg_replace('#\{\w+\}#', '(\d+)', $path);

        $this->routes[$method]['#^' . $pattern . '$#'] = $action;
    }

    public function dispatch()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = current_path();

        foreach ($this->routes[$method] ?? [] as $pattern => $action) {
            if (!preg_match($pattern, $path, $params)) {
                continue;
            }

            if ($method === 'POST' && !Session::checkToken($_POST['_token'] ?? '')) {
                $this->error(419, 'Sua sessão expirou. Volte e tente de novo.');
                return;
            }

            array_shift($params);

            [$class, $function] = $action;
            $controller = new $class();
            $controller->$function(...$params);
            return;
        }

        $this->error(404, 'Essa página fugiu para o mato alto. Não encontramos o que você procurava.');
    }

    private function error($code, $message)
    {
        http_response_code($code);
        View::render('errors/page', [
            'title' => 'Erro ' . $code,
            'code' => $code,
            'message' => $message,
        ], 'auth');
    }
}