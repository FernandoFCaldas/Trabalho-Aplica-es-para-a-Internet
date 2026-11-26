<div class="student-info">
    <strong>Fernando Ferreira Caldas</strong>
    <span>RA: 1180608</span>
</div>

<hr class="divider">

<h2>Entrar</h2>
<p class="auth-subtitle">Entre para continuar sua jornada.</p>

<form method="POST" action="<?= url('/login') ?>" class="form">
    <?= csrf_field() ?>

    <div class="field">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" value="<?= e(old('email')) ?>" placeholder="treinador@email.com" required autofocus>
    </div>

    <div class="field">
        <label for="password">Senha</label>
        <input type="password" id="password" name="password" placeholder="Sua senha" required>
    </div>

    <button type="submit" class="btn btn-primary btn-block">Entrar</button>
</form>

<p class="auth-switch">Ainda não tem conta? <a href="<?= url('/register') ?>">Comece sua jornada</a></p>