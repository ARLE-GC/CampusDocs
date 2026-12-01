
# CampusDocs

Application Web sécurisée de gestion de documents pédagogiques.

## Projet académique

- Établissement : ESATIC
- Formation : Licence 2 CSIA
- ECUE : Sécurité du Web
- Année universitaire : 2026-2027

## Objectif

Permettre aux étudiants de consulter les ressources pédagogiques
et aux enseignants de publier et gérer leurs ressources.

## Technologies

- Ubuntu Server 24.04 LTS
- Apache HTTP Server 2.4
- PHP 8.3
- MySQL 8.0
- HTML5, CSS3 et JavaScript
- Git et GitHub

## Profils

- ADMIN : gestion des comptes, enseignements et affectations.
- ENSEIGNANT : gestion de ses propres publications.
- ETUDIANT : consultation des ressources autorisées.

## Architecture

- app/ : logique applicative
- public/ : point d'entrée Web
- database/ : schéma et données fictives
- scripts/ : scripts d'administration
- storage/ : journaux et fichiers internes
- tests/ : vérifications
- docs/ : documentation et sécurité

## Installation

Les instructions détaillées seront ajoutées
au fur et à mesure du développement.

## Sécurité

Le projet prévoit notamment :

- Requêtes SQL préparées avec PDO.
- Protection contre les injections SQL.
- Protection contre les XSS.
- Jetons CSRF.
- Gestion sécurisée des sessions.
- Contrôle des autorisations côté serveur.
- Déploiement HTTPS.

## Données

Uniquement des comptes et données fictifs.
Aucun secret personnel ne doit être publié.
