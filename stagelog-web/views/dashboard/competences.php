<?php require __DIR__ . '/../layout/header.php'; ?>
    <h1>Compétences</h1>
    <div class="tableau">
        <table>
            <thead>
                <tr>
                    <th>Compétence</th>
                    <th>Missions associées</th>
                    <th>État</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($competences as $c): $n = $counts[$c['id_competence']] ?? 0; ?>
                <tr>
                    <td><?= htmlspecialchars($c['nom_competence']) ?></td>
                    <td><?= $n ?></td>
                    <td><span class="statut <?= $n ? 'valide' : 'revision' ?>"><?= $n ? 'Mobilisée' : 'Non abordée' ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php require __DIR__ . '/../layout/footer.php'; ?>
