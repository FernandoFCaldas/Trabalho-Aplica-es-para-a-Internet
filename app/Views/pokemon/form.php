<?php

use App\Models\Pokemon;

$editing = $pokemon->id !== null;
$action = $editing ? url('/pokemon/' . $pokemon->id . '/update') : url('/pokemon');
$number = (int) old('pokedex_number', $pokemon->number);
$type = old('type', $pokemon->type);
$inTeam = has_old() ? old('in_team') !== '' : $pokemon->inTeam;
$preview = isset(Pokemon::SPECIES[$number]) ? $number : 1;
?>
<section class="page-head">
    <div>
        <a href="<?= url('/pokemon') ?>" class="back-link">&larr; Voltar para Meus Pokémon</a>
        <h1><?= $editing ? 'Editar ' . e($pokemon->displayName()) : 'Registrar Pokémon' ?></h1>
        <p><?= $editing ? 'Atualize os dados do seu Pokémon.' : 'Capturou um novo Pokémon? Registre ele aqui.' ?></p>
    </div>
</section>

<div class="panel form-panel">
    <form method="POST" action="<?= $action ?>" class="form">
        <?= csrf_field() ?>

        <div class="poke-form-grid">
            <div class="sprite-preview">
                <img id="sprite-preview" src="<?= e(Pokemon::sprite($preview)) ?>" alt="">
            </div>

            <div>
                <div class="form-row">
                    <div class="field<?= error_class('pokedex_number') ?>">
                        <label for="pokedex_number">Pokémon</label>
                        <select id="pokedex_number" name="pokedex_number" required>
                            <option value="">Selecione...</option>
                            <?php foreach (Pokemon::SPECIES as $num => $name): ?>
                                <option value="<?= $num ?>" <?= $number === $num ? 'selected' : '' ?>><?= e($name) ?></option>
                            <?php endforeach ?>
                        </select>
                        <?= field_error('pokedex_number') ?>
                    </div>

                    <div class="field<?= error_class('type') ?>">
                        <label for="type">Tipo</label>
                        <select id="type" name="type" required>
                            <option value="">Selecione...</option>
                            <?php foreach (Pokemon::TYPES as $key => $label): ?>
                                <option value="<?= e($key) ?>" <?= $type === $key ? 'selected' : '' ?>><?= e($label) ?></option>
                            <?php endforeach ?>
                        </select>
                        <?= field_error('type') ?>
                    </div>
                </div>

                <div class="field<?= error_class('nickname') ?>">
                    <label for="nickname">Apelido <span class="optional">(opcional)</span></label>
                    <input type="text" id="nickname" name="nickname" maxlength="50" value="<?= e(old('nickname', $pokemon->nickname)) ?>" placeholder="Ex: Faísca">
                    <?= field_error('nickname') ?>
                </div>

                <div class="form-row">
                    <div class="field<?= error_class('level') ?>">
                        <label for="level">Nível</label>
                        <input type="number" id="level" name="level" min="1" max="100" value="<?= e(old('level', $pokemon->level)) ?>" required>
                        <?= field_error('level') ?>
                    </div>

                    <div class="field<?= error_class('captured_at') ?>">
                        <label for="captured_at">Data da captura</label>
                        <input type="date" id="captured_at" name="captured_at" value="<?= e(old('captured_at', $pokemon->capturedAt)) ?>">
                        <?= field_error('captured_at') ?>
                    </div>
                </div>

                <div class="field<?= error_class('in_team') ?>">
                    <label class="checkbox">
                        <input type="checkbox" name="in_team" value="1" <?= $inTeam ? 'checked' : '' ?>>
                        Colocar no time principal (máx. <?= Pokemon::MAX_TEAM ?>)
                    </label>
                    <?= field_error('in_team') ?>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <a href="<?= url('/pokemon') ?>" class="btn btn-ghost">Cancelar</a>
            <button type="submit" class="btn btn-primary"><?= $editing ? 'Salvar alterações' : 'Registrar' ?></button>
        </div>
    </form>
</div>