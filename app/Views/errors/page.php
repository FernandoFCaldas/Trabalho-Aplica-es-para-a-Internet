<div class="error-page">
    <span class="error-code"><?= e($code) ?></span>
    <h2>Ops!</h2>
    <p class="auth-subtitle"><?= e($message) ?></p>
    <a href="<?= url('/') ?>" class="btn btn-primary">Voltar para o início</a>
</div>