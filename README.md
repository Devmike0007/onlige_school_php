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
