<?php

use App\Models\Pokemon;

$tabs = [
    'todos' => 'Todos',
    'time' => 'No time',
];
?>
<section class="page-head">
    <div>
        <h1>Meus Pokémon</h1>
        <p>Você tem <?= $total ?> Pokémon registrado<?= $total !== 1 ? 's' : '' ?>, <?= $teamCount ?> de <?= Pokemon::MAX_TEAM ?> no time principal.</p>
    </div>
    <a href="<?= url('/pokemon/create') ?>" class="btn btn-primary">+ Registrar Pokémon</a>
</section>

<div class="toolbar">
    <nav class="tabs">
        <?php foreach ($tabs as $key => $label): ?>
            <?php
            $query = array_filter(['filtro' => $key !== 'todos' ? $key : null, 'busca' => $search]);
            ?>
            <a href="<?= url('/pokemon') . ($query ? '?' . e(http_build_query($query)) : '') ?>" class="<?= $filter === $key ? 'active' : '' ?>"><?= $label ?></a>
        <?php endforeach ?>
    </nav>

    <form method="GET" action="<?= url('/pokemon') ?>" class="search">
        <?php if ($filter !== 'todos'): ?>
            <input type="hidden" name="filtro" value="<?= e($filter) ?>">
        <?php endif ?>
        <input type="search" name="busca" value="<?= e($search) ?>" placeholder="Buscar por espécie ou apelido">
        <button type="submit" class="btn btn-ghost">Buscar</button>
    </form>
</div>

<?php if (!$pokemons): ?>
    <div class="panel empty-state">
        <img src="<?= url('img/pokeball.svg') ?>" alt="">
        <h3>Nenhum Pokémon encontrado</h3>
        <p><?= $search !== '' ? 'Nenhum resultado para "' . e($search) . '".' : 'Registre sua primeira captura!' ?></p>
        <a href="<?= url('/pokemon/create') ?>" class="btn btn-outline">Registrar Pokémon</a>
    </div>
<?php else: ?>
    <div class="poke-grid">
        <?php foreach ($pokemons as $pokemon): ?>
            <article class="poke-card type-<?= e($pokemon->type) ?>">
                <div class="poke-sprite">
                    <span class="dex-number"><?= $pokemon->dexNumber() ?></span>
                    <?php if ($pokemon->inTeam): ?>
                        <span class="team-badge">Time</span>
                    <?php endif ?>
                    <img src="<?= e($pokemon->spriteUrl()) ?>" alt="<?= e($pokemon->species) ?>" loading="lazy">
                </div>

                <div class="poke-body">
                    <h3><?= e($pokemon->displayName()) ?></h3>
                    <span class="species"><?= $pokemon->nickname ? e($pokemon->species) : '&nbsp;' ?></span>

                    <div class="types">
                        <span class="type type-<?= e($pokemon->type) ?>"><?= e(Pokemon::typeLabel($pokemon->type)) ?></span>
                    </div>

                    <div class="poke-stats">
                        <span class="level">Nv. <?= $pokemon->level ?></span>
                        <?php if ($pokemon->capturedAt): ?>
                            <span>Capturado em <?= format_date($pokemon->capturedAt) ?></span>
                        <?php endif ?>
                    </div>

                    <div class="card-actions">
                        <a href="<?= url('/pokemon/' . $pokemon->id . '/edit') ?>" class="btn btn-ghost btn-sm">Editar</a>
                        <form method="POST" action="<?= url('/pokemon/' . $pokemon->id . '/delete') ?>" data-confirm="Soltar <?= e($pokemon->displayName()) ?>? Essa ação não pode ser desfeita.">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-danger btn-sm">Soltar</button>
                        </form>
                    </div>
                </div>
            </article>
        <?php endforeach ?>
    </div>
<?php endif ?>