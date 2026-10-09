# CAHIER DES CHARGES & DOCUMENT DE VISION
## Projet : StageLog
**Formation :** BTS SIO (Option SLAM) — AP SLAM2 <br>
**Groupe :** Groupe 3 <br>
**Auteurs :** FOUGEROUX Emma-Gabrielle, JEFFREDO Joshua, AWAIYE Jad <br>
**Date :** Octobre 2026  

---

## 1. Présentation générale du projet

### Contexte
Pendant les stages de BTS SIO, les étudiants rencontrent souvent des difficultés à noter méthodiquement leurs tâches au quotidien. Les informations sont dispersées (fichiers Word mal rangés, notes volantes, échanges oraux), ce qui provoque un fort niveau de stress au moment de préparer l'oral et le dossier d'examen. De leur côté, les professeurs manquent d'une visibilité continue sur l'adéquation des activités en entreprise avec le référentiel du BTS.

### Solution proposée
**StageLog** est une solution logicielle complète articulée autour de deux applications (légère et lourde) partageant une base de données commune. Elle centralise le suivi de stage, relie les travaux pratiques aux compétences du référentiel et automatise la production des bilans d'évaluation.

---

## 2. Définitions des notions clés du projet

* **Le journal de stage :** C'est le carnet de bord numérique dans lequel l'étudiant consigne l'ensemble de ses journées en entreprise. Il permet de garder une trace continue du travail réalisé, sert de base de contrôle pour le tuteur et les enseignants, et évite les oublis lors de la préparation des épreuves orales.
* **Une mission :** C'est une tâche technique concrète réalisée par l'étudiant sur une journée de travail. Pour chaque mission, l'étudiant indique la date, le temps consacré, les outils ou technologies mobilisés (ex. Docker, C#, SQL), les difficultés rencontrées, les solutions appliquées et les compétences du BTS SLAM associées.

---

## 3. Périmètre du projet et identification des acteurs

### Identification des acteurs

* **Étudiant (Stagiaire) :** Saisit ses missions au jour le jour, coche les compétences BTS mobilisées, consulte son état d'avancement et génère ses synthèses de stage.
* **Tuteur en entreprise :** Accède au journal du stagiaire pour vérifier le travail fourni et valider périodiquement les activités déclarées.
* **Professeur :** Supervise à distance le déroulement des stages de la promotion et s'assure que les étudiants couvrent bien l'ensemble du référentiel pédagogique.
* **Administrateur :** Gère les comptes utilisateurs (création, droits), configure les promotions et tient à jour le référentiel officiel des compétences.

### Répartition fonctionnelle

### Application Légère (Web — PHP / HTML / CSS / MariaDB)
* **Cible :** Étudiants, Tuteurs, Professeurs.
* **Justification :** L'étudiant et les encadrants doivent pouvoir se connecter depuis n'importe quel poste ou appareil sans installation préalable.
* **Périmètre fonctionnel :**
  * Authentification et gestion de profil.
  * Saisie, modification et suppression des missions journalières.
  * Association des compétences du référentiel aux missions.
  * Consultation de l'historique et des jauges de progression des compétences.
  * Consultation et validation des fiches par les tuteurs et enseignants.

### Application Lourde (Desktop — C# .NET / MariaDB)
* **Cible :** Administrateurs et équipe pédagogique.
* **Justification :** Sécurisation des accès administratifs sur poste fixe et prise en charge des traitements lourds (génération massive de documents).
* **Périmètre fonctionnel :**
  * Authentification sécurisée administrateur.
  * Gestion des utilisateurs (étudiants, professeurs, tuteurs).
  * Gestion des classes et des promotions d'examen.
  * Paramétrage des blocs et compétences du référentiel officiel.
  * Moteur d'export lourd : génération en masse des fiches PDF officielles pour les jurys et exports CSV/Excel pour l'administration.

---

## 5. Architecture technique

### Schéma d'architecture applicative

---

## 6. Schémas de conception

### 6.1 Carte mentale des fonctionnalités
![Carte mentale des fonctionnalités](Carte_mentale_des_fonctionnalites.png)
* **Légende :**  
  * **Bleu :** Fonctionnalités du Client Léger (Web)  
  * **Rouge :** Fonctionnalités du Client Lourd (Desktop)  
  * **Mixte :** Module Authentification commun aux deux environnements  

### 6.2 Diagramme des cas d'utilisation (UML)
![Diagramme des cas d'utilisation](UML_StageLog.png)
* **Acteurs modélisés :** Étudiant, Tuteur, Professeur, Administrateur.  
* **Règles appliquées :** Traits pleins simples sans flèche entre les acteurs et les cas d'utilisation ; flèches pointillées orientées pour les relations `<<include>>` (authentification, compétences).

### 6.3 Modélisation de la base de données (MCD / MLD)
![BDD](Schema_de_baseV3.png)
* **Note de conception :** Il n'y a pas d'entité `JOURNAL` distincte. L'entité `MISSION` représente chaque entrée du journal reliée au `STAGE` (relation `comporter 0,n - 1,1`).  
* **Correction normalisation :** L'ancien champ texte `compétences` a été extrait de l'entité `MISSION` et remplacé par une entité `COMPETENCE` (`id_competence`, `code`, `libelle`) reliée par une table d'association `ASSOCIER_ENTREE_COMPETENCE` (relation `0,n - 0,n`).
