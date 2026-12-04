<?php
// Importation du modèle gérant les opérations en base de données liées aux missions
require_once __DIR__ . '/../models/MissionModel.php';

/**
 * Vérifie que l'utilisateur est bien connecté.
 * Redirige vers la page de connexion s'il n'y a pas de session active.
 *
 * @return void
 */
function checkAuth(): void {
    if (empty($_SESSION['user'])) {
        header('Location: index.php?action=login');
        exit;
    }
}

/**
 * Affiche la liste des missions accessibles à l'utilisateur connecté.
 *
 * @param PDO $pdo Instance de connexion à la base de données.
 * @return void
 */
function handleListMissions(PDO $pdo): void {
    checkAuth();
    // Récupère les missions filtrées selon le rôle et l'ID de l'utilisateur en session
    $missions = getMissionsByUser($pdo, $_SESSION['user']);
    // Charge la vue d'affichage de la liste
    require __DIR__ . '/../views/missions/list.php';
}

/**
 * Gère la création d'une nouvelle mission (réservé aux étudiants).
 *
 * @param PDO $pdo Instance de connexion à la base de données.
 * @return void
 */
function handleCreateMission(PDO $pdo): void {
    checkAuth();
    // Vérification du rôle : seul un étudiant peut créer une mission
    if ($_SESSION['user']['role'] !== 'etudiant') {
        http_response_code(403);
        exit('Accès refusé : réservé aux étudiants.');
    }

    $error = null;

    // Traitement lors de la soumission du formulaire
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Récupère les tableaux d'IDs cochés (technologies et compétences)
        $techIds = $_POST['technologies_ids'] ?? [];
        $compIds = $_POST['competences_ids'] ?? [];

        // Récupérer les noms des technologies cochées pour remplir aussi le champ texte 'technologies' de la table mission
        $allTechs = getAllTechnologies($pdo);
        $techNames = [];
        foreach ($allTechs as $t) {
            if (in_array($t['id_technologie'], $techIds)) {
                $techNames[] = $t['nom_technologie'];
            }
        }

        // Préparation et nettoyage des données de la mission
        $data = [
            'titre'         => trim($_POST['titre'] ?? ''),
            'date_debut'    => $_POST['date_debut'] ?? date('Y-m-d'),
            'date_fin'      => $_POST['date_fin'] ?? date('Y-m-d'),
            'duree_minutes' => (int) ($_POST['duree_minutes'] ?? 0),
            'technologies'  => implode(', ', $techNames), // Convertit le tableau de noms en chaîne séparée par des virgules
            'difficultes'   => trim($_POST['difficultes'] ?? ''),
            'solutions'     => trim($_POST['solutions'] ?? ''),
            'id_stage'      => $_SESSION['user']['id_stage'] // Associe automatiquement la mission au stage de l'étudiant
        ];

        // Vérifie que le titre n'est pas vide et tente l'insertion en base (avec les liaisons compétences/technologies)
        if (!empty($data['id_stage']) && !empty($data['titre']) && $data['duree_minutes'] > 0 && $data['date_debut'] <= $data['date_fin'] && is_array($compIds) && is_array($techIds) && createMission($pdo, $data, $compIds, $techIds)) {
            header('Location: index.php?action=missions&success=created');
            exit;
        } else {
            $error = "Erreur lors de l'enregistrement de la mission.";
        }
    }

    // Charge les listes complètes pour générer les cases à cocher dans le formulaire
    $competences = getAllCompetences($pdo);
    $technologies = getAllTechnologies($pdo);
    require __DIR__ . '/../views/missions/create.php';
}

/**
 * Permet à un tuteur ou un enseignant de valider ou invalider une mission.
 *
 * @param PDO $pdo Instance de connexion à la base de données.
 * @return void
 */
