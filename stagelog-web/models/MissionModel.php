<?php

/**
 * Récupère toutes les compétences disponibles triées par ordre alphabétique.
 *
 * @param PDO $pdo Instance de connexion à la base de données.
 * @return array Liste des compétences (id et nom).
 */
function getAllCompetences(PDO $pdo): array {
    $stmt = $pdo->query("SELECT id_competence, nom_competence FROM competence ORDER BY nom_competence ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Récupère toutes les technologies disponibles triées par ordre alphabétique.
 *
 * @param PDO $pdo Instance de connexion à la base de données.
 * @return array Liste des technologies (id et nom).
 */
function getAllTechnologies(PDO $pdo): array {
    $stmt = $pdo->query("SELECT id_technologie, nom_technologie FROM technologie ORDER BY nom_technologie ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * TRAITEMENT 1 : Création d'une mission et de ses liaisons N,N (mobiliser & utiliser).
 * Utilise une transaction pour garantir l'intégrité des données.
 *
 * @param PDO $pdo Instance de connexion à la base de données.
 * @param array $data Données principales de la mission.
 * @param array $competenceIds Liste des IDs des compétences mobilisées.
 * @param array $technologieIds Liste des IDs des technologies utilisées.
 * @return bool True si l'insertion complète a réussi, false sinon.
 */
function createMission(PDO $pdo, array $data, array $competenceIds, array $technologieIds): bool {
    try {
        // Démarre une transaction : si une requête échoue, tout sera annulé
        $pdo->beginTransaction();

        // Insertion de la mission principale (non validée par défaut : valide_par_tuteur = 0)
        $sql = "INSERT INTO mission (titre, date_debut, date_fin, date_creation, date_modification, duree_minutes, technologies, difficultes, solutions, valide_par_tuteur, id_stage)
                VALUES (:titre, :date_debut, :date_fin, NOW(), NOW(), :duree_minutes, :technologies, :difficultes, :solutions, 0, :id_stage)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titre'         => $data['titre'],
            ':date_debut'    => $data['date_debut'],
            ':date_fin'      => $data['date_fin'],
            ':duree_minutes' => $data['duree_minutes'],
            ':technologies'  => $data['technologies'],
            ':difficultes'   => $data['difficultes'],
            ':solutions'     => $data['solutions'],
            ':id_stage'      => $data['id_stage']
        ]);

        // Récupère l'ID de la mission nouvellement créée pour les tables de liaison
        $idMission = (int) $pdo->lastInsertId();

        // Insertion des liaisons dans la table MOBILISER (compétences)
        if (!empty($competenceIds)) {
            $sqlComp = "INSERT INTO mobiliser (id_mission, id_competence) VALUES (:id_mission, :id_competence)";
            $stmtComp = $pdo->prepare($sqlComp);
            foreach ($competenceIds as $idComp) {
                $stmtComp->execute([
                    ':id_mission'    => $idMission,
                    ':id_competence' => (int) $idComp
                ]);
            }
        }

        // Insertion des liaisons dans la table UTILISER (technologies)
        if (!empty($technologieIds)) {
            $sqlTech = "INSERT INTO utiliser (id_mission, id_technologie) VALUES (:id_mission, :id_technologie)";
            $stmtTech = $pdo->prepare($sqlTech);
            foreach ($technologieIds as $idTech) {
                $stmtTech->execute([
                    ':id_mission'     => $idMission,
                    ':id_technologie' => (int) $idTech
                ]);
            }
        }

        // Valide définitivement toutes les opérations de la transaction
        $pdo->commit();
        return true;
    } catch (Exception $e) {
        // En cas d'erreur, annule toutes les requêtes exécutées depuis beginTransaction()
        if ($pdo->inTransaction()) $pdo->rollBack();
        error_log($e->getMessage());
        return false;
    }
}

/**
 * Récupère les missions selon le rôle de l'utilisateur connecté (cloisonnement RBAC).
 * Agrège également les noms des compétences et technologies associées.
 *
 * @param PDO $pdo Instance de connexion à la base de données.
 * @param array $user Informations de l'utilisateur en session.
 * @return array Liste des missions enrichies.
 */
function getMissionsByUser(PDO $pdo, array $user): array {
    // Requête de base avec jointures multiples et concaténation des listes (GROUP_CONCAT)
    $baseSql = "SELECT m.*, u.nom AS etudiant_nom, u.prenom AS etudiant_prenom, e.nom_entreprise,
                       GROUP_CONCAT(DISTINCT c.nom_competence SEPARATOR ' | ') AS liste_competences,
                       GROUP_CONCAT(DISTINCT t.nom_technologie SEPARATOR ', ') AS liste_technologies
                FROM mission m
                JOIN stage s ON m.id_stage = s.id_stage
                JOIN utilisateur u ON s.id_etudiant = u.id_utilisateur
                LEFT JOIN entreprise e ON s.id_entreprise = e.id_entreprise
                LEFT JOIN mobiliser mob ON m.id_mission = mob.id_mission
                LEFT JOIN competence c ON mob.id_competence = c.id_competence
                LEFT JOIN utiliser uti ON m.id_mission = uti.id_mission
                LEFT JOIN technologie t ON uti.id_technologie = t.id_technologie";

    // Filtrage selon le rôle (Contrôle d'accès basé sur les rôles)
    if ($user['role'] === 'etudiant') {
        // L'étudiant ne voit que les missions de son propre stage
        $sql = $baseSql . " WHERE m.id_stage = :id_stage GROUP BY m.id_mission ORDER BY m.date_debut DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id_stage' => $user['id_stage']]);
    } elseif ($user['role'] === 'tuteur') {
        // Le tuteur voit les missions des étudiants qu'il encadre en entreprise
        $sql = $baseSql . " WHERE s.id_tuteur = :id_user GROUP BY m.id_mission ORDER BY m.date_debut DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id_user' => $user['id']]);
    } else { // enseignant
        // L'enseignant voit les missions des étudiants dont il est référent pédagogique
        $sql = $baseSql . " WHERE s.id_enseignant = :id_user GROUP BY m.id_mission ORDER BY m.date_debut DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id_user' => $user['id']]);
    }

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * TRAITEMENT 2 : Validation pédagogique d'une mission (valide_par_tuteur = 1 ou 0).
 *
 * @param PDO $pdo Instance de connexion à la base de données.
 * @param int $idMission ID de la mission à mettre à jour.
 * @param int $valide Nouvel état de validation (1 = validée, 0 = non validée).
 * @return bool True si la mise à jour a réussi, false sinon.
 */
function toggleValidationMission(PDO $pdo, int $idMission, int $valide, array $user): bool {
    if (!in_array($user['role'], ['tuteur','enseignant'], true)) return false;
    $column = $user['role'] === 'tuteur' ? 'id_tuteur' : 'id_enseignant';
    $stmt = $pdo->prepare("UPDATE mission m JOIN stage s ON m.id_stage = s.id_stage
        SET m.valide_par_tuteur = :valide, m.date_modification = NOW()
        WHERE m.id_mission = :id_mission AND s.$column = :id_user");
    $stmt->execute([':valide'=>$valide, ':id_mission'=>$idMission, ':id_user'=>$user['id']]);
    return $stmt->rowCount() > 0;
}

/**
 * Récupère une mission précise d'un stage pour édition, uniquement si elle n'est pas encore validée.
 * Charge aussi les tableaux d'IDs des compétences et technologies associées.
 *
 * @param PDO $pdo Instance de connexion à la base de données.
 * @param int $idMission ID de la mission recherchée.
 * @param int $idStage ID du stage de l'étudiant (sécurité).
 * @return array|null Données de la mission ou null si introuvable/verrouillée.
 */
function getMissionByIdForEdit(PDO $pdo, int $idMission, int $idStage): ?array {
    // La condition valide_par_tuteur = 0 empêche la récupération d'une mission déjà verrouillée
    $sql = "SELECT * FROM mission 
            WHERE id_mission = :id_mission AND id_stage = :id_stage AND valide_par_tuteur = 0";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id_mission' => $idMission,
        ':id_stage'   => $idStage
    ]);
    $mission = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$mission) {
        return null;
    }

    // Récupère sous forme de tableau simple (FETCH_COLUMN) les IDs des compétences liées
    $stmtComp = $pdo->prepare("SELECT id_competence FROM mobiliser WHERE id_mission = :id_mission");
    $stmtComp->execute([':id_mission' => $idMission]);
    $mission['competences_ids'] = $stmtComp->fetchAll(PDO::FETCH_COLUMN);

    // Récupère sous forme de tableau simple les IDs des technologies liées
    $stmtTech = $pdo->prepare("SELECT id_technologie FROM utiliser WHERE id_mission = :id_mission");
    $stmtTech->execute([':id_mission' => $idMission]);
    $mission['technologies_ids'] = $stmtTech->fetchAll(PDO::FETCH_COLUMN);

    return $mission;
}

/**
 * TRAITEMENT 3a : Modifie une mission non validée et synchronise les tables mobiliser & utiliser.
 *
 * @param PDO $pdo Instance de connexion à la base de données.
 * @param int $idMission ID de la mission à modifier.
 * @param int $idStage ID du stage de l'étudiant.
 * @param array $data Nouvelles données de la mission.
 * @param array $competenceIds Nouveaux IDs de compétences.
 * @param array $technologieIds Nouveaux IDs de technologies.
 * @return bool True si la modification a réussi, false sinon.
 */
function updateMission(PDO $pdo, int $idMission, int $idStage, array $data, array $competenceIds, array $technologieIds): bool {
    try {
        $pdo->beginTransaction();

        $check = $pdo->prepare("SELECT id_mission FROM mission WHERE id_mission = ? AND id_stage = ? AND valide_par_tuteur = 0 FOR UPDATE");
        $check->execute([$idMission, $idStage]);
        if (!$check->fetch()) { $pdo->rollBack(); return false; }

        // Mise à jour des champs de la mission (uniquement si valide_par_tuteur = 0)
        $sql = "UPDATE mission 
                SET titre = :titre, date_debut = :date_debut, date_fin = :date_fin, 
                    date_modification = NOW(), duree_minutes = :duree_minutes, 
                    technologies = :technologies, difficultes = :difficultes, solutions = :solutions
                WHERE id_mission = :id_mission AND id_stage = :id_stage AND valide_par_tuteur = 0";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':titre'         => $data['titre'],
            ':date_debut'    => $data['date_debut'],
            ':date_fin'      => $data['date_fin'],
            ':duree_minutes' => $data['duree_minutes'],
            ':technologies'  => $data['technologies'],
            ':difficultes'   => $data['difficultes'],
            ':solutions'     => $data['solutions'],
            ':id_mission'    => $idMission,
            ':id_stage'      => $idStage
        ]);

        // Réinitialisation complète des liaisons N,N avant réinsertion des nouvelles sélections
        $pdo->prepare("DELETE FROM mobiliser WHERE id_mission = :id_mission")->execute([':id_mission' => $idMission]);
        $pdo->prepare("DELETE FROM utiliser WHERE id_mission = :id_mission")->execute([':id_mission' => $idMission]);

        // Réinsertion des compétences sélectionnées
        if (!empty($competenceIds)) {
            $stmtComp = $pdo->prepare("INSERT INTO mobiliser (id_mission, id_competence) VALUES (:id_mission, :id_competence)");
            foreach ($competenceIds as $idComp) {
                $stmtComp->execute([':id_mission' => $idMission, ':id_competence' => (int) $idComp]);
            }
        }

        // Réinsertion des technologies sélectionnées
        if (!empty($technologieIds)) {
            $stmtTech = $pdo->prepare("INSERT INTO utiliser (id_mission, id_technologie) VALUES (:id_mission, :id_technologie)");
            foreach ($technologieIds as $idTech) {
                $stmtTech->execute([':id_mission' => $idMission, ':id_technologie' => (int) $idTech]);
            }
        }

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        error_log($e->getMessage());
        return false;
    }
}

