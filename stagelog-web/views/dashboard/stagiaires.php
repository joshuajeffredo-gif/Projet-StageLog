<?php require __DIR__ . '/../layout/header.php'; ?>
    <h1>Mes stagiaires</h1>
    <div class="tableau">
        <table>
            <thead>
                <tr>
                    <th>Stagiaire</th>
                    <th>Entreprise</th>
                    <th>Période</th>
                    <th>Missions validées</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$stagiaires): ?><tr><td colspan="4">Aucun stagiaire.</td></tr><?php endif; ?>
                <?php foreach ($stagiaires as $s): ?>
                <tr>
                    <td><?= htmlspecialchars($s['prenom'].' '.$s['nom']) ?></td>
                    <td><?= htmlspecialchars($s['nom_entreprise'] ?? '') ?></td>
                    <td><?= htmlspecialchars($s['date_debut'].' au '.$s['date_fin']) ?></td>
                    <td><?= (int)$s['validees'] ?> / <?= (int)$s['total'] ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
