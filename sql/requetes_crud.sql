-- CREATE : Ajouter une mission et ses liaisons
INSERT INTO mission (titre, date_debut, date_fin, duree_minutes, technologies, difficultes, solutions, valide_par_tuteur, id_stage)
VALUES ('Déploiement sécurisé sur VM de production', '2027-01-18', '2027-01-19', 420, 'Linux, SSH, Git', 'Configuration des droits sur le répertoire web', 'Attribution des ACL par utilisateur', FALSE, 1);

INSERT INTO mobiliser (id_mission, id_competence) VALUES (3, 1);
INSERT INTO utiliser (id_mission, id_technologie) VALUES (3, 4);

-- READ : Informations complètes d'un stage
SELECT s.id_stage, s.date_debut, s.date_fin, e.nom_entreprise, e.adresse,
       CONCAT(etu.prenom, ' ', etu.nom) AS etudiant,
       CONCAT(tut.prenom, ' ', tut.nom) AS tuteur,
       CONCAT(ens.prenom, ' ', ens.nom) AS enseignant
FROM stage s
JOIN entreprise e ON s.id_entreprise = e.id_entreprise
JOIN utilisateur etu ON s.id_etudiant = etu.id_utilisateur
JOIN utilisateur tut ON s.id_tuteur = tut.id_utilisateur
JOIN utilisateur ens ON s.id_enseignant = ens.id_utilisateur
WHERE etu.id_utilisateur = 1;

-- READ : Missions d'un stage avec compétences et technologies
SELECT m.id_mission, m.titre, m.date_debut, m.date_fin, m.duree_minutes, m.valide_par_tuteur,
       GROUP_CONCAT(DISTINCT c.nom_competence SEPARATOR ' | ') AS competences,
       GROUP_CONCAT(DISTINCT t.nom_technologie SEPARATOR ', ') AS technologies_liees
FROM mission m
LEFT JOIN mobiliser mo ON m.id_mission = mo.id_mission
LEFT JOIN competence c ON mo.id_competence = c.id_competence
LEFT JOIN utiliser u ON m.id_mission = u.id_mission
LEFT JOIN technologie t ON u.id_technologie = t.id_technologie
WHERE m.id_stage = 1
GROUP BY m.id_mission
ORDER BY m.date_debut DESC;

-- UPDATE : Modification et validation par le tuteur
UPDATE mission
SET titre = 'Développement complet de l\'interface WinForms', duree_minutes = 1350
WHERE id_mission = 2;

UPDATE mission
SET valide_par_tuteur = TRUE
WHERE id_mission = 2;

-- DELETE : Suppression d'une mission non validée
DELETE FROM mission
WHERE id_mission = 3 AND valide_par_tuteur = FALSE;
