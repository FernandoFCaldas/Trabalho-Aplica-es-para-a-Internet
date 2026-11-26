<?php

use App\Models\Pokemon;

$selected = old('starter');
?>
<h2>Criar conta</h2>
<p class="auth-subtitle">Todo treinador começa com um parceiro. Escolha o seu!</p>

<form method="POST" action="<?= url('/register') ?>" class="form">
    <?= csrf_field() ?>

    <div class="field<?= error_class('name') ?>">
        <label for="name">Nome de treinador</label>
        <input type="text" id="name" name="name" value="<?= e(old('name')) ?>" maxlength="100" placeholder="Como quer ser chamado?" required>
        <?= field_error('name') ?>
    </div>

    <div class="field<?= error_class('email') ?>">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" value="<?= e(old('email')) ?>" placeholder="treinador@email.com" required>
        <?= field_error('email') ?>
    </div>

    <div class="form-row">
        <div class="field<?= error_class('password') ?>">
            <label for="password">Senha</label>
            <input type="password" id="password" name="password" minlength="6" placeholder="Mínimo 6 caracteres" required>
            <?= field_error('password') ?>
        </div>

        <div class="field<?= error_class('password_confirmation') ?>">
            <label for="password_confirmation">Confirmar senha</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Repita a senha" required>
            <?= field_error('password_confirmation') ?>
        </div>
    </div>

    <div class="field<?= error_class('starter') ?>">
        <span class="label">Pokémon inicial</span>
        <div class="starter-grid">
            <?php foreach (Pokemon::STARTERS as $key => $starter): ?>
                <label class="starter-option">
                    <input type="radio" name="starter" value="<?= e($key) ?>" <?= $selected === $key ? 'checked' : '' ?> required>
                    <span class="starter-card type-<?= e($starter['type']) ?>">
                        <img src="<?= e(Pokemon::sprite($starter['number'])) ?>" alt="<?= e($starter['species']) ?>">
                        <strong><?= e($starter['species']) ?></strong>
                        <span class="type type-<?= e($starter['type']) ?>"><?= e(Pokemon::typeLabel($starter['type'])) ?></span>
                    </span>
                </label>
            <?php endforeach ?>
        </div>
        <?= field_error('starter') ?>
    </div>

    <button type="submit" class="btn btn-primary btn-block">Criar conta</button>
</form>

<p class="auth-switch">Já tem conta? <a href="<?= url('/login') ?>">Entrar</a></p>