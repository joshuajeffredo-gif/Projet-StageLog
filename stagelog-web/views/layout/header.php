<?php
$user = $_SESSION['user'];
$action = $_GET['action'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>StageLog</title>
        <link rel="stylesheet" href="assets/style.css">
    </head>
    <body>
        <header>
            <div class="logo">
                <img src="http://172.16.191.254/Mes%20projet/Projet-StageLog/stagelog-web/public/assets/Img/Logo_StageLog.png" alt="Logo StageLog">
                <p>Journal de bord de stage</p>
            </div>
            <?php if ($user['role'] === 'etudiant'): ?>
                <a class="btn btn-primary" href="index.php?action=mission_create">+ Ajouter une mission</a>
            <?php endif; ?>
            <button class="Lumi" id="theme-toggle">🌙</button>
            <script>
                const bouton = document.getElementById("theme-toggle");
                // Récupération du thème enregistré
                if (localStorage.getItem("theme") === "dark") {
                    document.body.classList.add("dark-mode");
                    bouton.textContent = "☀️";
                }

                // Changement de thème
                bouton.addEventListener("click", () => {
                    document.body.classList.toggle("dark-mode");

                    const sombre = document.body.classList.contains("dark-mode");

                    localStorage.setItem("theme", sombre ? "dark" : "light");

                    bouton.textContent = sombre ? "☀️" : "🌙";
                });
            </script>
            <span class="profil" title="<?= htmlspecialchars($user['prenom'].' '.$user['nom']) ?>"><?= htmlspecialchars(preg_replace('/^(.).*$/us', '$1', $user['prenom']).preg_replace('/^(.).*$/us', '$1', $user['nom'])) ?></span>
        </header>
    <div class="container">
    <aside class="sidebar">
        <nav>
            <a class="<?= $action === 'dashboard' ? 'active' : '' ?>" href="index.php?action=dashboard">Tableau de bord</a>
            <a class="<?= str_starts_with($action,'mission') ? 'active' : '' ?>" href="index.php?action=missions">Missions / Journal</a>
            <a class="<?= $action === 'competences' ? 'active' : '' ?>" href="index.php?action=competences">Compétences</a>
            <?php if ($user['role'] !== 'etudiant'): ?>
                <a class="<?= $action === 'stagiaires' ? 'active' : '' ?>" href="index.php?action=stagiaires">Mes stagiaires</a>
            <?php endif; ?>
            <?php if ($user['role'] === 'admin'): ?>
                <a class="<?= $action === 'admin_users' ? 'active' : '' ?>" href="index.php?action=admin_users">Administration</a>
            <?php endif; ?>
            <form method="post" action="index.php?action=logout">
                <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                <button class="btn" type="submit">Déconnexion</button>
            </form>
        </nav>
    </aside>
    <main>
