<?php
require_once __DIR__ . '/../models/UserModel.php';

function handleLogin(PDO $pdo): void {
    $error = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';

        if (!empty($email) && !empty($password)) {
            $user = getUserByEmail($pdo, $email);

            if ($user && password_verify($password, $user['mot_de_passe'])) {
                if ($user['role'] === 'admin') {
                    $error = "Accès réservé à l'application bureau StageLog Admin.";
                } else {
                    session_regenerate_id(true);
                    $_SESSION['user'] = [
                        'id'       => (int) $user['id_utilisateur'],
                        'nom'      => $user['nom'],
                        'prenom'   => $user['prenom'],
                        'role'     => $user['role'], // 'etudiant', 'tuteur' ou 'enseignant'
                        'id_stage' => ($user['role'] === 'etudiant') 
                            ? getStageIdByEtudiant($pdo, (int) $user['id_utilisateur']) 
                            : null
                    ];

                    header('Location: index.php?action=missions');
                    exit;
                }
            } else {
                $error = "Email ou mot de passe incorrect.";
            }
        } else {
            $error = "Veuillez remplir tous les champs.";
        }
    }

    require __DIR__ . '/../views/auth/login.php';
}

function handleLogout(): void {
    $_SESSION = [];
    session_destroy();
    header('Location: index.php?action=login');
    exit;
}
