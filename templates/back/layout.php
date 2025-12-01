<?php
$basePath = BASE_PATH;
$user = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Back-office | Plateforme sportive</title>
    <link rel="icon" type="image/svg+xml" href="<?= $basePath ?>/img/favicon.svg">
    <link rel="stylesheet" href="<?= $basePath ?>/css/app.css">
</head>
<body class="back-layout">
    <header>
        <div class="container">
            <h1>Back-office</h1>
            <nav>
                <a href="<?= BASE_URL ?>?controller=schedule&action=index">Planning public</a>
                <?php if ($user && $user['role'] === 'admin'): ?>
                    <a href="<?= BASE_URL ?>?controller=admin&action=dashboard">Tableau de bord</a>
                    <a href="<?= BASE_URL ?>?controller=admin&action=users">Utilisateurs</a>
                <?php endif; ?>

                <?php if ($user && in_array($user['role'], ['admin', 'entraineur'], true)): ?>
                    <a href="<?= BASE_URL ?>?controller=activity&action=index">Activités</a>
                    <a href="<?= BASE_URL ?>?controller=registration&action=index">Inscriptions</a>
                <?php endif; ?>

                <?php if ($user && $user['role'] === 'entraineur'): ?>
                    <a href="<?= BASE_URL ?>?controller=coach&action=dashboard">Vue coach</a>
                <?php endif; ?>

                <?php if ($user && $user['role'] === 'adherent'): ?>
                    <a href="<?= BASE_URL ?>?controller=member&action=dashboard">Mes activités</a>
                    <a href="<?= BASE_URL ?>?controller=member&action=activities">Catalogue</a>
                <?php endif; ?>

                <?php if ($user): ?>
                    <a href="<?= BASE_URL ?>?controller=auth&action=logout">Déconnexion (<?= htmlspecialchars($user['nom']) ?>)</a>
                <?php endif; ?>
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

