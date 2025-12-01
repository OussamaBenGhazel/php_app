<?php
$basePath = BASE_PATH;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Plateforme Sportive</title>
    <link rel="icon" type="image/svg+xml" href="<?= $basePath ?>/img/favicon.svg">
    <link rel="stylesheet" href="<?= $basePath ?>/css/app.css">
</head>
<body class="front-layout">
    <header>
        <div class="container">
            <h1>Plateforme des activités sportives</h1>
            <nav>
                <a href="<?= BASE_URL ?>">Accueil</a>
                <a href="<?= BASE_URL ?>?controller=schedule&action=index">Planning</a>
                <a href="<?= BASE_URL ?>?controller=auth&action=login">Se connecter</a>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <?= $content ?>
        </div>
    </main>

    <footer>
        <small>Esprit &copy; <?= date('Y') ?></small>
    </footer>
</body>
</html>

