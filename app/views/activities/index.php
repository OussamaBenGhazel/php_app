<section>
    <h2>Activités sportives</h2>

    <p>
        <a class="btn" href="<?= BASE_URL ?>?controller=activity&action=create">Nouvelle activité</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Jour</th>
                <th>Heure</th>
                <th>Capacité</th>
                <th>Inscriptions</th>
                <th>Coach</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($activities as $activity): ?>
            <tr>
                <td><?= htmlspecialchars($activity['titre']) ?></td>
                <td><?= htmlspecialchars($activity['jour']) ?></td>
                <td><?= htmlspecialchars($activity['heure']) ?></td>
                <td><?= (int)$activity['capacite'] ?></td>
                <td><?= $activity['inscrits'] ?></td>
                <td><?= htmlspecialchars($activity['coach_nom'] ?? 'N/A') ?></td>
                <td class="actions">
                    <a class="btn btn-outline" href="<?= BASE_URL ?>?controller=activity&action=edit&id=<?= $activity['id'] ?>">Modifier</a>
                    <form method="POST" action="<?= BASE_URL ?>?controller=activity&action=delete" onsubmit="return confirm('Supprimer cette activité ?');">
                        <input type="hidden" name="id" value="<?= $activity['id'] ?>">
                        <button class="btn btn-danger" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

