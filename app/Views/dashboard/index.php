<?php

use App\Models\Pokemon;

$tabs = [
    'todas' => 'Todas',
    'pendentes' => 'Pendentes',
    'concluidas' => 'Concluídas',
];
?>
<section class="page-head">
    <div>
        <h1>Olá, Treinador!</h1>
        <p>Essas são as suas missões de treinador. Bora completar todas?</p>
    </div>
    <a href="<?= url('/tasks/create') ?>" class="btn btn-primary">+ Nova missão</a>
</section>

<section class="stats">
    <div class="stat-card">
        <span class="stat-label">Pendentes</span>
        <strong><?= $stats['pending'] ?></strong>
        <?php if ($stats['late'] > 0): ?>
            <small class="text-late"><?= $stats['late'] ?> atrasada<?= $stats['late'] > 1 ? 's' : '' ?></small>
        <?php else: ?>
            <small>Nenhuma atrasada</small>
        <?php endif ?>
    </div>

    <div class="stat-card">
        <span class="stat-label">Concluídas</span>
        <strong><?= $stats['done'] ?></strong>
        <small>de <?= $stats['total'] ?> missões</small>
    </div>

    <div class="stat-card">
        <span class="stat-label">Pokémon registrados</span>
        <strong><?= $totalPokemon ?></strong>
        <small><?= count($team) ?>/<?= Pokemon::MAX_TEAM ?> no time</small>
    </div>

    <div class="stat-card">
        <span class="stat-label">Progresso</span>
        <strong><?= $stats['progress'] ?>%</strong>
        <div class="xp-bar"><span style="width: <?= $stats['progress'] ?>%"></span></div>
    </div>
</section>

<div class="dashboard-grid">
    <section class="panel">
        <div class="panel-head">
            <h2>Minhas missões</h2>
            <nav class="tabs">
                <?php foreach ($tabs as $key => $label): ?>
                    <a href="<?= url('/dashboard' . ($key !== 'todas' ? '?filtro=' . $key : '')) ?>" class="<?= $filter === $key ? 'active' : '' ?>"><?= $label ?></a>
                <?php endforeach ?>
            </nav>
        </div>

        <?php if (!$tasks): ?>
            <div class="empty-state">
                <img src="<?= url('img/pokeball.svg') ?>" alt="">
                <h3>Nenhuma missão por aqui</h3>
                <p>
                    <?php if ($filter === 'todas'): ?>
                        Que tal criar sua primeira missão de treinador?
                    <?php else: ?>
                        Não há missões nesse filtro.
                    <?php endif ?>
                </p>
                <a href="<?= url('/tasks/create') ?>" class="btn btn-outline">Criar missão</a>
            </div>
        <?php else: ?>
            <ul class="task-list">
                <?php foreach ($tasks as $task): ?>
                    <li class="task-item<?= $task->done ? ' is-done' : '' ?>">
                        <form method="POST" action="<?= url('/tasks/' . $task->id . '/toggle') ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="filtro" value="<?= e($filter) ?>">
                            <button type="submit" class="check-btn" title="<?= $task->done ? 'Reabrir missão' : 'Marcar como concluída' ?>"></button>
                        </form>

                        <div class="task-body">
                            <h3><?= e($task->title) ?></h3>
                            <?php if ($task->description): ?>
                                <p><?= nl2br(e($task->description)) ?></p>
                            <?php endif ?>

                            <div class="task-meta">
                                <span class="tag tag-<?= e($task->category) ?>"><?= e($task->categoryLabel()) ?></span>
                                <span class="meta-item">Prioridade <?= e(mb_strtolower($task->priorityLabel())) ?></span>
                                <?php if ($task->dueDate): ?>
                                    <span class="meta-item<?= $task->isLate() ? ' text-late' : '' ?>">
                                        Prazo: <?= format_date($task->dueDate) ?><?= $task->isLate() ? ' (atrasada)' : '' ?>
                                    </span>
                                <?php endif ?>
                            </div>
                        </div>

                        <div class="task-actions">
                            <a href="<?= url('/tasks/' . $task->id . '/edit') ?>" class="link-btn">Editar</a>
                            <form method="POST" action="<?= url('/tasks/' . $task->id . '/delete') ?>" data-confirm="Excluir a missão &quot;<?= e($task->title) ?>&quot;?">
                                <?= csrf_field() ?>
                                <input type="hidden" name="filtro" value="<?= e($filter) ?>">
                                <button type="submit" class="link-btn danger">Excluir</button>
                            </form>
                        </div>
                    </li>
                <?php endforeach ?>
            </ul>
        <?php endif ?>
    </section>

    <aside class="panel team-panel">
        <div class="panel-head">
            <h2>Meu time</h2>
            <a href="<?= url('/pokemon') ?>" class="panel-link">Ver todos</a>
        </div>

        <div class="team-slots">
            <?php for ($i = 0; $i < Pokemon::MAX_TEAM; $i++): ?>
                <?php if (isset($team[$i])): ?>
                    <a href="<?= url('/pokemon/' . $team[$i]->id . '/edit') ?>" class="slot type-<?= e($team[$i]->type) ?>">
                        <img src="<?= e($team[$i]->spriteUrl()) ?>" alt="<?= e($team[$i]->species) ?>" loading="lazy">
                        <span><?= e($team[$i]->displayName()) ?></span>
                        <small>Nv. <?= $team[$i]->level ?></small>
                    </a>
                <?php else: ?>
                    <div class="slot empty">
                        <img src="<?= url('img/pokeball.svg') ?>" alt="">
                        <small>Vazio</small>
                    </div>
                <?php endif ?>
            <?php endfor ?>
        </div>

        <a href="<?= url('/pokemon/create') ?>" class="btn btn-outline btn-block">Registrar captura</a>
        <a href="<?= url('/pokemon') ?>" class="btn btn-ghost btn-block">Gerenciar Pokémon</a>
    </aside>
</div>