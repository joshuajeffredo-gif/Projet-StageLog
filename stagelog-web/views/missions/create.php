<?php require __DIR__ . '/../layout/header.php'; ?>
<h1>Saisir une nouvelle mission</h1>
    <p><a href="index.php?action=missions">← Retour à la liste</a></p>

    <?php if (!empty($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form class="card form-card" method="POST" action="index.php?action=mission_create">
<input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
        <div class="group">
            <label>Titre de la mission *</label>
            <input type="text" name="titre" required>
        </div>
        <div class="group">
            <label>Date de début *</label>
            <input type="date" name="date_debut" required>
        </div>
        <div class="group">
            <label>Date de fin *</label>
            <input type="date" name="date_fin" required>
        </div>
        <div class="group">
            <label>Durée (en minutes) *</label>
            <input type="number" name="duree_minutes" min="15" step="15" value="420" required>
        </div>
        <div class="group">
            <label>Difficultés rencontrées</label>
            <textarea name="difficultes" rows="3"></textarea>
        </div>
        <div class="group">
            <label>Solutions appliquées</label>
            <textarea name="solutions" rows="3"></textarea>
        </div>

        <div class="group">
            <label>Technologies utilisées (liaison table <code>utiliser</code>)</label>
            <div class="scroll-box">
                <?php foreach ($technologies as $t): ?>
                    <label>
                        <input type="checkbox" name="technologies_ids[]" value="<?= (int)$t['id_technologie'] ?>">
                        <?= htmlspecialchars($t['nom_technologie']) ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="group">
            <label>Compétences BTS SLAM mobilisées (liaison table <code>mobiliser</code>)</label>
            <div class="scroll-box">
                <?php foreach ($competences as $c): ?>
                    <label>
                        <input type="checkbox" name="competences_ids[]" value="<?= (int)$c['id_competence'] ?>">
                        <?= htmlspecialchars($c['nom_competence']) ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer la mission</button>
    </form>
<?php require __DIR__ . '/../layout/footer.php'; ?>
