<section>
    <h2>Nouvelle inscription</h2>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>?controller=registration&action=store" novalidate>
        <label>Adhérent</label>
        <select name="member_id" required>
            <option value="">-- Choisir --</option>
            <?php foreach ($members as $member): ?>
                <option value="<?= $member['id'] ?>" <?= (($selected['member_id'] ?? null) == $member['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($member['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Activité</label>
        <select name="activity_id" required>
            <option value="">-- Choisir --</option>
            <?php foreach ($activities as $activity): ?>
                <option value="<?= $activity['id'] ?>" <?= (($selected['activity_id'] ?? null) == $activity['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($activity['titre']) ?> (<?= htmlspecialchars($activity['jour']) ?> <?= htmlspecialchars($activity['heure']) ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Valider</button>
    </form>
</section>

