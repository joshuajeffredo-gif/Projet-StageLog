<?php
require_once __DIR__ . '/../models/MissionModel.php';

function handleDashboard(PDO $pdo): void {
    checkAuth();
    $missions = getMissionsByUser($pdo, $_SESSION['user']);
    $total = count($missions);
    $validees = count(array_filter($missions, fn($m) => (int)$m['valide_par_tuteur'] === 1));
    $attente = $total - $validees;
    require __DIR__ . '/../views/dashboard/index.php';
}

function handleCompetences(PDO $pdo): void {
    checkAuth();
    $missions = getMissionsByUser($pdo, $_SESSION['user']);
    $competences = getAllCompetences($pdo);
    $counts = [];
    // Les identifiants sont récupérés via les missions déjà filtrées.
    $stmt = $pdo->prepare("SELECT id_competence FROM mobiliser WHERE id_mission = ?");
    foreach ($missions as $m) {
        $stmt->execute([$m['id_mission']]);
        foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $id) {
            $counts[$id] = ($counts[$id] ?? 0) + 1;
        }
    }
    require __DIR__ . '/../views/dashboard/competences.php';
}

function handleStagiaires(PDO $pdo): void {
    checkAuth();
    $user = $_SESSION['user'];
    if (!in_array($user['role'], ['tuteur','enseignant'], true)) {
        http_response_code(403); exit('Accès refusé.');
    }
    $column = $user['role'] === 'tuteur' ? 'id_tuteur' : 'id_enseignant';
    $stmt = $pdo->prepare("SELECT s.id_stage, s.date_debut, s.date_fin, u.nom, u.prenom, e.nom_entreprise,
        COUNT(m.id_mission) AS total, COALESCE(SUM(m.valide_par_tuteur = 1),0) AS validees
        FROM stage s JOIN utilisateur u ON u.id_utilisateur = s.id_etudiant
        LEFT JOIN entreprise e ON e.id_entreprise = s.id_entreprise
        LEFT JOIN mission m ON m.id_stage = s.id_stage
        WHERE s.$column = ? GROUP BY s.id_stage, s.date_debut, s.date_fin, u.nom, u.prenom, e.nom_entreprise");
    $stmt->execute([$user['id']]);
    $stagiaires = $stmt->fetchAll();
    require __DIR__ . '/../views/dashboard/stagiaires.php';
}