/**
 * TRAITEMENT 3b : Supprime une mission non validée ainsi que ses liaisons.
 *
 * @param PDO $pdo Instance de connexion à la base de données.
 * @param int $idMission ID de la mission à supprimer.
 * @param int $idStage ID du stage de l'étudiant.
 * @return bool True si la suppression a réussi, false sinon.
 */
function deleteMission(PDO $pdo, int $idMission, int $idStage): bool {
    try {
        $pdo->beginTransaction();

        // Vérifie que la mission appartient bien au stage de l'étudiant et n'est pas validée
        $check = $pdo->prepare("SELECT id_mission FROM mission WHERE id_mission = :id_mission AND id_stage = :id_stage AND valide_par_tuteur = 0 FOR UPDATE");
        $check->execute([':id_mission' => $idMission, ':id_stage' => $idStage]);
        if (!$check->fetch()) {
            $pdo->rollBack();
            return false;
        }

        // Suppression en cascade manuelle : d'abord les tables de liaison (clés étrangères), puis la mission
        $pdo->prepare("DELETE FROM mobiliser WHERE id_mission = :id_mission")->execute([':id_mission' => $idMission]);
        $pdo->prepare("DELETE FROM utiliser WHERE id_mission = :id_mission")->execute([':id_mission' => $idMission]);
        $pdo->prepare("DELETE FROM mission WHERE id_mission = :id_mission")->execute([':id_mission' => $idMission]);

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        error_log($e->getMessage());
        return false;
    }
}