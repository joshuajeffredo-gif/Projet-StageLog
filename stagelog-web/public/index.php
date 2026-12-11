<?php
// Démarre ou reprend la session utilisateur afin d'accéder à $_SESSION
session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    (!is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['csrf'], $_POST['csrf']))) {
    http_response_code(403);
    exit('Jeton CSRF invalide.');
}

// Charge la configuration de la base de données (initialise la connexion $pdo)
require_once __DIR__ . '/../config/Database.php';

// Charge les contrôleurs gérant l'authentification et les missions
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/MissionController.php';
require_once __DIR__ . '/../controllers/DashboardController.php';
require_once __DIR__ . '/../controllers/AdminController.php';

// Récupère l'action demandée dans l'URL (?action=...), ou 'login' par défaut
$action = $_GET['action'] ?? 'login';

// Oriente la requête vers la fonction du contrôleur correspondante
switch ($action) {
    case 'login':
        // Si l'utilisateur est déjà connecté, le redirige directement vers ses missions
        if (!empty($_SESSION['user'])) {
            header('Location: index.php?action=dashboard');
            exit;
        }
        // Sinon, affiche ou traite le formulaire de connexion
        handleLogin($pdo);
        break;

    case 'dashboard':
        handleDashboard($pdo);
        break;
    case 'competences':
        handleCompetences($pdo);
        break;
    case 'stagiaires':
        handleStagiaires($pdo);
        break;
    case 'missions':
        // Affiche la liste des missions
        handleListMissions($pdo);
        break;

    // Actions Administration
    case 'admin_users':
        handleAdminUsers($pdo);
        break;
    case 'user_update':
        handleUserUpdate($pdo);
        break;
    case 'user_delete':
        handleUserDelete($pdo);
        break;

    case 'mission_create':
        // Gère la création d'une nouvelle mission
        handleCreateMission($pdo);
        break;

    case 'mission_validate':
        // Gère la validation d'une mission
        handleValidateMission($pdo);
        break;

    case 'mission_edit':
        // Gère la modification d'une mission existante
        handleEditMission($pdo);
        break;

    case 'mission_delete':
        // Gère la suppression d'une mission
        handleDeleteMission($pdo);
        break;

    case 'logout':
        // Déconnecte l'utilisateur et détruit la session
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit; }
        handleLogout();
        break;

    default:
        // Redirige vers la page de connexion si l'action demandée est inconnue
        header('Location: index.php?action=login');
        exit;
}