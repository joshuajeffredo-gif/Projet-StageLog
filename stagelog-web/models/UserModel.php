<?php

/**
 * Recherche et récupère les informations d'un utilisateur à partir de son adresse email.
 *
 * @param PDO $pdo Instance de connexion à la base de données.
 * @param string $email Adresse email de l'utilisateur recherché.
 * @return array|null Tableau associatif contenant les données de l'utilisateur, ou null s'il n'existe pas.
 */
function getUserByEmail(PDO $pdo, string $email): ?array {
    // Prépare la requête SQL pour éviter les injections SQL
    $sql = "SELECT id_utilisateur, nom, prenom, email, mot_de_passe, role 
            FROM utilisateur 
            WHERE email = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':email' => $email]);
    
    // Récupère la ligne correspondante sous forme de tableau associatif
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Retourne les données de l'utilisateur, ou null si fetch() a renvoyé false
    return $user ?: null;
}

/**
 * Récupère l'identifiant du stage associé à un étudiant donné.
 *
 * @param PDO $pdo Instance de connexion à la base de données.
 * @param int $idEtudiant Identifiant de l'utilisateur (étudiant).
 * @return int|null L'ID du stage converti en entier, ou null si aucun stage n'est trouvé.
 */
function getStageIdByEtudiant(PDO $pdo, int $idEtudiant): ?int {
    // Récupère un seul enregistrement (LIMIT 1) correspondant à l'étudiant
    $sql = "SELECT id_stage FROM stage WHERE id_etudiant = :id_etudiant LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_etudiant' => $idEtudiant]);
    
    $stage = $stmt->fetch(PDO::FETCH_ASSOC);

    // Caste l'ID en entier s'il existe, sinon retourne null
    return $stage ? (int) $stage['id_stage'] : null;
}

/**
 * Récupère tous les utilisateurs de la base de données.
 *
 * @param PDO $pdo Instance de connexion.
 * @return array Liste des utilisateurs.
 */
function getAllUsers(PDO $pdo): array {
    $sql = "SELECT id_utilisateur, nom, prenom, email, role FROM utilisateur ORDER BY nom ASC";
    return $pdo->query($sql)->fetchAll();
}

/**
 * Met à jour le rôle d'un utilisateur.
 *
 * @param PDO $pdo Instance de connexion.
 * @param int $id Identifiant de l'utilisateur.
 * @param string $role Nouveau rôle.
 * @return bool Succès de l'opération.
 */
function updateUserRole(PDO $pdo, int $id, string $role): bool {
    $sql = "UPDATE utilisateur SET role = :role WHERE id_utilisateur = :id";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([':role' => $role, ':id' => $id]);
}

/**
 * Supprime un utilisateur.
 *
 * @param PDO $pdo Instance de connexion.
 * @param int $id Identifiant de l'utilisateur.
 * @return bool Succès de l'opération.
 */
function deleteUser(PDO $pdo, int $id): bool {
    $sql = "DELETE FROM utilisateur WHERE id_utilisateur = :id";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([':id' => $id]);
}