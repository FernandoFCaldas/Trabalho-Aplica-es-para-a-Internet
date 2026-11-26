<?php

namespace App\Models;

class User
{
    public $id;
    public $name;
    public $email;
    public $password;
    public $starter;
    public $createdAt;

    public static function fromArray(array $data)
    {
        $user = new self();
        $user->id = isset($data['id']) ? (int) $data['id'] : null;
        $user->name = $data['name'] ?? '';
        $user->email = $data['email'] ?? '';
        $user->password = $data['password'] ?? '';
        $user->starter = $data['starter'] ?? null;
        $user->createdAt = $data['created_at'] ?? null;

        return $user;
    }
}