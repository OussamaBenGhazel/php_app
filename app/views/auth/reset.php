<section class="auth-form">
    <h2>Réinitialiser le mot de passe</h2>

    <?php if (!empty($error)): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <?php if (empty($error)): ?>
        <form method="POST" action="<?= BASE_URL ?>?controller=auth&action=resetPost" novalidate>
            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

            <label>Nouveau mot de passe</label>
            <input type="password" name="password" minlength="6" required>

            <label>Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" minlength="6" required>

            <button type="submit">Mettre à jour</button>
        </form>
    <?php endif; ?>

    <p>
        <a href="<?= BASE_URL ?>?controller=auth&action=login">Retour à la connexion</a>
    </p>
</section>

