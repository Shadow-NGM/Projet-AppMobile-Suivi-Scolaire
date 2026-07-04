# 🎓 ChildSchool - Système de Gestion Scolaire

## Description

Application web de gestion scolaire développée avec Laravel pour la gestion des inscriptions, notes, paiements et classements.

Application mobile de suivi scolaire développée avec Android Studio destinée aux parents des élèves

## Membres
    NONGUERMA Ratamalgré Yoan Aristide
    BAGUE Roukiatou

### Fonctionnalités
-------Application web--------: 

   ## Gestionnaire
        - Gestion des élèves (inscription, photo, modification)
        - Gestion des classes et frais de scolarité
        - Gestion des matières
        - Affectation des matières aux classes (coefficients, barèmes)
        - Gestion des enseignants
        - Enregistrement des paiements et génération de reçus PDF
        - Tableau de bord financier (frais attendus vs collectés, impayés)
        - Relevés de notes
        - Gestion des absences(justifications)
        - Gestion des annonces & notifications
        - Création de compte parent lors de l'inscription de l'enfant
        - Gestion des comptes parents/tuteurs : 
            . Liaison multiple : Un enfant peut être suivi par plusieurs parents/tuteurs
            . Retrait d'accès : Retirer l'accès d'un parent à un enfant
            . Réinvitation : Recréer un compte en cas d'oubli de mot de passe

        ## Enseignant
        - Saisie des notes par élève et par matière
        - Calcul automatique des moyennes (coefficients)
        - Classement des élèves par trimestre avec mentions
        - Vérifie la présence(matin ou apres-midi) des élèves en faisant l'appel(absent ou présent)

    -------------Application mobile------------:
   ## Parent
        - Changement de mot de passe obligatoire par le parent lors de sa premiere connexion
        - Le parent peut voir l'ensemble de ses enfants inscrits
        - Le parent peut consulter les dernieres notes ainsi que le classement(rang + moyenne + moyenne annuelle) par trimeste de son enfant
        - Le parent a une vue globale sur le montant total à verser comme frais de scolarité pour l'ensemble de ses enfants
        - On a la réception d'annonces de la part de l'école depuis l'icône des annonces
        - Le parent peut voir les absences totales des ses enfants
        - On a le téléchargement de reçus de paiements
        - On a aussi l'édition du profil parent(mot de passe de connexion)
        - Gestion des accès : Un parent peut être retiré de la liste des tuteurs d'un enfant par le gestionnaire
        - Le parent a la possibilité de modifier son mot de passe

## 📋 Règles de Gestion - Comptes Parents/Tuteurs

- **Principe** : Un enfant peut avoir plusieurs parents/tuteurs (père, mère, tuteur légal)
- **Création** : Un compte parent créé lors de l'inscription d'un enfant par le gestionnaire
- **Oubli de mot de passe** : Le gestionnaire retire le compte puis le recrée pour un nouveau mot de passe

## Technologies
   # Applicaton web:
    - Laravel 12.x, PHP 8.2+
    - MySQL
    - Blade, HTML5, CSS3
    - DomPDF
   
   # Application mobile:
    - kotlin 7.0
    - retrofit:2.9.0
    - BOM(material-icons-extended)
    - OkHttp(okhttp:4.12.0)
    - coil-compose:2.6.0  //images

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate                    