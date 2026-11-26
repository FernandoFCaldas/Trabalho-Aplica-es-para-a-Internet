<?php

use App\Models\Pokemon;

$starterKey = isset(Pokemon::STARTERS[$authUser['starter'] ?? '']) ? $authUser['starter'] : 'pikachu';
$starter = Pokemon::starter($starterKey);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Início') ?> | <?= e(config('app_name')) ?></title>
    <link rel="icon" href="<?= url('img/pokeball.svg') ?>" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Press+Start+2P&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('css/style.css') ?>">
</head>
<body class="theme-<?= e($starterKey) ?>">
    <header class="topbar">
        <div class="container topbar-inner">
            <a href="<?= url('/dashboard') ?>" class="brand">
                <span class="pokeball"></span>
                <span>PokéJornada</span>
            </a>

            <nav class="menu">
                <a href="<?= url('/dashboard') ?>" class="<?= is_active('/dashboard') ?: is_active('/tasks') ?>">Missões</a>
                <a href="<?= url('/pokemon') ?>" class="<?= is_active('/pokemon') ?>">Meus Pokémon</a>
            </nav>

            <div class="user-box">
                <img class="avatar" src="<?= e(Pokemon::sprite($starter['number'])) ?>" alt="<?= e($starter['species']) ?>">
                <div class="user-name">
                    Treinador
                    <small>Parceiro: <?= e($starter['species']) ?></small>
                </div>
                <a href="<?= url('/logout') ?>" class="btn-logout">Sair</a>
            </div>
        </div>
    </header>

    <main class="container page">
        <?php require ROOT_PATH . '/app/Views/partials/alerts.php' ?>

        <?= $content ?>
    </main>

    <script src="<?= url('js/app.js') ?>"></script>
</body>
</html>