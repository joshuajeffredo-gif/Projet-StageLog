<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvelle mission — StageLog</title>
    <style>
        body { font-family: sans-serif; margin: 2rem; background: #f8fafc; }
        form { background: white; padding: 2rem; border-radius: 8px; max-width: 800px; }
        .group { margin-bottom: 1rem; }
        label { display: block; font-weight: bold; margin-bottom: 4px; }
        input[type="text"], input[type="date"], input[type="number"], textarea { width: 100%; padding: 8px; box-sizing: border-box; }
        .scroll-box { max-height: 180px; overflow-y: auto; border: 1px solid #cbd5e1; padding: 10px; }
        .scroll-box label { font-weight: normal; }
    </style>
</head>
<body>
    <h1>Saisir une nouvelle mission</h1>
    <p><a href="index.php?action=missions">← Retour à la liste</a></p>

    <?php if (!empty($error)): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php?action=mission_create">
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

        <button type="submit" style="padding:10px 20px;background:#2563eb;color:white;border:none;border-radius:4px;cursor:pointer;">Enregistrer la mission</button>
    </form>
</body>
</html>