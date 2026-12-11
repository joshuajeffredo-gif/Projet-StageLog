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
    <div class="logo"><h2>StageLog</h2><p>Journal de bord de stage</p></div>
    <?php if ($user['role'] === 'etudiant'): ?>
        <a class="btn btn-primary" href="index.php?action=mission_create">+ Ajouter une mission</a>
    <?php endif; ?>
    <span class="profil" title="<?= htmlspecialchars($user['prenom'].' '.$user['nom']) ?>"><?= htmlspecialchars(preg_replace('/^(.).*$/us', '$1', $user['prenom']).preg_replace('/^(.).*$/us', '$1', $user['nom'])) ?></span>
</header>
<div class="container">
<aside class="sidebar"><nav>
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
</nav></aside>
<main>
