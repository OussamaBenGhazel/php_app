<section class="auth-form">
    <h2>Connexion</h2>

    <?php if (!empty($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <p class="success"><?= $success ?></p>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>?controller=auth&action=loginPost" novalidate>
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" required>

        <label>Mot de passe</label>
        <input type="password" name="password" required minlength="6">

        <button type="submit">Se connecter</button>
    </form>

    <p>
        <a href="<?= BASE_URL ?>?controller=auth&action=forgot">Mot de passe oublié ?</a>
    </p>
</section>
