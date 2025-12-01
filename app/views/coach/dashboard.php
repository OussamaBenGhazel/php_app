<section>
    <h2>Bienvenue <?= htmlspecialchars($coach['nom']) ?></h2>
    <p>Vous pouvez gérer vos activités et suivre les inscriptions.</p>

    <?php foreach ($activities as $activity): ?>
        <article class="card">
            <h3><?= htmlspecialchars($activity['titre']) ?> (<?= htmlspecialchars($activity['jour']) ?> - <?= htmlspecialchars($activity['heure']) ?>)</h3>
            <p><?= htmlspecialchars($activity['description']) ?></p>
            <p>Capacité: <?= $activity['capacite'] ?> | Inscriptions: <?= $activity['inscrits'] ?></p>

            <?php if (!empty($activity['inscriptions'])): ?>
                <ul>
                    <?php foreach ($activity['inscriptions'] as $inscription): ?>
                        <li><?= htmlspecialchars($inscription['adherent_nom']) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Aucune inscription pour le moment.</p>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</section>

