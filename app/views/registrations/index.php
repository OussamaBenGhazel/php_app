<section>
    <h2>Inscriptions</h2>

    <p>
        <a class="btn" href="<?= BASE_URL ?>?controller=registration&action=create">Inscrire un adhérent</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>Adhérent</th>
                <th>Activité</th>
                <th>Jour</th>
                <th>Heure</th>
                <th>Entraîneur</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($registrations as $registration): ?>
            <tr>
                <td><?= htmlspecialchars($registration['adherent_nom']) ?></td>
                <td><?= htmlspecialchars($registration['titre']) ?></td>
                <td><?= htmlspecialchars($registration['jour']) ?></td>
                <td><?= htmlspecialchars($registration['heure']) ?></td>
                <td><?= htmlspecialchars($registration['coach_nom']) ?></td>
                <td class="actions">
                    <form method="POST" action="<?= BASE_URL ?>?controller=registration&action=delete" onsubmit="return confirm('Supprimer l’inscription ?');">
                        <input type="hidden" name="id" value="<?= $registration['id'] ?>">
                        <button class="btn btn-danger" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

