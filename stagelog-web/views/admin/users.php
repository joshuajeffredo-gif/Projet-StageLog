<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="page-heading">
    <h1>Administration — Utilisateurs</h1>
</div>

<?php if (isset($_GET['success'])): ?><p class="statut valide">Opération réussie.</p><?php endif; ?>
<?php if (isset($_GET['error'])): ?><p class="error">Erreur lors de l'opération.</p><?php endif; ?>

<div class="tableau">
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
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= htmlspecialchars($u['nom'] . ' ' . $u['prenom']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td>
                        <form method="POST" action="index.php?action=user_update" style="display:flex; gap:5px;">
                            <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                            <input type="hidden" name="id_utilisateur" value="<?= (int)$u['id_utilisateur'] ?>">
                            <select name="role">
                                <?php foreach (['etudiant', 'tuteur', 'enseignant', 'admin'] as $r): ?>
                                    <option value="<?= $r ?>" <?= $u['role'] === $r ? 'selected' : '' ?>><?= ucfirst($r) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn-primary">Modifier</button>
                        </form>
                    </td>
                    <td>
                        <?php if ($u['id_utilisateur'] !== $_SESSION['user']['id']): ?>
                            <form method="POST" action="index.php?action=user_delete" onsubmit="return confirm('Supprimer cet utilisateur ?');">
                                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                                <input type="hidden" name="id_utilisateur" value="<?= (int)$u['id_utilisateur'] ?>">
                                <button type="submit" class="btn btn-cancel">Supprimer</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>
