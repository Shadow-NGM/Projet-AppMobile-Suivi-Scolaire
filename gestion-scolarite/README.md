# 🎓 Scolarité Élite - Système de Gestion Scolaire

##  Description

    Application web de gestion scolaire développée avec Laravel pour la gestion des inscriptions, notes, paiements et classements.

## Membres
    NONGUERMA Ratamalgré Yoan Aristide
    BAGUE Roukiatou

##  Fonctionnalités

    ### Gestionnaire
    - Gestion des élèves (inscription, photo, modification)
    - Gestion des classes et frais de scolarité
    - Gestion des matières
    - Affectation des matières aux classes (coefficients, barèmes)
    - Gestion des enseignants
    - Enregistrement des paiements et génération de reçus PDF
    - Tableau de bord financier (frais attendus vs collectés, impayés)
    - Relevés de notes

    ### Enseignant
    - Saisie des notes par élève et par matière
    - Calcul automatique des moyennes (coefficients)
    - Classement des élèves par trimestre avec mentions

## Technologies

- Laravel 12.x, PHP 8.2+
- MySQL
- Blade, HTML5, CSS3
- DomPDF

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate