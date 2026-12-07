# Brico Stock

Application web de gestion du matériel d’un atelier : inventaire des outils, suivi de leur disponibilité et historique des mouvements.

## Fonctionnalités

- Gestion des outils, catégories, chantiers et comptes.
- Suivi du statut de chaque outil : **En stock** ou **Emprunté**.
- Enregistrement des sorties et retours, avec l’utilisateur et la date.
- Codes-barres internes **Code 128**, générés automatiquement et imprimables depuis la fiche de l’outil.
- Lecture avec une douchette USB configurée comme clavier.
- Tableau de bord et espace d’administration avec gestion des rôles.

Les mouvements changent le statut d’un outil, pas une quantité de stock.

## Technologies

- PHP 8.2+
- Symfony 7.4
- Doctrine ORM et Doctrine Migrations
- MariaDB ou MySQL
- Twig et Bootstrap 5

## Installation locale

### Prérequis

- PHP 8.2 ou ultérieur, avec `ctype`, `iconv`, `mbstring` et `pdo_mysql`.
- Composer 2.
- MariaDB ou MySQL.
- Symfony CLI si vous souhaitez utiliser `symfony server:start` (facultatif avec Apache/XAMPP).

### 1. Installer les dépendances

À la racine du projet :

```bash
composer install
```

### 2. Configurer la base de données

Créez une base de données, par exemple :

```sql
CREATE DATABASE brico_stock
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
```

Créez `.env.local` à partir de `.env` si ce fichier n’existe pas, puis définissez `DATABASE_URL` avec les identifiants de votre base :

```dotenv
DATABASE_URL="mysql://brico_user:change_me@127.0.0.1:3306/brico_stock?serverVersion=10.4.32-MariaDB&charset=utf8mb4"
```

Remplacez les valeurs d’exemple par votre configuration. Adaptez `serverVersion` à votre version de MySQL ou MariaDB et encodez les caractères spéciaux du mot de passe dans l’URL. Le fichier `.env.local` est ignoré par Git : ne publiez pas vos identifiants.

En production, fournissez `DATABASE_URL` et un `APP_SECRET` propre au déploiement via la configuration du serveur, et activez `APP_ENV=prod`.

### 3. Créer le schéma

```bash
php bin/console doctrine:migrations:migrate
```

### 4. Créer le premier compte administrateur

Démarrez l’application, puis ouvrez `/installation`. Cette page n’est disponible que tant qu’aucun compte n’existe. Elle permet de créer le premier administrateur.

Pour le développement local, vous pouvez démarrer le serveur Symfony avec :

```bash
symfony server:start
```

Avec XAMPP ou un autre serveur Apache, configurez le document root du site vers le dossier `public/`.

## Utilisation

### Sortie et retour par code-barres

1. Ouvrez **Mouvements → Scanner un mouvement**.
2. Choisissez **Sortie** pour emprunter un outil ou **Entrée** pour enregistrer son retour.
3. Scannez l’étiquette. La douchette doit fonctionner comme un clavier ; configurez-la pour envoyer `Entrée` après la lecture si cette option est disponible.

Une sortie fait passer l’outil à **Emprunté** ; un retour le remet **En stock**. Le système refuse une sortie d’un outil déjà emprunté ou le retour d’un outil déjà en stock.

Chaque nouvel outil reçoit un code interne au format `OUTIL-000123`. Ouvrez sa fiche pour imprimer l’étiquette Code 128. Les utilisateurs connectés peuvent enregistrer des mouvements ; le rôle **Gestionnaire d’atelier** permet également de gérer les outils, les chantiers et l’historique.

### Rôles

| Rôle | Accès |
| --- | --- |
| Administrateur | Gestion des comptes et accès administrateur aux espaces de l’application |
| Gestionnaire d’atelier | Gestion des outils, chantiers et historique des mouvements |
| Utilisateur | Consultation et enregistrement des sorties et retours par scan |

## Données de démonstration

En environnement de développement ou de test, vous pouvez charger des comptes et des données d’exemple :

```bash
php bin/console app:demo:load
```

La commande est idempotente et refuse de s’exécuter en production. Elle ne modifie pas les comptes déjà présents ; les identifiants temporaires des comptes nouvellement créés sont affichés dans la console.

| Rôle | Adresse de démonstration |
| --- | --- |
| Administrateur | `admin.demo@brico-stock.local` |
| Gestionnaire d’atelier | `gestionnaire.demo@brico-stock.local` |
| Utilisateur | `equipe.demo@brico-stock.local` |

N’utilisez pas les comptes ni les données de démonstration en production.

## Vérifications

```bash
php bin/console lint:container
php bin/console doctrine:schema:validate
php bin/phpunit
```

Le projet utilise PHPUnit, mais le répertoire `tests/` ne contient pas encore de scénarios de test.

## Licence

Le projet est actuellement déclaré propriétaire dans `composer.json`. Aucune licence open source n’est fournie pour le moment.
