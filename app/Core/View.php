<?php

namespace App\Core;

class View
{
    public static function render($view, array $data = [], $layout = 'main')
    {
        $data['authUser'] = Auth::user();

        extract($data);

        ob_start();
        require ROOT_PATH . '/app/Views/' . $view . '.php';
        $content = ob_get_clean();

        require ROOT_PATH . '/app/Views/layouts/' . $layout . '.php';
    }
}