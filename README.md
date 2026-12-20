# Symfony Fixtures

Application web de démonstration réalisée avec Symfony. Elle permet de consulter et de gérer un catalogue de livres associés à des auteurs. Le projet illustre notamment l’utilisation de Doctrine ORM, des relations entre entités et des fixtures de données.

**Démo en ligne :** [latlux-aa28337b8778.herokuapp.com](https://latlux-aa28337b8778.herokuapp.com/)

## Fonctionnalités

- Affichage de la liste des livres et consultation d’un livre.
- Création, modification et suppression de livres.
- Association d’un ou plusieurs auteurs à un livre (relation plusieurs-à-plusieurs).
- Génération de données de démonstration : 10 auteurs et 50 livres.
- Identifiants UUID version 7 pour les livres.

> Les liens de recherche et de connexion visibles dans la navigation sont des éléments d’interface et ne correspondent pas à des fonctionnalités implémentées.

## Technologies

- PHP 8.2 ou supérieur
- Symfony 7.4
- Doctrine ORM et Doctrine Migrations
- Twig
- Symfony AssetMapper et Importmap
- MySQL/MariaDB (la migration fournie utilise une syntaxe MySQL)
- Faker et FakerRestaurant pour les fixtures

## Prérequis

- PHP 8.2+ avec les extensions `ctype`, `iconv` et `mbstring`.
- Composer.
- Une base MySQL ou MariaDB accessible depuis l’application.
- Symfony CLI, recommandé pour lancer le serveur de développement.

## Installation

1. Installer les dépendances PHP :

    ```bash
    composer install
    ```

2. Configurer la connexion à la base dans un fichier `.env.local` à la racine du projet. Exemple à adapter à votre environnement :

    ```dotenv
    APP_ENV=dev
    APP_SECRET=changez-cette-valeur
    DATABASE_URL="mysql://utilisateur:mot_de_passe@127.0.0.1:3306/symfony_fixtures?serverVersion=8.0.32&charset=utf8mb4"
    ```

    Pour MariaDB, indiquez la version de votre serveur dans le paramètre `serverVersion`. Gardez les vrais identifiants dans `.env.local` et ne les committez pas.

3. Créer la base et exécuter les migrations :

    ```bash
    php bin/console doctrine:database:create
    php bin/console doctrine:migrations:migrate
    ```

4. Charger les données de démonstration (optionnel) :

    ```bash
    php bin/console doctrine:fixtures:load
    ```

    Cette commande vide les données existantes avant de charger les fixtures. N’utilisez pas l’option `--append` si vous souhaitez éviter d’ajouter des données aux enregistrements déjà présents.

## Lancer l’application

Avec Symfony CLI :

```bash
symfony server:start
```

Puis ouvrez l’adresse indiquée dans le terminal (généralement `https://127.0.0.1:8000`).

La page d’accueil est disponible sur `/` et le catalogue des livres sur `/book`.

## Commandes utiles

```bash
# Vérifier les routes déclarées
php bin/console debug:router

# Vérifier la configuration de Doctrine
php bin/console doctrine:schema:validate

# Régénérer les fichiers d’autoload Composer
composer dump-autoload
```

## Structure du projet

```text
src/
├── Controller/       # Contrôleurs de l’accueil et du catalogue
├── DataFixtures/     # Données initiales d’auteurs et de livres
├── Entity/           # Entités Author et Book
├── Form/             # Formulaire de gestion des livres
└── Repository/       # Requêtes Doctrine
migrations/           # Migrations de base de données
templates/            # Templates Twig
assets/               # JavaScript et feuilles de style
config/               # Configuration Symfony et Doctrine
```

## Modèle de données

- `Author` possède un identifiant numérique et un nom.
- `Book` possède un UUID v7 et un titre.
- Les auteurs et les livres sont liés par une relation plusieurs-à-plusieurs : un livre peut avoir plusieurs auteurs et un auteur peut être associé à plusieurs livres.

## Déploiement

Le projet contient un `Procfile` prévu pour un déploiement Heroku avec Apache/PHP. Sa tâche de release compile les assets et applique les migrations. Configurez les variables d’environnement et la base de données de la plateforme avant le déploiement.
