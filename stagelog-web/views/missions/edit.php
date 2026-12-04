<?php require __DIR__ . '/../layout/header.php'; ?>
<h1>Modifier la mission</h1>
    <p><a href="index.php?action=missions">← Retour à la liste</a></p>

    <?php if (!empty($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form class="card form-card" method="POST" action="index.php?action=mission_edit">
<input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
        <input type="hidden" name="id_mission" value="<?= (int)$mission['id_mission'] ?>">

        <div class="group">
            <label>Titre de la mission *</label>
            <input type="text" name="titre" value="<?= htmlspecialchars($mission['titre']) ?>" required>
        </div>
        <div class="group">
            <label>Date de début *</label>
            <input type="date" name="date_debut" value="<?= htmlspecialchars($mission['date_debut']) ?>" required>
        </div>
        <div class="group">
            <label>Date de fin *</label>
            <input type="date" name="date_fin" value="<?= htmlspecialchars($mission['date_fin']) ?>" required>
        </div>
        <div class="group">
            <label>Durée (en minutes) *</label>
            <input type="number" name="duree_minutes" min="15" step="15" value="<?= (int)$mission['duree_minutes'] ?>" required>
        </div>
        <div class="group">
            <label>Difficultés rencontrées</label>
            <textarea name="difficultes" rows="3"><?= htmlspecialchars($mission['difficultes'] ?? '') ?></textarea>
        </div>
        <div class="group">
            <label>Solutions appliquées</label>
            <textarea name="solutions" rows="3"><?= htmlspecialchars($mission['solutions'] ?? '') ?></textarea>
        </div>

        <div class="group">
            <label>Technologies utilisées</label>
            <div class="scroll-box">
                <?php foreach ($technologies as $t): ?>
                    <label>
                        <input type="checkbox" name="technologies_ids[]" value="<?= (int)$t['id_technologie'] ?>"
                            <?= in_array($t['id_technologie'], $mission['technologies_ids']) ? 'checked' : '' ?>>
                        <?= htmlspecialchars($t['nom_technologie']) ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="group">
            <label>Compétences BTS SLAM mobilisées</label>
            <div class="scroll-box">
                <?php foreach ($competences as $c): ?>
                    <label>
                        <input type="checkbox" name="competences_ids[]" value="<?= (int)$c['id_competence'] ?>"
                            <?= in_array($c['id_competence'], $mission['competences_ids']) ? 'checked' : '' ?>>
                        <?= htmlspecialchars($c['nom_competence']) ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
    </form>
<?php require __DIR__ . '/../layout/footer.php'; ?>
