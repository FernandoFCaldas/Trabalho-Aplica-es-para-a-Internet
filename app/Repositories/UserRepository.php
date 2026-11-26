<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository extends Repository
{
    public function findById($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row ? User::fromArray($row) : null;
    }

    public function findByEmail($email)
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([mb_strtolower($email)]);
        $row = $stmt->fetch();

        return $row ? User::fromArray($row) : null;
    }

    public function emailExists($email)
    {
        return $this->findByEmail($email) !== null;
    }

    public function create(User $user)
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (name, email, password, starter) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$user->name, mb_strtolower($user->email), $user->password, $user->starter]);

        $user->id = (int) $this->db->lastInsertId();

        return $user;
    }
}