<section class="auth-form">
    <h2>Mot de passe oublié</h2>

    <p>Indiquez votre adresse email pour recevoir un lien de réinitialisation.</p>

    <?php if (!empty($error)): ?>
        <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <p class="success"><?= $success ?></p>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>?controller=auth&action=forgotPost">
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" required>

        <button type="submit">Envoyer le lien</button>
    </form>

    <p>
        <a href="<?= BASE_URL ?>?controller=auth&action=login">Retour à la connexion</a>
    </p>
    <p class="hint">
        Astuce: en local, consultez <code>storage/mail.log</code> pour voir les emails générés.
    </p>
</section>

