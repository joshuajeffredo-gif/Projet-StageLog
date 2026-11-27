<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Journal de stage — StageLog</title>
    <style>
        body { font-family: sans-serif; margin: 2rem; background: #f8fafc; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { border: 1px solid #cbd5e1; padding: 0.75rem; text-align: left; vertical-align: top; }
        th { background: #1e293b; color: white; }
        .badge-ok { background: #dcfce7; color: #166534; padding: 4px 8px; border-radius: 4px; font-weight: bold; }
        .badge-wait { background: #fef3c7; color: #92400e; padding: 4px 8px; border-radius: 4px; font-weight: bold; }
        .btn { padding: 6px 12px; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; display: inline-block; }
        .btn-primary { background: #2563eb; color: white; }
        .btn-valid { background: #16a34a; color: white; }
        .btn-cancel { background: #dc2626; color: white; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1>StageLog — Suivi des missions</h1>
            <p>Connecté : <strong><?= htmlspecialchars($_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom']) ?></strong> (<?= htmlspecialchars($_SESSION['user']['role']) ?>)</p>
        </div>
        <div>
            <?php if ($_SESSION['user']['role'] === 'etudiant'): ?>
                <a href="index.php?action=mission_create" class="btn btn-primary">+ Nouvelle mission</a>
            <?php endif; ?>
            <a href="index.php?action=logout" class="btn" style="background:#e2e8f0;color:#333;">Déconnexion</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Dates & Durée</th>
                <th>Étudiant / Entreprise</th>
                <th>Mission, Difficultés & Solutions</th>
                <th>Technologies & Compétences</th>
                <th>Validation</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($missions as $m): ?>
                <tr>
                    <td>
                        Du <?= htmlspecialchars($m['date_debut']) ?><br>
                        au <?= htmlspecialchars($m['date_fin']) ?><br>
                        <strong><?= (int)$m['duree_minutes'] ?> min</strong>
                    </td>
                    <td>
                        <strong><?= htmlspecialchars($m['etudiant_prenom'] . ' ' . $m['etudiant_nom']) ?></strong><br>
                        <small><?= htmlspecialchars($m['nom_entreprise'] ?? '') ?></small>
                    </td>
                    <td>
                        <strong><?= htmlspecialchars($m['titre']) ?></strong><br>
                        <small><em>Difficultés :</em> <?= htmlspecialchars($m['difficultes']) ?></small><br>
                        <small><em>Solutions :</em> <?= htmlspecialchars($m['solutions']) ?></small>
                    </td>
                    <td>
                        <strong>Techs :</strong> <?= htmlspecialchars($m['liste_technologies'] ?: $m['technologies']) ?><br>
                        <strong>Compétences :</strong> <?= htmlspecialchars($m['liste_competences'] ?? 'Aucune') ?>
                    </td>
                    <td>
                        <?php if ((int)$m['valide_par_tuteur'] === 1): ?>
                            <span class="badge-ok">Validée</span>
                        <?php else: ?>
                            <span class="badge-wait">En attente</span>
                        <?php endif; ?>

                        <?php if (in_array($_SESSION['user']['role'], ['tuteur', 'enseignant'])): ?>
                            <form method="POST" action="index.php?action=mission_validate" style="margin-top: 8px;">
                                <input type="hidden" name="id_mission" value="<?= (int)$m['id_mission'] ?>">
                                <?php if ((int)$m['valide_par_tuteur'] === 0): ?>
                                    <input type="hidden" name="valide" value="1">
                                    <button type="submit" class="btn btn-valid">Valider</button>
                                <?php else: ?>
                                    <input type="hidden" name="valide" value="0">
                                    <button type="submit" class="btn btn-cancel">Annuler</button>
                                <?php endif; ?>
                            </form>
                        <?php endif; ?>

                        <?php if ($_SESSION['user']['role'] === 'etudiant' && (int)$m['valide_par_tuteur'] === 0): ?>
                            <div style="margin-top: 8px;">
                                <a href="index.php?action=mission_edit&id=<?= (int)$m['id_mission'] ?>" class="btn btn-primary" style="font-size:0.85rem;">Modifier</a>
                                <form method="POST" action="index.php?action=mission_delete" style="display:inline;" onsubmit="return confirm('Supprimer cette mission ?');">
                                    <input type="hidden" name="id_mission" value="<?= (int)$m['id_mission'] ?>">
                                    <button type="submit" class="btn btn-cancel" style="font-size:0.85rem;">Supprimer</button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>