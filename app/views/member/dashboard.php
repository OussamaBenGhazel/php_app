<section>
    <h2>Bonjour <?= htmlspecialchars($member['nom']) ?></h2>
    <p>Voici vos activités planifiées.</p>

    <?php if (empty($registrations)): ?>
        <p>Vous n’avez pas encore d’inscription.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Activité</th>
                    <th>Jour</th>
                    <th>Heure</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($registrations as $registration): ?>
                <tr>
                    <td><?= htmlspecialchars($registration['titre']) ?></td>
                    <td><?= htmlspecialchars($registration['jour']) ?></td>
                    <td><?= htmlspecialchars($registration['heure']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <p>
        <a class="btn" href="<?= BASE_URL ?>?controller=member&action=activities">S’inscrire à une activité</a>
    </p>
</section>

