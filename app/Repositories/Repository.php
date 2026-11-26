<?php

namespace App\Repositories;

use App\Core\Database;

abstract class Repository
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }
}