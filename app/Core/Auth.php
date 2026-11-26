<?php

namespace App\Core;

class Auth
{
    public static function login($user)
    {
        session_regenerate_id(true);

        Session::set('user', [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'starter' => $user->starter,
        ]);
    }

    public static function logout()
    {
        Session::remove('user');
        session_regenerate_id(true);
    }

    public static function check()
    {
        return Session::get('user') !== null;
    }

    public static function user()
    {
        return Session::get('user');
    }

    public static function id()
    {
        $user = Session::get('user');

        return $user ? (int) $user['id'] : null;
    }
}