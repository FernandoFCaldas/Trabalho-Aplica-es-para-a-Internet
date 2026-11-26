<?php

namespace App\Models;

class Task
{
    const CATEGORIES = [
        'captura' => 'Captura',
        'batalha' => 'Batalha',
        'treino' => 'Treino',
        'exploracao' => 'Exploração',
        'ginasio' => 'Ginásio',
    ];

    const PRIORITIES = [
        'baixa' => 'Baixa',
        'media' => 'Média',
        'alta' => 'Alta',
    ];

    public $id;
    public $userId;
    public $title = '';
    public $description = '';
    public $category = 'captura';
    public $priority = 'media';
    public $dueDate;
    public $done = false;
    public $createdAt;

    public static function fromArray(array $data)
    {
        $task = new self();
        $task->id = isset($data['id']) ? (int) $data['id'] : null;
        $task->userId = isset($data['user_id']) ? (int) $data['user_id'] : null;
        $task->title = $data['title'] ?? '';
        $task->description = $data['description'] ?? '';
        $task->category = $data['category'] ?? 'captura';
        $task->priority = $data['priority'] ?? 'media';
        $task->dueDate = $data['due_date'] ?? null;
        $task->done = !empty($data['done']);
        $task->createdAt = $data['created_at'] ?? null;

        return $task;
    }

    public function categoryLabel()
    {
        return self::CATEGORIES[$this->category] ?? $this->category;
    }

    public function priorityLabel()
    {
        return self::PRIORITIES[$this->priority] ?? $this->priority;
    }

    public function isLate()
    {
        return !$this->done && $this->dueDate && $this->dueDate < date('Y-m-d');
    }
}