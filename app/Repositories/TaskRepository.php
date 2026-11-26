<?php

namespace App\Repositories;

use App\Models\Task;

class TaskRepository extends Repository
{
    public function allByUser($userId, $filter = 'todas')
    {
        $sql = 'SELECT * FROM tasks WHERE user_id = ?';

        if ($filter === 'pendentes') {
            $sql .= ' AND done = 0';
        } elseif ($filter === 'concluidas') {
            $sql .= ' AND done = 1';
        }

        $sql .= " ORDER BY done ASC, FIELD(priority, 'alta', 'media', 'baixa'), due_date IS NULL, due_date ASC, created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);

        return array_map(function ($row) {
            return Task::fromArray($row);
        }, $stmt->fetchAll());
    }

    public function find($id, $userId)
    {
        $stmt = $this->db->prepare('SELECT * FROM tasks WHERE id = ? AND user_id = ? LIMIT 1');
        $stmt->execute([$id, $userId]);
        $row = $stmt->fetch();

        return $row ? Task::fromArray($row) : null;
    }

    public function create(Task $task)
    {
        $stmt = $this->db->prepare(
            'INSERT INTO tasks (user_id, title, description, category, priority, due_date, done)
             VALUES (:user_id, :title, :description, :category, :priority, :due_date, :done)'
        );

        $stmt->execute([
            'user_id' => $task->userId,
            'title' => $task->title,
            'description' => $task->description ?: null,
            'category' => $task->category,
            'priority' => $task->priority,
            'due_date' => $task->dueDate ?: null,
            'done' => $task->done ? 1 : 0,
        ]);

        $task->id = (int) $this->db->lastInsertId();

        return $task;
    }

    public function update(Task $task)
    {
        $stmt = $this->db->prepare(
            'UPDATE tasks
                SET title = :title, description = :description, category = :category,
                    priority = :priority, due_date = :due_date, done = :done
              WHERE id = :id AND user_id = :user_id'
        );

        return $stmt->execute([
            'title' => $task->title,
            'description' => $task->description ?: null,
            'category' => $task->category,
            'priority' => $task->priority,
            'due_date' => $task->dueDate ?: null,
            'done' => $task->done ? 1 : 0,
            'id' => $task->id,
            'user_id' => $task->userId,
        ]);
    }

    public function toggle($id, $userId)
    {
        $stmt = $this->db->prepare('UPDATE tasks SET done = NOT done WHERE id = ? AND user_id = ?');

        return $stmt->execute([$id, $userId]);
    }

    public function delete($id, $userId)
    {
        $stmt = $this->db->prepare('DELETE FROM tasks WHERE id = ? AND user_id = ?');

        return $stmt->execute([$id, $userId]);
    }

    public function stats($userId)
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) AS total,
                    COALESCE(SUM(done = 1), 0) AS done,
                    COALESCE(SUM(done = 0 AND due_date < CURDATE()), 0) AS late
               FROM tasks
              WHERE user_id = ?'
        );
        $stmt->execute([$userId]);
        $row = $stmt->fetch();

        $total = (int) $row['total'];
        $done = (int) $row['done'];

        return [
            'total' => $total,
            'done' => $done,
            'pending' => $total - $done,
            'late' => (int) $row['late'],
            'progress' => $total > 0 ? (int) round($done / $total * 100) : 0,
        ];
    }
}