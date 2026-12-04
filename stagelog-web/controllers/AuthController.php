<?php
// Importation du modèle utilisateur permettant d'interagir avec la base de données
require_once __DIR__ . '/../models/UserModel.php';

/**
 * Gère le processus de connexion des utilisateurs (traitement du formulaire et affichage de la vue).
 *
 * @param PDO $pdo Instance de connexion à la base de données.
 * @return void
 */
function handleLogin(PDO $pdo): void {
    // Initialisation de la variable qui contiendra d'éventuels messages d'erreur
    $error = null;

    // Vérifie si le formulaire a été soumis via la méthode POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Récupère et nettoie l'adresse email envoyée
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        // Récupère le mot de passe brut (ou une chaîne vide s'il n'est pas défini)
        $password = $_POST['password'] ?? '';

        // Vérifie que les deux champs sont bien remplis
        if (!empty($email) && !empty($password)) {
            // Recherche l'utilisateur correspondant à l'email en base de données
            $user = getUserByEmail($pdo, $email);

            // Vérifie si l'utilisateur existe et si le mot de passe correspond au hash stocké
            if ($user && password_verify($password, $user['mot_de_passe'])) {
                
                // Bloque la connexion web si l'utilisateur est un administrateur
                if (!in_array($user['role'], ['etudiant', 'tuteur', 'enseignant'], true)) {
                    $error = "Accès réservé à l'application bureau StageLog Admin.";
                } else {
                    // Régénère l'ID de session pour prévenir les attaques par fixation de session
                    session_regenerate_id(true);
                    
                    // Enregistre les informations essentielles de l'utilisateur en session
                    $_SESSION['user'] = [
                        'id'       => (int) $user['id_utilisateur'],
                        'nom'      => $user['nom'],
                        'prenom'   => $user['prenom'],
                        'role'     => $user['role'], // 'etudiant', 'tuteur' ou 'enseignant'
                        // Si l'utilisateur est un étudiant, on récupère l'ID de son stage associé
                        'id_stage' => ($user['role'] === 'etudiant') 
                            ? getStageIdByEtudiant($pdo, (int) $user['id_utilisateur']) 
                            : null
                    ];

                    // Redirige l'utilisateur vers la page des missions après une connexion réussie
                    header('Location: index.php?action=dashboard');
                    exit;
                }
            } else {
                // Message générique par sécurité (évite de révéler si c'est l'email ou le mot de passe qui est faux)
                $error = "Email ou mot de passe incorrect.";
            }
        } else {
            // Erreur si au moins un des champs est vide
            $error = "Veuillez remplir tous les champs.";
        }
    }

    // Charge la vue du formulaire de connexion (en lui passant la variable $error si définie)
    require __DIR__ . '/../views/auth/login.php';
}

/**
 * Gère la déconnexion de l'utilisateur en détruisant sa session.
 *
 * @return void
 */
function handleLogout(): void {
    // Vide toutes les variables de session
    $_SESSION = [];
    
    // Détruit complètement la session côté serveur
    session_destroy();
    
    // Redirige l'utilisateur vers la page de connexion
    header('Location: index.php?action=login');
    exit;
}