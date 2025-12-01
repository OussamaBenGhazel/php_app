<section>
    <h2><?= empty($activity['id']) ? 'Créer une activité' : 'Modifier une activité' ?></h2>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>?controller=activity&action=<?= $action ?>" novalidate>
        <?php if (!empty($activity['id'])): ?>
            <input type="hidden" name="id" value="<?= $activity['id'] ?>">
        <?php endif; ?>

        <label>Titre</label>
        <input type="text" name="titre" value="<?= htmlspecialchars($activity['titre'] ?? '') ?>" required>

        <label>Description</label>
        <textarea name="description" rows="4"><?= htmlspecialchars($activity['description'] ?? '') ?></textarea>

        <label>Jour</label>
        <input type="text" name="jour" value="<?= htmlspecialchars($activity['jour'] ?? '') ?>" required>

        <label>Heure</label>
        <input type="time" name="heure" value="<?= htmlspecialchars($activity['heure'] ?? '') ?>" required>

        <label>Capacité</label>
        <input type="number" name="capacite" min="1" value="<?= htmlspecialchars($activity['capacite'] ?? 10) ?>" required>

        <label>Entraîneur</label>
        <select name="coach_id" required>
            <?php foreach ($coaches as $coach): ?>
                <option value="<?= $coach['id'] ?>" <?= (($activity['coach_id'] ?? null) == $coach['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($coach['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Enregistrer</button>
    </form>
</section>

