# CAHIER DES CHARGES & DOCUMENT DE VISION
## Projet : StageLog
**Formation :** BTS SIO (Option SLAM) — AP SLAM2 <br>
**Groupe :** Groupe 3 <br>
**Auteurs :** FOUGEROUX Emma-Gabrielle, JEFFREDO Joshua, AWAIYE Jad <br>
**Date :** Octobre 2026  

---

## Sommaire

- [1. Présentation générale du projet](#presentation-generale)
  - [1.1 Contexte](#contexte)
  - [1.2 Solution proposée](#solution-proposee)
- [2. Définitions des notions clés du projet](#notions-cles)
- [3. Périmètre du projet et identification des acteurs](#perimetre-et-acteurs)
  - [3.1 Identification des acteurs](#acteurs)
  - [3.2 Répartition fonctionnelle](#repartition-fonctionnelle)
- [4. Contraintes du projet](#contraintes)
  - [4.1 Contraintes techniques](#contraintes-techniques)
  - [4.2 Contraintes de sécurité et conformité](#contraintes-securite)
- [5. Architecture technique](#architecture-technique)
  - [5.1 Schéma d'architecture applicative](#schema-architecture)
- [6. Schémas de conception](#schemas-conception)
  - [6.1 Carte mentale des fonctionnalités](#carte-mentale)
  - [6.2 Diagramme des cas d'utilisation (UML)](#diagramme-uml)
  - [6.3 Modélisation de la base de données (MCD / MLD)](#schema-bdd)

---

## <a id="presentation-generale"></a>1. Présentation générale du projet

### <a id="contexte"></a>1.1 Contexte
Pendant les stages de BTS SIO, les étudiants rencontrent souvent des difficultés à noter méthodiquement leurs tâches au quotidien[cite: 1]. Les informations sont dispersées (fichiers Word mal rangés, notes volantes, échanges oraux), ce qui provoque un fort niveau de stress au moment de préparer l'oral et le dossier d'examen[cite: 1]. De leur côté, les professeurs manquent d'une visibilité continue sur l'adéquation des activités en entreprise avec le référentiel du BTS[cite: 1].

### <a id="solution-proposee"></a>1.2 Solution proposée
**StageLog** est une solution logicielle complète articulée autour de deux applications (légère et lourde) partageant une base de données commune[cite: 1]. Elle centralise le suivi de stage, relie les travaux pratiques aux compétences du référentiel et automatise la production des bilans d'évaluation.

---

## <a id="notions-cles"></a>2. Définitions des notions clés du projet

- **Le journal de stage :** C'est le carnet de bord numérique dans lequel l'étudiant consigne l'ensemble de ses journées en entreprise[cite: 1, 2]. Il permet de garder une trace continue du travail réalisé, sert de base de contrôle pour le tuteur et les enseignants, et évite les oublis lors de la préparation des épreuves orales[cite: 1, 2].
- **Une mission :** C'est une tâche technique concrète réalisée par l'étudiant sur une journée de travail[cite: 1, 2]. Pour chaque mission, l'étudiant indique la date, le temps consacré, les outils ou technologies mobilisés (ex. Docker, C#, SQL), les difficultés rencontrées, les solutions appliquées et les compétences du BTS SLAM associées.

---

## <a id="perimetre-et-acteurs"></a>3. Périmètre du projet et identification des acteurs

### <a id="acteurs"></a>3.1 Identification des acteurs

- **Étudiant (Stagiaire) :** Saisit ses missions au jour le jour, coche les compétences BTS mobilisées, consulte son état d'avancement et génère ses synthèses de stage[cite: 1, 2].
- **Tuteur en entreprise :** Accède au journal du stagiaire pour vérifier le travail fourni et valider périodiquement les activités déclarées[cite: 1, 2].
- **Professeur :** Supervise à distance le déroulement des stages de la promotion et s'assure que les étudiants couvrent bien l'ensemble du référentiel pédagogique[cite: 1, 2].
- **Administrateur :** Gère les comptes utilisateurs (création, droits), configure les promotions et tient à jour le référentiel officiel des compétences.

### <a id="repartition-fonctionnelle"></a>3.2 Répartition fonctionnelle

#### Application Légère (Web — PHP / HTML / CSS / MariaDB)
- **Cible :** Étudiants, Tuteurs, Professeurs[cite: 1, 2].
- **Justification :** L'étudiant et les encadrants doivent pouvoir se connecter depuis n'importe quel poste ou appareil sans installation préalable[cite: 2].
- **Périmètre fonctionnel :**
  - Authentification et gestion de profil[cite: 2].
  - Saisie, modification et suppression des missions journalières[cite: 2].
  - Association des compétences du référentiel aux missions[cite: 2].
  - Consultation de l'historique et des jauges de progression des compétences[cite: 2].
  - Consultation et validation des fiches par les tuteurs et enseignants[cite: 2].

#### Application Lourde (Desktop — C# .NET / MariaDB)
- **Cible :** Administrateurs et équipe pédagogique[cite: 2].
- **Justification :** Sécurisation des accès administratifs sur poste fixe et prise en charge des traitements lourds (génération massive de documents)[cite: 2].
- **Périmètre fonctionnel :**
  - Authentification sécurisée administrateur[cite: 2].
  - Gestion des utilisateurs (étudiants, professeurs, tuteurs)[cite: 2].
  - Gestion des classes et des promotions d'examen[cite: 2].
  - Paramétrage des blocs et compétences du référentiel officiel[cite: 2].
  - Moteur d'export lourd : génération en masse des fiches PDF officielles pour les jurys et exports CSV/Excel pour l'administration[cite: 2].

---

## <a id="contraintes"></a>4. Contraintes du projet

### <a id="contraintes-techniques"></a>4.1 Contraintes techniques
- **Base de données unique :** MySQL/MariaDB hébergée de façon centralisée, exploitée à la fois par l'application web et l'application desktop[cite: 1].
- **Technologies imposées :**
  - Client Léger : PHP avec architecture MVC, front-end HTML5/CSS3 responsive, accès BDD via PDO sécurisé[cite: 1].
  - Client Lourd : C# (.NET) avec Windows Presentation Foundation (WPF) ou Windows Forms[cite: 1].
- **Environnement et versioning :** Dépôt Git hébergé sur GitHub avec gestion des branches (`main`, `dev`, branches de fonctionnalités).

### <a id="contraintes-securite"></a>4.2 Contraintes de sécurité et conformité
- **Authentification et contrôle d'accès (RBAC) :** Cloisonnement strict des accès selon les 4 rôles (un étudiant ne peut voir ni modifier le journal d'un autre élève ; les fonctions d'administration sont inaccessibles aux profils non autorisés)[cite: 2].
- **Protection des données sensibles :** Hachage systématique des mots de passe en base de données (`password_hash` en PHP / BCrypt). Requêtes préparées obligatoires pour prévenir les injections SQL.
- **Conformité réglementaire :** Alignement strict des intitulés de compétences sur le référentiel officiel du BTS SIO SLAM[cite: 1, 2].

---

## <a id="architecture-technique"></a>5. Architecture technique

### <a id="schema-architecture"></a>5.1 Schéma d'architecture applicative
![Schéma architecture](Carte_mentale_des_fonctionnalites.png)

---

## <a id="schemas-conception"></a>6. Schémas de conception

### <a id="carte-mentale"></a>6.1 Carte mentale des fonctionnalités
![Carte mentale des fonctionnalités](Carte_mentale_des_fonctionnalites.png)
* **Légende :**  
  * **Bleu :** Fonctionnalités du Client Léger (Web)  
  * **Rouge :** Fonctionnalités du Client Lourd (Desktop)  
  * **Mixte :** Module Authentification commun aux deux environnements  

### <a id="diagramme-uml"></a>6.2 Diagramme des cas d'utilisation (UML)
![Diagramme des cas d'utilisation](UML_StageLog.png)
* **Acteurs modélisés :** Étudiant, Tuteur, Professeur, Administrateur.  
* **Règles appliquées :** Traits pleins simples sans flèche entre les acteurs et les cas d'utilisation ; flèches pointillées orientées pour les relations `<<include>>` (authentification, compétences).

### <a id="schema-bdd"></a>6.3 Modélisation de la base de données (MCD / MLD)
![BDD](Schema_de_baseV3.png)
* **Note de conception :** Il n'y a pas d'entité `JOURNAL` distincte. L'entité `MISSION` représente chaque entrée du journal reliée au `STAGE` (relation `comporter 0,n - 1,1`).  
* **Correction normalisation :** L'ancien champ texte `compétences` a été extrait de l'entité `MISSION` et remplacé par une entité `COMPETENCE` (`id_competence`, `code`, `libelle`) reliée par une table d'association `ASSOCIER_ENTREE_COMPETENCE` (relation `0,n - 0,n`).
