<?php

use App\Models\Task;

$editing = $task->id !== null;
$action = $editing ? url('/tasks/' . $task->id . '/update') : url('/tasks');
$category = old('category', $task->category);
$priority = old('priority', $task->priority);
$done = has_old() ? old('done') !== '' : $task->done;
?>
<section class="page-head">
    <div>
        <a href="<?= url('/dashboard') ?>" class="back-link">&larr; Voltar para o dashboard</a>
        <h1><?= $editing ? 'Editar missão' : 'Nova missão' ?></h1>
        <p><?= $editing ? 'Ajuste os detalhes da sua missão.' : 'Defina um objetivo para a sua jornada.' ?></p>
    </div>
</section>

<div class="panel form-panel">
    <form method="POST" action="<?= $action ?>" class="form">
        <?= csrf_field() ?>

        <div class="field<?= error_class('title') ?>">
            <label for="title">Título da missão</label>
            <input type="text" id="title" name="title" maxlength="150" value="<?= e(old('title', $task->title)) ?>" placeholder="Ex: Capturar um Eevee na Rota 4" required autofocus>
            <?= field_error('title') ?>
        </div>

        <div class="field<?= error_class('description') ?>">
            <label for="description">Descrição <span class="optional">(opcional)</span></label>
            <textarea id="description" name="description" rows="4" maxlength="1000" placeholder="Detalhes, local, estratégia..."><?= e(old('description', $task->description)) ?></textarea>
            <?= field_error('description') ?>
        </div>

        <div class="form-row">
            <div class="field<?= error_class('category') ?>">
                <label for="category">Categoria</label>
                <select id="category" name="category" required>
                    <?php foreach (Task::CATEGORIES as $key => $label): ?>
                        <option value="<?= e($key) ?>" <?= $category === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach ?>
                </select>
                <?= field_error('category') ?>
            </div>

            <div class="field<?= error_class('due_date') ?>">
                <label for="due_date">Prazo <span class="optional">(opcional)</span></label>
                <input type="date" id="due_date" name="due_date" value="<?= e(old('due_date', $task->dueDate)) ?>">
                <?= field_error('due_date') ?>
            </div>
        </div>

        <div class="field<?= error_class('priority') ?>">
            <span class="label">Prioridade</span>
            <div class="pill-group">
                <?php foreach (Task::PRIORITIES as $key => $label): ?>
                    <label class="pill pill-<?= e($key) ?>">
                        <input type="radio" name="priority" value="<?= e($key) ?>" <?= $priority === $key ? 'checked' : '' ?>>
                        <span><?= e($label) ?></span>
                    </label>
                <?php endforeach ?>
            </div>
            <?= field_error('priority') ?>
        </div>

        <?php if ($editing): ?>
            <label class="checkbox">
                <input type="checkbox" name="done" value="1" <?= $done ? 'checked' : '' ?>>
                Missão concluída
            </label>
        <?php endif ?>

        <div class="form-actions">
            <a href="<?= url('/dashboard') ?>" class="btn btn-ghost">Cancelar</a>
            <button type="submit" class="btn btn-primary"><?= $editing ? 'Salvar alterações' : 'Adicionar missão' ?></button>
        </div>
    </form>
</div>