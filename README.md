# CAHIER DES CHARGES & DOCUMENT DE VISION
## Projet : StageLog
**Formation :** BTS SIO (Option SLAM) — AP SLAM2 <br>
**Groupe :** Groupe 3 <br>
**Auteurs :** FOUGEROUX Emma-Gabrielle, JEFFREDO Joshua, AWAIYE Jad <br>
**Date :** Novembre 2026  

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
  - [5.2 Infrastructure et environnements (VM)](#infrastructure-vm)
- [6. Schémas de conception et implémentation BDD](#schemas-conception)
  - [6.1 Carte mentale des fonctionnalités](#carte-mentale)
  - [6.2 Diagramme des cas d'utilisation (UML)](#diagramme-uml)
  - [6.3 Modélisation de la base de données (MCD / MLD)](#schema-bdd)
  - [6.4 Implémentation physique de la base de données](#implementation-bdd)
- [7. Version finale](#finale)

---

## <a id="presentation-generale"></a>1. Présentation générale du projet

### <a id="contexte"></a>1.1 Contexte
Pendant les stages de BTS SIO, les étudiants rencontrent souvent des difficultés à noter méthodiquement leurs tâches au quotidien. Les informations sont dispersées (fichiers Word mal rangés, notes volantes, échanges oraux), ce qui provoque un fort niveau de stress au moment de préparer l'oral et le dossier d'examen. De leur côté, les professeurs manquent d'une visibilité continue sur l'adéquation des activités en entreprise avec le référentiel du BTS.

### <a id="solution-proposee"></a>1.2 Solution proposée
**StageLog** est une solution logicielle complète articulée autour de deux applications (légère et lourde) partageant une base de données commune. Elle centralise le suivi de stage, relie les travaux pratiques aux compétences du référentiel et automatise la production des bilans d'évaluation.

---

## <a id="notions-cles"></a>2. Définitions des notions clés du projet

- **Le journal de stage :** Carnet de bord numérique dans lequel l'étudiant consigne l'ensemble de ses journées en entreprise. Il permet de garder une trace continue du travail réalisé, sert de base de contrôle pour le tuteur et les enseignants, et évite les oublis lors de la préparation des épreuves orales.
- **Une mission :** Tâche technique concrète réalisée par l'étudiant sur une journée de travail. Pour chaque mission, l'étudiant indique la date, le temps consacré, les outils ou technologies mobilisés (ex. Docker, C#, SQL), les difficultés rencontrées, les solutions appliquées et les compétences.
- **Le stage :** Période officielle de formation en milieu professionnel rattachée à un étudiant, encadrée par un tuteur en entreprise et suivie par un professeur référent. Il regroupe l'ensemble des missions effectuées sur la période.
- **L'étudiant (ou stagiaire) :** Utilisateur principal de l'application légère. Il appartient à une promotion, réalise un ou plusieurs stages et saisit ses missions quotidiennes en y associant les compétences travaillées.
- **L'entreprise :** Structure d'accueil (société, administration, association) dans laquelle l'étudiant effectue son stage et où exerce son tuteur.
- **Le tuteur (en entreprise) :** Professionnel chargé d'encadrer le stagiaire au sein de l'entreprise. Il consulte le journal de bord de son stagiaire et valide la conformité des missions déclarées.
- **Le professeur (ou tuteur pédagogique) :** Enseignant référent qui suit l'évolution des stages de sa promotion. Il vérifie l'avancement des missions et s'assure que l'étudiant couvre bien les compétences du référentiel.
- **La promotion / classe :** Regroupement administratif d'étudiants appartenant à une même année scolaire et une même section.
- **La compétence :** Savoir-faire professionnel. Chaque compétence possède un code et un intitulé, et peut être associée à une ou plusieurs missions réalisées par l'étudiant.
- **Le bloc de compétences :** Regroupement thématique officiel de plusieurs compétences du référentiel (ex. *Bloc 1 : Support et mise à disposition de services informatiques*, *Bloc 2 : Conception et développement d'applications*).
- **La validation :** Action par laquelle le tuteur en entreprise (et/ou le professeur) certifie qu'une mission saisie par l'étudiant a bien été réalisée et correspond à la réalité du travail effectué.

---

## <a id="perimetre-et-acteurs"></a>3. Périmètre du projet et identification des acteurs

### <a id="acteurs"></a>3.1 Identification des acteurs

- **Étudiant (Stagiaire) :** Saisit ses missions au jour le jour, coche les compétences BTS mobilisées, consulte son état d'avancement et génère ses synthèses de stage.
- **Tuteur en entreprise :** Accède au journal du stagiaire pour vérifier le travail fourni et valider périodiquement les activités déclarées.
- **Professeur :** Supervise à distance le déroulement des stages de la promotion et s'assure que les étudiants couvrent bien l'ensemble du référentiel pédagogique.
- **Administrateur :** Gère les comptes utilisateurs (création, droits), configure les promotions et tient à jour le référentiel officiel des compétences.

### <a id="repartition-fonctionnelle"></a>3.2 Répartition fonctionnelle

#### Application Légère (Web — PHP / HTML / CSS / MariaDB)
- **Cible :** Étudiants, Tuteurs, Professeurs.
- **Justification :** L'étudiant et les encadrants doivent pouvoir se connecter depuis n'importe quel poste ou appareil sans installation préalable.
- **Périmètre fonctionnel :**
  - Authentification et gestion de profil.
  - Saisie, modification et suppression des missions journalières.
  - Association des compétences du référentiel aux missions.
  - Consultation de l'historique et des jauges de progression des compétences.
  - Consultation et validation des fiches par les tuteurs et enseignants.

#### Application Lourde (Desktop — C# .NET / MariaDB)
- **Cible :** Administrateurs et équipe pédagogique.
- **Justification :** Sécurisation des accès administratifs sur poste fixe et prise en charge des traitements lourds (génération massive de documents).
- **Périmètre fonctionnel :**
  - Authentification sécurisée administrateur.
  - Gestion des utilisateurs (étudiants, professeurs, tuteurs).
  - Gestion des classes et des promotions d'examen.
  - Paramétrage des blocs et compétences du référentiel officiel.
  - Moteur d'export lourd : génération en masse des fiches PDF officielles pour les jurys et exports CSV/Excel pour l'administration.

---

## <a id="contraintes"></a>4. Contraintes du projet

### <a id="contraintes-techniques"></a>4.1 Contraintes techniques
- **Base de données unique :** MySQL / MariaDB hébergée de façon centralisée, exploitée à la fois par l'application web et l'application desktop.
- **Technologies imposées :**
  - Client Léger : PHP avec architecture MVC, front-end HTML5/CSS3 responsive, accès BDD via PDO sécurisé.
  - Client Lourd : C# (.NET) avec Windows Presentation Foundation (WPF) ou Windows Forms.
- **Environnement et versioning :**
  - Dépôt Git hébergé sur GitHub avec gestion des branches (`main`, `dev`, branches de fonctionnalités).
  - Séparation stricte des environnements de développement et de production via deux machines virtuelles dédiées.

### <a id="contraintes-securite"></a>4.2 Contraintes de sécurité et conformité
- **Authentification et contrôle d'accès (RBAC) :** Cloisonnement strict des accès selon les 4 rôles (un étudiant ne peut voir ni modifier le journal d'un autre élève ; les fonctions d'administration sont inaccessibles aux profils non autorisés).
- **Protection des données sensibles :** Hachage systématique des mots de passe en base de données (`password_hash` en PHP / BCrypt). Requêtes préparées obligatoires pour prévenir les injections SQL.
- **Conformité réglementaire :** Alignement strict des intitulés de compétences sur le référentiel officiel du BTS SIO SLAM.

---

## <a id="architecture-technique"></a>5. Architecture technique

### <a id="schema-architecture"></a>5.1 Schéma d'architecture applicative
![Schéma architecture](/assets%20markdown/Schémas_ArchiV2.png)

### <a id="infrastructure-vm"></a>5.2 Infrastructure et environnements (VM)
L'hébergement du projet repose sur deux machines virtuelles distinctes permettant d'isoler les phases de test de l'environnement final :

| Environnement | Adresse IP | Rôle et services déployés |
| :--- | :--- | :--- |
| **Développement (Dev)** | `172.16.XXX.254` | Environnement de test et d'intégration continue. Héberge actuellement le serveur de base de données (`stagelog_db`) utilisé par l'équipe pour le développement des clients léger et lourd. |
| **Production (Prod)** | `172.16.XXX.254` | Environnement cible destiné à accueillir la version finale et stable de l'application ainsi que la base de données de production. |

---

## <a id="schemas-conception"></a>6. Schémas de conception et implémentation BDD

### <a id="carte-mentale"></a>6.1 Carte mentale des fonctionnalités
![Carte mentale des fonctionnalités](/assets%20markdown/Carte_mentale_des_fonctionnalites.png)
- **Légende :**  
  - **Bleu :** Fonctionnalités du Client Léger (Web)  
  - **Rouge :** Fonctionnalités du Client Lourd (Desktop)  
  - **Mixte :** Module Authentification commun aux deux environnements  

### <a id="diagramme-uml"></a>6.2 Diagramme des cas d'utilisation (UML)
![Diagramme des cas d'utilisation](/assets%20markdown/UML_StageLog.png)
- **Acteurs modélisés :** Étudiant, Tuteur, Professeur, Administrateur.  
- **Règles appliquées :** Traits pleins simples sans flèche entre les acteurs et les cas d'utilisation ; flèches pointillées orientées pour les relations `<<include>>` (authentification, compétences).

### <a id="schema-bdd"></a>6.3 Modélisation de la base de données (MCD / MLD)
![BDD](/assets%20markdown/Schema_de_baseV3.png)
- **Note de conception :** Il n'y a pas d'entité `JOURNAL` distincte. L'entité `MISSION` représente chaque entrée du journal reliée au `STAGE` (relation `comporter 0,n - 1,1`).  
- **Correction normalisation :** L'ancien champ texte `compétences` a été extrait de l'entité `MISSION` et remplacé par une entité `COMPETENCE` (`id_competence`, `code`, `libelle`) reliée par une table d'association (relation `0,n - 0,n`).

### <a id="implementation-bdd"></a>6.4 Implémentation physique de la base de données
La base de données **`stagelog_db`** a été déployée et peuplée sur la VM de développement (`InnoDB`, interclassement `utf8mb4_unicode_ci`). Elle est administrée via **phpMyAdmin** et regroupe **8 tables** totalisant **917 enregistrements** de test :

![Implémentation BDD phpMyAdmin](/assets%20markdown/BDD.png)

- **Tables principales (entités) :** `utilisateur` (103 lignes), `entreprise` (102 lignes), `stage` (101 lignes), `mission` (102 lignes), `competence` (104 lignes) et `technologie` (104 lignes).
- **Tables d'association (relations N:N) :** `mobiliser` (154 lignes — liaison entre les missions et les compétences) et `utiliser` (147 lignes — liaison entre les missions et les technologies).

## <a id="finale"></a>7. Version finale

### - Connexion : 
![Visualisation de la page d'accueil](/assets%20markdown/Connexion.png)

### - Accueil : 
![Visualisation de la page d'accueil](/assets%20markdown/Accueil.png)

### - Mission : 
![Visualisation de la page d'accueil](/assets%20markdown/Mission.png)

### - Suivi des missions :
![Visualisation de la page d'accueil](/assets%20markdown/Suivi.png)

### - Compétence : 
![Visualisation de la page d'accueil](/assets%20markdown/Compétence.png)
