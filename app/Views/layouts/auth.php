<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Bem-vindo') ?> | <?= e(config('app_name')) ?></title>
    <link rel="icon" href="<?= url('img/pokeball.svg') ?>" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Press+Start+2P&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('css/style.css') ?>">
</head>
<body class="auth-page">
    <div class="auth-box">
        <div class="auth-brand">
            <img src="<?= url('img/pokeball.svg') ?>" alt="">
            <span>PokéJornada</span>
        </div>

        <section class="auth-card">
            <?php require ROOT_PATH . '/app/Views/partials/alerts.php' ?>

            <?= $content ?>
        </section>
    </div>

    <script src="<?= url('js/app.js') ?>"></script>
</body>
</html>