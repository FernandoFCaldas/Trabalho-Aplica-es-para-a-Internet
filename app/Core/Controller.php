<?php

namespace App\Core;

abstract class Controller
{
    protected function view($view, array $data = [], $layout = 'main')
    {
        View::render($view, $data, $layout);
    }

    protected function redirect($path)
    {
        header('Location: ' . url($path));
        exit;
    }

    protected function backWithErrors($path, array $errors, $old = null)
    {
        Session::flash('errors', $errors);
        Session::flash('old', $old ?? $_POST);

        $this->redirect($path);
    }

    protected function requireAuth()
    {
        if (!Auth::check()) {
            Session::flash('error', 'Faça login para continuar sua jornada.');
            $this->redirect('/login');
        }
    }

    protected function guestOnly()
    {
        if (Auth::check()) {
            $this->redirect('/dashboard');
        }
    }
}