function handleValidateMission(PDO $pdo): void {
    checkAuth();
    // Vérification stricte des droits d'accès
    if (!in_array($_SESSION['user']['role'], ['tuteur', 'enseignant'], true)) {
        http_response_code(403);
        exit('Accès refusé : réservé aux tuteurs et enseignants.');
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $idMission = (int) ($_POST['id_mission'] ?? 0);
        // Force la valeur booléenne sous forme d'entier (1 ou 0)
        $valide = (int) ($_POST['valide'] ?? 0) === 1 ? 1 : 0;

        // Met à jour le statut de validation en base de données
        $ok = toggleValidationMission($pdo, $idMission, $valide, $_SESSION['user']);
        header('Location: index.php?action=missions' . ($ok ? '&success=validated' : '&error=denied'));
        exit;
    }
}

/**
 * Gère la modification d'une mission existante par l'étudiant concerné.
 *
 * @param PDO $pdo Instance de connexion à la base de données.
 * @return void
 */
function handleEditMission(PDO $pdo): void {
    checkAuth();
    if ($_SESSION['user']['role'] !== 'etudiant') {
        http_response_code(403);
        exit('Accès refusé.');
    }

    // Récupère l'ID de la mission (via GET à l'ouverture de la page, ou POST lors de l'envoi du formulaire)
    $idMission = (int) ($_GET['id'] ?? $_POST['id_mission'] ?? 0);
    $idStage = (int) $_SESSION['user']['id_stage'];
    
    // Vérifie que la mission existe, appartient bien au stage de l'étudiant et n'est pas verrouillée/validée
    $mission = getMissionByIdForEdit($pdo, $idMission, $idStage);

    // Si la mission est introuvable ou verrouillée, redirection avec message d'erreur
    if (!$mission) {
        header('Location: index.php?action=missions&error=locked');
        exit;
    }

    $error = null;

    // Traitement des modifications soumises
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $techIds = $_POST['technologies_ids'] ?? [];
        $compIds = $_POST['competences_ids'] ?? [];

        // Reconstruit la liste textuelle des technologies sélectionnées
        $allTechs = getAllTechnologies($pdo);
        $techNames = [];
        foreach ($allTechs as $t) {
            if (in_array($t['id_technologie'], $techIds)) {
                $techNames[] = $t['nom_technologie'];
            }
        }

        // Préparation des nouvelles données
        $data = [
            'titre'         => trim($_POST['titre'] ?? ''),
            'date_debut'    => $_POST['date_debut'] ?? date('Y-m-d'),
            'date_fin'      => $_POST['date_fin'] ?? date('Y-m-d'),
            'duree_minutes' => (int) ($_POST['duree_minutes'] ?? 0),
            'technologies'  => implode(', ', $techNames),
            'difficultes'   => trim($_POST['difficultes'] ?? ''),
            'solutions'     => trim($_POST['solutions'] ?? '')
        ];

        // Met à jour la mission et ses relations en base de données
        if (!empty($data['titre']) && $data['duree_minutes'] > 0 && $data['date_debut'] <= $data['date_fin'] && is_array($compIds) && is_array($techIds) && updateMission($pdo, $idMission, $idStage, $data, $compIds, $techIds)) {
            header('Location: index.php?action=missions&success=updated');
            exit;
        } else {
            $error = "Erreur lors de la modification.";
        }
    }

    // Récupère toutes les compétences et technologies pour pré-cocher celles déjà associées dans la vue
    $competences = getAllCompetences($pdo);
    $technologies = getAllTechnologies($pdo);
    require __DIR__ . '/../views/missions/edit.php';
}

/**
 * Supprime une mission appartenant au stage de l'étudiant connecté.
 *
 * @param PDO $pdo Instance de connexion à la base de données.
 * @return void
 */
function handleDeleteMission(PDO $pdo): void {
    checkAuth();
    if ($_SESSION['user']['role'] !== 'etudiant') {
        http_response_code(403);
        exit('Accès refusé.');
    }

    // La suppression nécessite POST et le jeton CSRF vérifié dans index.php.
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $idMission = (int) ($_POST['id_mission'] ?? 0);
        $idStage = (int) $_SESSION['user']['id_stage'];

        // Supprime la mission en vérifiant qu'elle appartient bien au stage de l'étudiant
        $ok = deleteMission($pdo, $idMission, $idStage);
        header('Location: index.php?action=missions' . ($ok ? '&success=deleted' : '&error=locked'));
        exit;
    }

    http_response_code(405);
    exit;
}