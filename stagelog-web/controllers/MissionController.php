<?php
require_once __DIR__ . '/../models/MissionModel.php';

function checkAuth(): void {
    if (empty($_SESSION['user'])) {
        header('Location: index.php?action=login');
        exit;
    }
}

function handleListMissions(PDO $pdo): void {
    checkAuth();
    $missions = getMissionsByUser($pdo, $_SESSION['user']);
    require __DIR__ . '/../views/missions/list.php';
}

function handleCreateMission(PDO $pdo): void {
    checkAuth();
    if ($_SESSION['user']['role'] !== 'etudiant') {
        http_response_code(403);
        exit('Accès refusé : réservé aux étudiants.');
    }

    $error = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $techIds = $_POST['technologies_ids'] ?? [];
        $compIds = $_POST['competences_ids'] ?? [];

        // Récupérer les noms des technologies cochées pour remplir aussi le champ texte 'technologies' de ta table mission
        $allTechs = getAllTechnologies($pdo);
        $techNames = [];
        foreach ($allTechs as $t) {
            if (in_array($t['id_technologie'], $techIds)) {
                $techNames[] = $t['nom_technologie'];
            }
        }

        $data = [
            'titre'         => trim($_POST['titre'] ?? ''),
            'date_debut'    => $_POST['date_debut'] ?? date('Y-m-d'),
            'date_fin'      => $_POST['date_fin'] ?? date('Y-m-d'),
            'duree_minutes' => (int) ($_POST['duree_minutes'] ?? 0),
            'technologies'  => implode(', ', $techNames),
            'difficultes'   => trim($_POST['difficultes'] ?? ''),
            'solutions'     => trim($_POST['solutions'] ?? ''),
            'id_stage'      => $_SESSION['user']['id_stage']
        ];

        if (!empty($data['titre']) && createMission($pdo, $data, $compIds, $techIds)) {
            header('Location: index.php?action=missions&success=created');
            exit;
        } else {
            $error = "Erreur lors de l'enregistrement de la mission.";
        }
    }

    $competences = getAllCompetences($pdo);
    $technologies = getAllTechnologies($pdo);
    require __DIR__ . '/../views/missions/create.php';
}

function handleValidateMission(PDO $pdo): void {
    checkAuth();
    if (!in_array($_SESSION['user']['role'], ['tuteur', 'enseignant'], true)) {
        http_response_code(403);
        exit('Accès refusé : réservé aux tuteurs et enseignants.');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $idMission = (int) ($_POST['id_mission'] ?? 0);
        $valide = (int) ($_POST['valide'] ?? 0) === 1 ? 1 : 0;

        toggleValidationMission($pdo, $idMission, $valide);
        header('Location: index.php?action=missions&success=validated');
        exit;
    }
}

function handleEditMission(PDO $pdo): void {
    checkAuth();
    if ($_SESSION['user']['role'] !== 'etudiant') {
        http_response_code(403);
        exit('Accès refusé.');
    }

    $idMission = (int) ($_GET['id'] ?? $_POST['id_mission'] ?? 0);
    $idStage = (int) $_SESSION['user']['id_stage'];
    $mission = getMissionByIdForEdit($pdo, $idMission, $idStage);

    if (!$mission) {
        header('Location: index.php?action=missions&error=locked');
        exit;
    }

    $error = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $techIds = $_POST['technologies_ids'] ?? [];
        $compIds = $_POST['competences_ids'] ?? [];

        $allTechs = getAllTechnologies($pdo);
        $techNames = [];
        foreach ($allTechs as $t) {
            if (in_array($t['id_technologie'], $techIds)) {
                $techNames[] = $t['nom_technologie'];
            }
        }

        $data = [
            'titre'         => trim($_POST['titre'] ?? ''),
            'date_debut'    => $_POST['date_debut'] ?? date('Y-m-d'),
            'date_fin'      => $_POST['date_fin'] ?? date('Y-m-d'),
            'duree_minutes' => (int) ($_POST['duree_minutes'] ?? 0),
            'technologies'  => implode(', ', $techNames),
            'difficultes'   => trim($_POST['difficultes'] ?? ''),
            'solutions'     => trim($_POST['solutions'] ?? '')
        ];

        if (!empty($data['titre']) && updateMission($pdo, $idMission, $idStage, $data, $compIds, $techIds)) {
            header('Location: index.php?action=missions&success=updated');
            exit;
        } else {
            $error = "Erreur lors de la modification.";
        }
    }

    $competences = getAllCompetences($pdo);
    $technologies = getAllTechnologies($pdo);
    require __DIR__ . '/../views/missions/edit.php';
}

function handleDeleteMission(PDO $pdo): void {
    checkAuth();
    if ($_SESSION['user']['role'] !== 'etudiant') {
        http_response_code(403);
        exit('Accès refusé.');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $idMission = (int) ($_POST['id_mission'] ?? 0);
        $idStage = (int) $_SESSION['user']['id_stage'];

        deleteMission($pdo, $idMission, $idStage);
    }

    header('Location: index.php?action=missions&success=deleted');
    exit;
}