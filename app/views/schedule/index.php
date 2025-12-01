<section>
    <h2>Planning des activités</h2>
    <p>Explorez les créneaux disponibles, filtrez par jour ou recherchez une activité spécifique.</p>

    <form class="filters" method="GET" action="<?= BASE_URL ?>">
        <input type="hidden" name="controller" value="schedule">
        <input type="hidden" name="action" value="index">

        <label>Jour
            <select name="day">
                <option value="all" <?= $selectedDay === 'all' ? 'selected' : '' ?>>Tous les jours</option>
                <?php foreach ($days as $day): ?>
                    <option value="<?= htmlspecialchars($day) ?>" <?= strcasecmp($selectedDay, $day) === 0 ? 'selected' : '' ?>>
                        <?= htmlspecialchars($day) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>Recherche
            <input type="text" name="q" placeholder="Yoga, Cardio..." value="<?= htmlspecialchars($search) ?>">
        </label>

        <button type="submit" class="btn btn-outline">Mettre à jour</button>
    </form>

    <?php if (empty($activities)): ?>
        <p class="error">Aucune activité ne correspond à vos critères.</p>
    <?php endif; ?>

    <?php foreach ($activities as $activity): ?>
        <article class="card">
            <h3><?= htmlspecialchars($activity['titre']) ?></h3>
            <p><?= htmlspecialchars($activity['description']) ?></p>
            <p class="badge">
                <?= htmlspecialchars($activity['jour']) ?> · <?= htmlspecialchars($activity['heure']) ?> · Coach :
                <?= htmlspecialchars($activity['coach_nom'] ?? 'N/A') ?>
            </p>
            <p>Capacité: <?= $activity['capacite'] ?> — Inscriptions: <?= $activity['inscrits'] ?> (reste <?= $activity['remaining'] ?> places)</p>
            <div class="progress">
                <span style="width: <?= min(100, $activity['fillRate']) ?>%"></span>
            </div>
        </article>
    <?php endforeach; ?>
</section>

