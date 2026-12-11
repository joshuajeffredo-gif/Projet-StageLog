<?php
require_once __DIR__ . '/../models/UserModel.php';

/**
 * Vérifie que l'utilisateur est un administrateur.
 * Redirige ou bloque l'accès si ce n'est pas le cas.
 */
function checkAdmin(): void {
    if (empty($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
        header('Location: index.php?action=dashboard&error=access_denied');
        exit;
    }
}

/**
 * Gère l'affichage de la liste des utilisateurs pour l'admin.
 */
function handleAdminUsers(PDO $pdo): void {
    checkAdmin();

    // Récupération de tous les utilisateurs
    $users = getAllUsers($pdo);

    // Chargement de la vue
    require __DIR__ . '/../views/admin/users.php';
}

/**
 * Gère la mise à jour du rôle d'un utilisateur.
 */
function handleUserUpdate(PDO $pdo): void {
    checkAdmin();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = (int)($_POST['id_utilisateur'] ?? 0);
        $role = $_POST['role'] ?? '';

        $allowedRoles = ['etudiant', 'tuteur', 'enseignant', 'admin'];
        if ($id > 0 && in_array($role, $allowedRoles)) {
            updateUserRole($pdo, $id, $role);
            header('Location: index.php?action=admin_users&success=1');
            exit;
        }
    }

    header('Location: index.php?action=admin_users&error=1');
    exit;
}

/**
 * Gère la suppression d'un utilisateur.
 */
function handleUserDelete(PDO $pdo): void {
    checkAdmin();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = (int)($_POST['id_utilisateur'] ?? 0);

        // On évite que l'admin se supprime lui-même
        if ($id > 0 && $id !== (int)$_SESSION['user']['id']) {
            deleteUser($pdo, $id);
            header('Location: index.php?action=admin_users&success=1');
            exit;
        }
    }

    header('Location: index.php?action=admin_users&error=1');
    exit;
}
