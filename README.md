# PrêtTech

Application de gestion de prêt de matériel (Symfony 8).

## Prérequis

- PHP 8.4 ou plus (avec l'extension `pdo_mysql`)
- Composer
- Symfony CLI
- MySQL (par exemple avec WampServer)
- Git

## Installation

### 1. Récupérer le projet

```bash
git clone https://github.com/Yrax/prettech.git
cd prettech
composer install
```

### 2. Configurer la base de données

Démarrer MySQL, puis créer un fichier `.env.local` à la racine du projet :

```
DATABASE_URL="mysql://root:@127.0.0.1:3306/prettech?serverVersion=8.3.0&charset=utf8mb4"
```

Adapter l'utilisateur, le mot de passe, le port et la version de MySQL si besoin.

### 3. Créer la base et les tables

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

### 4. Importer les données de démonstration

Dans phpMyAdmin, sélectionner la base `prettech`, ouvrir l'onglet **SQL**, coller le contenu de `data/demo.sql` et l'exécuter. La base doit être vide avant l'import.

### 5. Lancer l'application

```bash
symfony server:start
```

Ouvrir http://127.0.0.1:8000

## Fonctionnalités

- Gestion du matériel (ajout, modification, suppression) avec filtres
- Création et liste des catégories et des emprunteurs
- Enregistrement des emprunts et des retours
- Liste des emprunts en retard