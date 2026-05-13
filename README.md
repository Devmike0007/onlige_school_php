# 🏫 Onligne_School – Plateforme Web pour Parents d'Élèves

## 📌 Description

**Onligne_School** est une plateforme web pensée pour aider les parents à suivre la scolarité de leurs enfants en ligne, sans se déplacer. Depuis leur ordinateur ou téléphone, ils peuvent consulter les résultats, payer les frais, signer les documents scolaires, et échanger avec les enseignants.

---

## 🎨 Maquette (Figma)

La maquette complète du projet a été conçue avec **Figma**. Elle présente l'architecture visuelle du site, les pages principales, les parcours utilisateur et l’interface responsive.

🔗 **Lien vers la maquette Figma** : [Voir la maquette](https://www.figma.com/design/W5hxvVLRDYGI92CaQdESAW/Untitled?node-id=0-1&t=uSjEM8RKaw02LHRH-1)


---

## ⚙️ Fonctionnalités principales

### 🔐 Authentification sécurisée
- Création de compte parent par e-mail
- Connexion/déconnexion sécurisée
- Réinitialisation de mot de passe (option par e-mail)
- Séparation entre pages publiques et espace privé

### 📰 Module "Actualités"
- Création/modification/suppression d’articles par l’administration
- Affichage dynamique des actualités (texte + images)

### 🖼️ Galerie d’images
- Téléversement de photos (événements scolaires)
- Affichage en grille ou carrousel
- Organisation par albums ou catégories

---

## 👥 Public concerné

- **Parents d’élèves** : accès à l’espace personnel pour suivre la scolarité
- **Administration & direction** : gestion du contenu (actus, galerie, etc.)
- **Enseignants** : publication de notes et envoi de messages
- **Visiteurs** : accès aux pages publiques uniquement

---

## 🧱 Technologies utilisées

- **Backend** : PHP
- **Frontend** : HTML, CSS (pur), JavaScript
- **Base de données** : MySQL
- **Versioning** : Git & GitHub

---

## 📄 Pages principales

| Page               | Fonctionnalité principale                                     |
|--------------------|---------------------------------------------------------------|
| Accueil            | Présente l’école, oriente l’utilisateur                       |
| À propos           | Vision, mission, valeurs de l’école                           |
| Équipe pédagogique | Liste les enseignants et responsables                         |
| Actualité          | Présente les événements récents ou à venir                    |
| Connexion          | Permet aux parents d’accéder à leur espace sécurisé           |

---

## 📦 Livrables attendus

- ✅ Code source structuré et propre
- 📚 Documentation d’utilisation
- 📸 Captures d’écran ou vidéo de démonstration

---

## 🎯 Objectifs

Développer un **module fonctionnel, sécurisé et responsive**, avec une interface simple, qui pourra être intégré dans le projet global **Onligne_School**.

---

## 🧑‍💻 Auteur

- **Michee Kayembe**

---

## 🚀 Module Bonus — Environnement VR + IA (MVP 1 mois)

### 🎯 Objectif

Développer une expérience éducative immersive où un professeur tape un prompt, une IA génère une image, et cette image s'affiche dans un environnement VR.

> *"Nous avons développé un système éducatif immersif combinant réalité virtuelle et intelligence artificielle permettant de générer dynamiquement des environnements pédagogiques à partir de simples prompts."*

---

### 🧱 Stack technique

| Couche   | Technologie                        |
|----------|------------------------------------|
| Frontend | HTML / CSS / JS + **A-Frame** (VR) |
| Backend  | **PHP** (API simple + cURL)        |
| IA       | OpenAI Images ou Stability AI      |

---

### 📁 Structure du projet

```
/vr-ia-module
 ├── index.html   ← interface prompt + scène VR
 ├── style.css
 ├── script.js    ← fetch() vers api.php
 └── api.php      ← appel cURL vers API IA
```

---

### 🗓️ Planning 1 mois

| Semaine | Objectif                       | Résultat attendu                      |
|---------|--------------------------------|---------------------------------------|
| S1      | Bases PHP + A-Frame            | Image statique affichée en VR         |
| S2      | Interaction frontend ↔ backend | Communication fetch() ↔ PHP OK        |
| S3      | Intégration API IA             | Image générée par IA depuis un prompt |
| S4      | MVP final + UI                 | Expérience complète et démontrable    |

---

### ⚡ Concepts essentiels

**PHP :** `$_POST` / `$_GET`, `json_decode` / `json_encode`, `cURL`

**JS :** `fetch()`, `document.querySelector("#sky").setAttribute("src", imageUrl)`

**A-Frame :** `<a-scene>`, `<a-sky src="image.jpg">`

---

### 🎁 Bonus (si temps disponible)

- Historique des prompts générés
- Sauvegarde des images
- Mode offline avec images préchargées

---

## 🗄️ Schéma de la Base de Données

La base de données `onligne_schools` contient les tables suivantes pour gérer les utilisateurs, les contenus éducatifs et les fonctionnalités de la plateforme.

### utilisateurs
Table principale pour tous les utilisateurs du système.
- `id_utilisateur` (INT, PRIMARY KEY, AUTO_INCREMENT) : Identifiant unique
- `nom_utilisateur` (VARCHAR(255)) : Nom de l'utilisateur
- `prenom_utilisateur` (VARCHAR(255)) : Prénom de l'utilisateur
- `email_utilisateur` (VARCHAR(255), UNIQUE) : Email unique
- `password_utilisateur` (VARCHAR(255)) : Mot de passe hashé
- `username` (VARCHAR(255), UNIQUE) : Nom d'utilisateur unique
- `token_utilisateur` (VARCHAR(255)) : Token pour l'authentification
- `photo_utilisateur` (VARCHAR(255)) : Chemin vers la photo de profil
- `role_utilisateur` (ENUM: 'admin', 'enseignant', 'responsable', 'eleve') : Rôle de l'utilisateur
- `validation_email_utilisateur` (TINYINT(1), DEFAULT 0) : Email validé ou non
- `created_at` (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP) : Date de création
- `last_login` (DATETIME) : Dernière connexion

### posts
Table pour les articles/actualités.
- `id_post` (INT, PRIMARY KEY, AUTO_INCREMENT) : Identifiant unique
- `image_post` (VARCHAR(255)) : Image associée à l'article
- `titre_post` (VARCHAR(255)) : Titre de l'article
- `date_post` (DATE) : Date de publication
- `description_post` (TEXT) : Contenu de l'article
- `lien_post` (VARCHAR(255)) : Lien optionnel

### galeries
Table pour les galeries d'images.
- `id_galerie` (INT, PRIMARY KEY, AUTO_INCREMENT) : Identifiant unique
- `titre_galerie` (VARCHAR(255)) : Titre de la galerie
- `description_galerie` (TEXT) : Description de la galerie
- `lien_galerie` (VARCHAR(255)) : Lien optionnel

### images_galerie
Table pour les images dans les galeries.
- `id_image` (INT, PRIMARY KEY, AUTO_INCREMENT) : Identifiant unique
- `id_galerie` (INT, FOREIGN KEY vers galeries) : Référence à la galerie
- `chemin_image` (VARCHAR(255)) : Chemin vers l'image

### matieres
Table pour les matières enseignées.
- `id_matiere` (INT, PRIMARY KEY, AUTO_INCREMENT) : Identifiant unique
- `nom_matiere` (VARCHAR(255)) : Nom de la matière
- `description_matiere` (TEXT) : Description de la matière

### annees_scolaires
Table pour les années scolaires.
- `id_annee` (INT, PRIMARY KEY, AUTO_INCREMENT) : Identifiant unique
- `libelle` (VARCHAR(10)) : Libellé de l'année (ex: '2025-2026')

### classes
Table pour les classes.
- `id_classe` (INT, PRIMARY KEY, AUTO_INCREMENT) : Identifiant unique
- `nom_classe` (VARCHAR(255)) : Nom de la classe (ex: '6eme A')
- `niveau` (VARCHAR(50)) : Niveau (ex: '6eme')
- `id_annee` (INT, FOREIGN KEY vers annees_scolaires) : Année scolaire

### eleves
Table pour les élèves.
- `id_eleve` (INT, PRIMARY KEY, AUTO_INCREMENT) : Identifiant unique
- `id_utilisateur` (INT, FOREIGN KEY vers utilisateurs, UNIQUE) : Utilisateur associé
- `id_classe` (INT, FOREIGN KEY vers classes, NULL) : Classe de l'élève
- `numero_eleve` (VARCHAR(50), UNIQUE) : Numéro d'élève
- `sexe` (ENUM: 'M', 'F') : Sexe
- `date_naissance` (DATE) : Date de naissance
- `adresse` (TEXT) : Adresse
- `telephone` (VARCHAR(20)) : Téléphone
- `photo_eleve` (VARCHAR(255)) : Photo de l'élève
- `created_at` (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP) : Date de création

### professeurs
Table pour les professeurs.
- `id_professeur` (INT, PRIMARY KEY, AUTO_INCREMENT) : Identifiant unique
- `id_utilisateur` (INT, FOREIGN KEY vers utilisateurs, UNIQUE) : Utilisateur associé
- `specialite` (VARCHAR(255)) : Spécialité
- `matieres_enseignees` (TEXT) : Matières enseignées
- `photo_professeur` (VARCHAR(255)) : Photo du professeur

### responsables
Table pour les responsables (parents).
- `id_responsable` (INT, PRIMARY KEY, AUTO_INCREMENT) : Identifiant unique
- `id_utilisateur` (INT, FOREIGN KEY vers utilisateurs, UNIQUE) : Utilisateur associé
- `profession` (VARCHAR(255)) : Profession
- `telephone` (VARCHAR(20)) : Téléphone
- `photo_responsable` (VARCHAR(255)) : Photo du responsable

### parent_eleve
Table de liaison entre responsables et élèves.
- `id_responsable` (INT, PRIMARY KEY, FOREIGN KEY vers responsables) : Responsable
- `id_eleve` (INT, PRIMARY KEY, FOREIGN KEY vers eleves) : Élève
- `relation` (VARCHAR(50)) : Relation (ex: 'pere', 'mere')

### cours
Table pour les cours.
- `id_cours` (INT, PRIMARY KEY, AUTO_INCREMENT) : Identifiant unique
- `id_matiere` (INT, FOREIGN KEY vers matieres) : Matière
- `id_professeur` (INT, FOREIGN KEY vers professeurs) : Professeur
- `id_classe` (INT, FOREIGN KEY vers classes) : Classe
- Contrainte UNIQUE sur (id_matiere, id_professeur, id_classe)

### inscriptions
Table pour les inscriptions aux cours.
- `id_inscription` (INT, PRIMARY KEY, AUTO_INCREMENT) : Identifiant unique
- `id_eleve` (INT, FOREIGN KEY vers eleves) : Élève
- `id_cours` (INT, FOREIGN KEY vers cours) : Cours
- `id_annee` (INT, FOREIGN KEY vers annees_scolaires) : Année scolaire
- `date_inscription` (DATE, DEFAULT CURRENT_DATE) : Date d'inscription

### notes
Table pour les notes et résultats.
- `id_note` (INT, PRIMARY KEY, AUTO_INCREMENT) : Identifiant unique
- `id_inscription` (INT, FOREIGN KEY vers inscriptions) : Inscription
- `id_eleve` (INT, FOREIGN KEY vers eleves) : Élève
- `id_cours` (INT, FOREIGN KEY vers cours) : Cours
- `note` (DECIMAL(5,2)) : Note
- `commentaire` (TEXT) : Commentaire
- `date_note` (DATE) : Date de la note
- `type_evaluation` (VARCHAR(50)) : Type d'évaluation (ex: 'devoir', 'examen')

### emplois_du_temps
Table pour les emplois du temps.
- `id_edt` (INT, PRIMARY KEY, AUTO_INCREMENT) : Identifiant unique
- `id_classe` (INT, FOREIGN KEY vers classes) : Classe
- `id_matiere` (INT, FOREIGN KEY vers matieres) : Matière
- `id_professeur` (INT, FOREIGN KEY vers professeurs) : Professeur
- `jour_semaine` (VARCHAR(10)) : Jour de la semaine
- `heure_debut` (TIME) : Heure de début
- `heure_fin` (TIME) : Heure de fin
- `salle` (VARCHAR(50)) : Salle

### documents_officiels
Table pour les documents officiels.
- `id_document` (INT, PRIMARY KEY, AUTO_INCREMENT) : Identifiant unique
- `nom_document` (VARCHAR(255)) : Nom du document
- `chemin_fichier` (VARCHAR(255)) : Chemin vers le fichier
- `id_eleve` (INT, FOREIGN KEY vers eleves) : Élève concerné
- `type_document` (VARCHAR(50)) : Type de document (ex: 'bulletin', 'certificat')
- `date_upload` (DATE, DEFAULT CURRENT_DATE) : Date d'upload

### messages
Table pour la messagerie.
- `id_message` (INT, PRIMARY KEY, AUTO_INCREMENT) : Identifiant unique
- `expediteur` (INT, FOREIGN KEY vers utilisateurs) : Expéditeur
- `destinataire` (INT, FOREIGN KEY vers utilisateurs) : Destinataire
- `sujet` (VARCHAR(255)) : Sujet du message
- `contenu` (TEXT) : Contenu du message
- `date_envoi` (DATETIME, DEFAULT CURRENT_TIMESTAMP) : Date d'envoi
- `lu` (TINYINT(1), DEFAULT 0) : Lu ou non

### paiements_factures
Table pour les paiements et factures.
- `id_paiement` (INT, PRIMARY KEY, AUTO_INCREMENT) : Identifiant unique
- `id_eleve` (INT, FOREIGN KEY vers eleves) : Élève
- `montant` (DECIMAL(10,2)) : Montant
- `description` (VARCHAR(255)) : Description
- `date_echeance` (DATE) : Date d'échéance
- `date_paiement` (DATE) : Date de paiement
- `statut` (ENUM: 'non_paye', 'paye', 'en_retard', DEFAULT 'non_paye') : Statut

### agenda_scolaire
Table pour l'agenda scolaire.
- `id_agenda` (INT, PRIMARY KEY, AUTO_INCREMENT) : Identifiant unique
- `titre` (VARCHAR(255)) : Titre de l'événement
- `description` (TEXT) : Description
- `date_evenement` (DATE) : Date de l'événement
- `id_classe` (INT, FOREIGN KEY vers classes) : Classe concernée
- `cree_par` (INT, FOREIGN KEY vers utilisateurs) : Créé par

### resultats_bulletins
Table pour les résultats et bulletins.
- `id_resultat` (INT, PRIMARY KEY, AUTO_INCREMENT) : Identifiant unique
- `id_eleve` (INT, FOREIGN KEY vers eleves) : Élève
- `id_annee` (INT, FOREIGN KEY vers annees_scolaires) : Année scolaire
- `periode` (VARCHAR(50)) : Période (ex: '1er trimestre')
- `moyenne_generale` (DECIMAL(5,2)) : Moyenne générale
- `commentaires` (TEXT) : Commentaires
- `date_publication` (DATE) : Date de publication

### virtualisation
Table pour la virtualisation/VR.
- `id_virtualisation` (INT, PRIMARY KEY, AUTO_INCREMENT) : Identifiant unique
- `id_utilisateur` (INT, FOREIGN KEY vers utilisateurs) : Utilisateur
- `prompt` (TEXT) : Prompt de l'utilisateur
- `scene_description` (TEXT) : Description de la scène
- `scene_url` (VARCHAR(255)) : URL de la scène VR
- `start_time` (DATETIME) : Heure de début
- `end_time` (DATETIME) : Heure de fin
- `duration` (INT) : Durée en secondes

### Index
- `idx_eleve_classe` sur `eleves(id_classe)`
- `idx_notes_eleve` sur `notes(id_eleve)`
- `idx_messages_dest` sur `messages(destinataire)`
