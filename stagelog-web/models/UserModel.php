<?php
    function getUserByEmail(PDO $pdo, string $email): ?array {
        $sql = "SELECT id_utilisateur, nom, prenom, email, mot_de_passe, role 
                FROM utilisateur 
                WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user ?: null;
    }

    function getStageIdByEtudiant(PDO $pdo, int $idEtudiant): ?int {
        $sql = "SELECT id_stage FROM stage WHERE id_etudiant = :id_etudiant LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id_etudiant' => $idEtudiant]);
        $stage = $stmt->fetch(PDO::FETCH_ASSOC);

        return $stage ? (int) $stage['id_stage'] : null;
    }