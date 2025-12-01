<section>
    <h2>Catalogue des activités</h2>

    <?php foreach ($activities as $activity): ?>
        <article class="card">
            <h3><?= htmlspecialchars($activity['titre']) ?> (<?= htmlspecialchars($activity['jour']) ?> - <?= htmlspecialchars($activity['heure']) ?>)</h3>
            <p><?= htmlspecialchars($activity['description']) ?></p>
            <p>Capacité: <?= $activity['capacite'] ?> | Inscriptions: <?= $activity['inscrits'] ?></p>

            <?php if ($activity['isRegistered']): ?>
                <form method="POST" action="<?= BASE_URL ?>?controller=member&action=cancel">
                    <input type="hidden" name="activity_id" value="<?= $activity['id'] ?>">
                    <button type="submit">Annuler mon inscription</button>
                </form>
            <?php elseif ($activity['inscrits'] < $activity['capacite']): ?>
                <form method="POST" action="<?= BASE_URL ?>?controller=member&action=register">
                    <input type="hidden" name="activity_id" value="<?= $activity['id'] ?>">
                    <button type="submit">M’inscrire</button>
                </form>
            <?php else: ?>
                <p class="error">Activité complète.</p>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</section>

