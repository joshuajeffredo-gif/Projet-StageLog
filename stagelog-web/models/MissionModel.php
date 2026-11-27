<?php

function getAllCompetences(PDO $pdo): array {
    $stmt = $pdo->query("SELECT id_competence, nom_competence FROM competence ORDER BY nom_competence ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getAllTechnologies(PDO $pdo): array {
    $stmt = $pdo->query("SELECT id_technologie, nom_technologie FROM technologie ORDER BY nom_technologie ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * TRAITEMENT 1 : Création d'une mission + liaisons N,N (mobiliser & utiliser)
 */
function createMission(PDO $pdo, array $data, array $competenceIds, array $technologieIds): bool {
    try {
        $pdo->beginTransaction();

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

        $idMission = (int) $pdo->lastInsertId();

        // Liaison avec la table MOBILISER (compétences)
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

        // Liaison avec la table UTILISER (technologies)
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

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
}

/**
 * Récupération des missions selon le rôle (cloisonnement RBAC)
 */
function getMissionsByUser(PDO $pdo, array $user): array {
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

    if ($user['role'] === 'etudiant') {
        $sql = $baseSql . " WHERE m.id_stage = :id_stage GROUP BY m.id_mission ORDER BY m.date_debut DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id_stage' => $user['id_stage']]);
    } elseif ($user['role'] === 'tuteur') {
        $sql = $baseSql . " WHERE s.id_tuteur = :id_user GROUP BY m.id_mission ORDER BY m.date_debut DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id_user' => $user['id']]);
    } else { // enseignant
        $sql = $baseSql . " WHERE s.id_enseignant = :id_user GROUP BY m.id_mission ORDER BY m.date_debut DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id_user' => $user['id']]);
    }

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * TRAITEMENT 2 : Validation pédagogique (valide_par_tuteur = 1 ou 0)
 */
function toggleValidationMission(PDO $pdo, int $idMission, int $valide): bool {
    $sql = "UPDATE mission 
            SET valide_par_tuteur = :valide, date_modification = NOW() 
            WHERE id_mission = :id_mission";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':valide'     => $valide,
        ':id_mission' => $idMission
    ]);
}

/**
 * Récupère une mission précise d'un stage (uniquement si non validée)
 */
function getMissionByIdForEdit(PDO $pdo, int $idMission, int $idStage): ?array {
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

    // Récupérer les IDs des compétences déjà associées
    $stmtComp = $pdo->prepare("SELECT id_competence FROM mobiliser WHERE id_mission = :id_mission");
    $stmtComp->execute([':id_mission' => $idMission]);
    $mission['competences_ids'] = $stmtComp->fetchAll(PDO::FETCH_COLUMN);

    // Récupérer les IDs des technologies déjà associées
    $stmtTech = $pdo->prepare("SELECT id_technologie FROM utiliser WHERE id_mission = :id_mission");
    $stmtTech->execute([':id_mission' => $idMission]);
    $mission['technologies_ids'] = $stmtTech->fetchAll(PDO::FETCH_COLUMN);

    return $mission;
}

/**
 * TRAITEMENT 3a : Modifier une mission non validée et synchroniser mobiliser & utiliser
 */
function updateMission(PDO $pdo, int $idMission, int $idStage, array $data, array $competenceIds, array $technologieIds): bool {
    try {
        $pdo->beginTransaction();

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

        // Réinitialisation des liaisons N,N avant réinsertion
        $pdo->prepare("DELETE FROM mobiliser WHERE id_mission = :id_mission")->execute([':id_mission' => $idMission]);
        $pdo->prepare("DELETE FROM utiliser WHERE id_mission = :id_mission")->execute([':id_mission' => $idMission]);

        if (!empty($competenceIds)) {
            $stmtComp = $pdo->prepare("INSERT INTO mobiliser (id_mission, id_competence) VALUES (:id_mission, :id_competence)");
            foreach ($competenceIds as $idComp) {
                $stmtComp->execute([':id_mission' => $idMission, ':id_competence' => (int) $idComp]);
            }
        }

        if (!empty($technologieIds)) {
            $stmtTech = $pdo->prepare("INSERT INTO utiliser (id_mission, id_technologie) VALUES (:id_mission, :id_technologie)");
            foreach ($technologieIds as $idTech) {
                $stmtTech->execute([':id_mission' => $idMission, ':id_technologie' => (int) $idTech]);
            }
        }

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
}

/**
 * TRAITEMENT 3b : Supprimer une mission non validée
 */
function deleteMission(PDO $pdo, int $idMission, int $idStage): bool {
    try {
        $pdo->beginTransaction();

        // Vérifier que la mission appartient bien au stage et n'est pas validée
        $check = $pdo->prepare("SELECT id_mission FROM mission WHERE id_mission = :id_mission AND id_stage = :id_stage AND valide_par_tuteur = 0");
        $check->execute([':id_mission' => $idMission, ':id_stage' => $idStage]);
        if (!$check->fetch()) {
            $pdo->rollBack();
            return false;
        }

        // Supprimer les liaisons N,N puis la mission
        $pdo->prepare("DELETE FROM mobiliser WHERE id_mission = :id_mission")->execute([':id_mission' => $idMission]);
        $pdo->prepare("DELETE FROM utiliser WHERE id_mission = :id_mission")->execute([':id_mission' => $idMission]);
        $pdo->prepare("DELETE FROM mission WHERE id_mission = :id_mission")->execute([':id_mission' => $idMission]);

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
}