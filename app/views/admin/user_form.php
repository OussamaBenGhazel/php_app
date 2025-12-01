<section>
    <h2><?= htmlspecialchars($title) ?></h2>

    <?php if (!empty($errors)): ?>
        <div class="error">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>?controller=admin&action=<?= $action ?>" novalidate>
        <?php if (!empty($user['id'])): ?>
            <input type="hidden" name="id" value="<?= $user['id'] ?>">
        <?php endif; ?>

        <label>Nom</label>
        <input type="text" name="nom" value="<?= htmlspecialchars($user['nom'] ?? '') ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>

        <label>Rôle</label>
        <select name="role" required>
            <?php $currentRole = $user['role'] ?? ''; ?>
            <option value="admin" <?= $currentRole === 'admin' ? 'selected' : '' ?>>Administrateur</option>
            <option value="entraineur" <?= $currentRole === 'entraineur' ? 'selected' : '' ?>>Entraîneur</option>
            <option value="adherent" <?= $currentRole === 'adherent' ? 'selected' : '' ?>>Adhérent</option>
        </select>

        <label>Mot de passe <?= empty($user['id']) ? '' : '(laisser vide pour conserver)' ?></label>
        <input type="password" name="password" <?= empty($user['id']) ? 'required minlength="6"' : 'minlength="6"' ?>>

        <button type="submit">Enregistrer</button>
    </form>
</section>

