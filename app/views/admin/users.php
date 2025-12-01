<section>
    <h2>Utilisateurs</h2>

    <p>
        <a class="btn" href="<?= BASE_URL ?>?controller=admin&action=createUser">Ajouter un utilisateur</a>
    </p>

    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= htmlspecialchars($user['nom']) ?></td>
                <td><?= htmlspecialchars($user['email']) ?></td>
                <td><?= htmlspecialchars($user['role']) ?></td>
                <td class="actions">
                    <a class="btn btn-outline" href="<?= BASE_URL ?>?controller=admin&action=editUser&id=<?= $user['id'] ?>">Modifier</a>
                    <form method="POST" action="<?= BASE_URL ?>?controller=admin&action=deleteUser" onsubmit="return confirm('Supprimer cet utilisateur ?');">
                        <input type="hidden" name="id" value="<?= $user['id'] ?>">
                        <button class="btn btn-danger" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

