<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Models\Task;
use App\Repositories\TaskRepository;

class TaskController extends Controller
{
    private $tasks;

    public function __construct()
    {
        $this->requireAuth();
        $this->tasks = new TaskRepository();
    }

    public function create()
    {
        $this->view('tasks/form', [
            'title' => 'Nova missão',
            'task' => new Task(),
        ]);
    }

    public function store()
    {
        $task = $this->fill(new Task());
        $task->userId = Auth::id();

        $errors = $this->validate($task);

        if ($errors) {
            $this->backWithErrors('/tasks/create', $errors);
        }

        $this->tasks->create($task);

        Session::flash('success', 'Missão "' . $task->title . '" adicionada!');
        $this->redirect('/dashboard');
    }

    public function edit($id)
    {
        $this->view('tasks/form', [
            'title' => 'Editar missão',
            'task' => $this->findOrFail($id),
        ]);
    }

    public function update($id)
    {
        $task = $this->findOrFail($id);
        $this->fill($task);
        $task->done = isset($_POST['done']);

        $errors = $this->validate($task);

        if ($errors) {
            $this->backWithErrors('/tasks/' . $task->id . '/edit', $errors);
        }

        $this->tasks->update($task);

        Session::flash('success', 'Missão atualizada.');
        $this->redirect('/dashboard');
    }

    public function toggle($id)
    {
        $task = $this->findOrFail($id);

        $this->tasks->toggle($task->id, Auth::id());

        Session::flash('success', $task->done ? 'Missão reaberta.' : 'Missão concluída! Mandou bem, treinador.');
        $this->redirect($this->dashboardUrl());
    }

    public function destroy($id)
    {
        $task = $this->findOrFail($id);

        $this->tasks->delete($task->id, Auth::id());

        Session::flash('success', 'Missão removida.');
        $this->redirect($this->dashboardUrl());
    }

    private function findOrFail($id)
    {
        $task = $this->tasks->find((int) $id, Auth::id());

        if (!$task) {
            Session::flash('error', 'Missão não encontrada.');
            $this->redirect('/dashboard');
        }

        return $task;
    }

    private function fill(Task $task)
    {
        $task->title = trim($_POST['title'] ?? '');
        $task->description = trim($_POST['description'] ?? '');
        $task->category = $_POST['category'] ?? '';
        $task->priority = $_POST['priority'] ?? '';
        $task->dueDate = trim($_POST['due_date'] ?? '') ?: null;

        return $task;
    }

    private function validate(Task $task)
    {
        $errors = [];

        if (mb_strlen($task->title) < 3) {
            $errors['title'] = 'Dê um título com pelo menos 3 caracteres.';
        } elseif (mb_strlen($task->title) > 150) {
            $errors['title'] = 'O título pode ter no máximo 150 caracteres.';
        }

        if (mb_strlen($task->description) > 1000) {
            $errors['description'] = 'A descrição pode ter no máximo 1000 caracteres.';
        }

        if (!isset(Task::CATEGORIES[$task->category])) {
            $errors['category'] = 'Escolha uma categoria.';
        }

        if (!isset(Task::PRIORITIES[$task->priority])) {
            $errors['priority'] = 'Escolha a prioridade.';
        }

        if ($task->dueDate && !valid_date($task->dueDate)) {
            $errors['due_date'] = 'Data inválida.';
        }

        return $errors;
    }

    private function dashboardUrl()
    {
        $filter = $_POST['filtro'] ?? '';

        return in_array($filter, ['pendentes', 'concluidas']) ? '/dashboard?filtro=' . $filter : '/dashboard';
    }
}