<?php

use App\Core\Session;

$success = Session::getFlash('success');
$error = Session::getFlash('error');
$errorList = Session::getFlash('errors', []);
?>
<?php if ($success): ?>
    <div class="alert alert-success">
        <span><?= e($success) ?></span>
        <button type="button" class="alert-close" aria-label="Fechar">&times;</button>
    </div>
<?php endif ?>

<?php if ($error): ?>
    <div class="alert alert-error">
        <span><?= e($error) ?></span>
        <button type="button" class="alert-close" aria-label="Fechar">&times;</button>
    </div>
<?php endif ?>

<?php if ($errorList): ?>
    <div class="alert alert-error">
        <span>Opa! Confira os campos destacados abaixo.</span>
        <button type="button" class="alert-close" aria-label="Fechar">&times;</button>
    </div>
<?php endif ?>