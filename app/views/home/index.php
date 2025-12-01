<section>
    <p>Bienvenue sur la plateforme de gestion des activités sportives.</p>

    <h3>Fonctionnalités clés</h3>
    <ul>
        <?php foreach ($features as $item): ?>
            <li><?= htmlspecialchars($item) ?></li>
        <?php endforeach; ?>
    </ul>

    <p>
        <a class="btn" href="<?= BASE_URL ?>?controller=auth&action=login">Accéder à l’espace sécurisé</a>
        <a class="btn btn-outline" href="<?= BASE_URL ?>?controller=schedule&action=index">Voir le planning</a>
    </p>
</section>

