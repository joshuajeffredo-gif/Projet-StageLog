<?php require __DIR__ . '/../layout/header.php'; ?>
    <h1>Bienvenue, <?= htmlspecialchars($user['role']) ?></h1>
    <section class="statistiques">
        <div class="card"><h3>Missions déclarées</h3><span class="nombre"><?= $total ?></span></div>
        <div class="card"><h3>Missions validées</h3><span class="nombre"><?= $validees ?></span></div>
        <div class="card"><h3>En attente de validation</h3><span class="nombre"><?= $attente ?></span></div>
    </section>
    <section class="activites">
        <div class="tableau">
            <h2>Activité récente</h2>
            <table>
                <thead>
                    <tr>
                        <th>Mission</th>
                        <th>Stagiaire</th>
                        <th>Date</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$missions): ?><tr><td colspan="4">Aucune mission.</td></tr><?php endif; ?>
                    <?php foreach (array_slice($missions, 0, 5) as $m): ?>
                    <tr>
                        <td><?= htmlspecialchars($m['titre']) ?></td>
                        <td><?= htmlspecialchars($m['etudiant_prenom'].' '.$m['etudiant_nom']) ?></td>
                        <td><?= htmlspecialchars($m['date_debut']) ?></td>
                        <td><span class="statut <?= $m['valide_par_tuteur'] ? 'valide' : 'revision' ?>"><?= $m['valide_par_tuteur'] ? 'Validée' : 'En attente' ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p style="padding:20px"><a href="index.php?action=missions">Voir toutes les missions</a></p>
        </div>
    </section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
