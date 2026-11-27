<?php
session_start();

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/MissionController.php';

$action = $_GET['action'] ?? 'login';

switch ($action) {
    case 'login':
        if (!empty($_SESSION['user'])) {
            header('Location: index.php?action=missions');
            exit;
        }
        handleLogin($pdo);
        break;

    case 'missions':
        handleListMissions($pdo);
        break;

    case 'mission_create':
        handleCreateMission($pdo);
        break;

    case 'mission_validate':
        handleValidateMission($pdo);
        break;

    case 'logout':
        handleLogout();
        break;
    
        case 'mission_edit':
        handleEditMission($pdo);
        break;

    case 'mission_delete':
        handleDeleteMission($pdo);
        break;

    default:
        header('Location: index.php?action=login');
        exit;
}