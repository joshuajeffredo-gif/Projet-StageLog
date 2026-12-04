<?php require __DIR__ . '/../layout/header.php'; ?>
<div class="page-heading">
        <div>
            <h1>StageLog — Suivi des missions</h1>
            <p>Connecté : <strong><?= htmlspecialchars($_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom']) ?></strong> (<?= htmlspecialchars($_SESSION['user']['role']) ?>)</p>
        </div>
        <div>
            <?php if ($_SESSION['user']['role'] === 'etudiant'): ?>
                <a href="index.php?action=mission_create" class="btn btn-primary">+ Nouvelle mission</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if (isset($_GET['error'])): ?><p class="error">Action impossible ou accès refusé.</p><?php endif; ?>
<?php if (isset($_GET['success'])): ?><p class="statut valide">Opération enregistrée.</p><?php endif; ?>
<div class="tableau"><table>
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
            <?php if (!$missions): ?><tr><td colspan="5">Aucune mission.</td></tr><?php endif; ?>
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
                        <small><em>Difficultés :</em> <?= htmlspecialchars($m['difficultes'] ?? '') ?></small><br>
                        <small><em>Solutions :</em> <?= htmlspecialchars($m['solutions'] ?? '') ?></small>
                    </td>
                    <td>
                        <strong>Techs :</strong> <?= htmlspecialchars($m['liste_technologies'] ?: ($m['technologies'] ?? '')) ?><br>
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
<input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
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
<input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                                    <input type="hidden" name="id_mission" value="<?= (int)$m['id_mission'] ?>">
                                    <button type="submit" class="btn btn-cancel" style="font-size:0.85rem;">Supprimer</button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table></div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
