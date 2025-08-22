# Application Web de Gestion Collaborative de Projets

## Description
Application web permettant à plusieurs utilisateurs de créer, gérer et suivre des projets et tâches collaboratives, avec gestion des rôles et tableau de bord statistique.

## Technologies
- PHP 8+
- MySQL (PhpMyAdmin)
- HTML/CSS/JS

## Structure du projet
- `index.php` : Point d'entrée de l'application
- `config.php` : Configuration de la base de données
- `src/` : Code métier (contrôleurs, modèles)
- `public/` : Fichiers statiques (CSS, JS, images)

## Installation
1. Cloner le dépôt ou copier les fichiers sur le serveur local.
2. Configurer la base de données via PhpMyAdmin (voir `db_schema.sql`).
3. Modifier les paramètres de connexion dans `config.php`.
4. Accéder à `index.php` via le navigateur sur le réseau local.

## Fonctionnalités principales
- Authentification et gestion des rôles (admin, membre)
- Création/gestion de projets et tâches
- Assignation de tâches
- Suivi d’avancement et commentaires
- Tableau de bord avec statistiques graphiques

## Auteur
À compléter
