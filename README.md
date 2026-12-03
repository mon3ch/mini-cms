# Mini-CMS

## Description

Mini-CMS est un projet fil rouge réalisé pour l'Atelier Framework Côté Serveur (Laravel 12, PHP 8.3+), en 3e année MDW à l'ISET Sidi Bouzid.
Il évolue d'un site de publication vers un back-office à rôles et une API JSON protégée par Sanctum.
Le dépôt contient les fonctionnalités, les tests Pest et les captures réalisées pendant les sessions.

## Fonctionnalités

- Pages d'accueil, À propos, archives annuelles, catégories, tags et détail d'article.
- Liste publique paginée, recherche et affichage des articles publiés.
- Création, modification, publication et suppression des articles, avec validation en français.
- Relations articles/auteurs/catégories/tags, chargées à l'avance pour éviter les requêtes N+1.
- Authentification par session, option « Se souvenir de moi », page « Mes articles », rôles auteur/administrateur et back-office des taxonomies.
- Pages d'erreur 403, 404 et 503 adaptées au site; mode lecture seule pour les écritures.
- API JSON de lecture, filtres par catégorie et tag, ressources JSON, authentification Sanctum et écritures protégées par `PostPolicy`.
- Tests Pest pour les pages, les relations, les autorisations, l'authentification et l'API.

## Installation

Prérequis : PHP 8.3+, Composer 2, Node.js LTS, npm et Git. PHP doit inclure notamment `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl` et `fileinfo`.

### Bash

```bash
git clone https://github.com/mon3ch/mini-cms.git
cd mini-cms
composer install
npm install
npm run build
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
composer run dev
```

### PowerShell

```powershell
git clone https://github.com/mon3ch/mini-cms.git
cd mini-cms
composer install
npm install
npm run build
copy .env.example .env
php artisan key:generate
if (-not (Test-Path database\database.sqlite)) {
    New-Item database\database.sqlite -ItemType File
}
php artisan migrate:fresh --seed
composer run dev
```

Ouvrez ensuite http://localhost:8000. `composer run dev` démarre le serveur et Vite; l'adresse de l'application est le port 8000, pas celui de Vite.

## Comptes de test

Tous les comptes du seeder ont le mot de passe `password`.

| Rôle | Adresse e-mail | Mot de passe |
|---|---|---|
| Administrateur | `test@example.com` | `password` |
| Auteur | `author@example.com` | `password` |
| Auteur | `author2@example.com` | `password` |

Pour repartir des données de démonstration, `php artisan migrate:fresh --seed` recrée la base. Cette commande efface les données de la base configurée.

## API

Toutes les réponses d'erreur sont en JSON lorsque l'en-tête `Accept: application/json` est envoyé.

### Endpoints

| Méthode | URI | Accès | Description |
|---|---|---|---|
| GET | `/api/posts` | Public | Articles publiés, paginés; filtres `per_page`, `category` et `tag`. |
| GET | `/api/posts/{post}` | Public | Détail d'un article; le corps complet est inclus. |
| POST | `/api/login` | Public | Vérifie les identifiants et renvoie un jeton Sanctum. |
| POST | `/api/logout` | Bearer | Révoque le jeton de la requête. |
| POST | `/api/posts` | Bearer | Crée un article pour l'utilisateur du jeton. |
| PUT/PATCH | `/api/posts/{post}` | Bearer | Modifie un article autorisé. |
| DELETE | `/api/posts/{post}` | Bearer | Supprime un article autorisé. |
| GET | `/api/categories` | Public | Catégories et nombre d'articles publiés. |
| GET | `/api/categories/{category}` | Public | Une catégorie et son nombre d'articles publiés. |
| GET | `/api/tags` | Public | Tags et nombre d'articles publiés. |
| GET | `/api/tags/{tag}` | Public | Un tag et son nombre d'articles publiés. |
| GET | `/api/user` | Bearer | Profil associé au jeton. |

La liste des articles utilise `per_page` (1 à 50, 5 par défaut). `category` et `tag` acceptent des slugs existants; les liens de pagination conservent les filtres. Les réponses des listes paginées comprennent `data`, `links` et `meta`.

### Authentification par jeton

Envoyez `POST /api/login` avec l'adresse e-mail et le mot de passe. La réponse `201` contient un jeton à transmettre sur chaque route protégée avec l'en-tête `Authorization: Bearer VOTRE_JETON`. Le jeton en clair est affiché une seule fois; la base ne conserve que son empreinte. `POST /api/logout` révoque le jeton courant (réponse `204`).

### Codes d'erreur

| Code | Signification |
|---|---|
| `401` | Jeton absent, invalide ou révoqué sur une route protégée. |
| `403` | La Policy interdit l'action, par exemple la modification de l'article d'un autre auteur. |
| `404` | Article, catégorie ou tag inexistant. |
| `422` | Identifiants invalides, paramètres de filtre inconnus ou données de formulaire invalides. |

Les messages de validation sont en français. Un article brouillon non autorisé renvoie `403`.

### Exemple curl.exe

Connectez-vous pour obtenir un jeton, puis remplacez `VOTRE_JETON` par sa valeur. Cette requête révoque ce jeton et répond `204` sans corps :

```powershell
curl.exe -X POST -H "Accept: application/json" -H "Authorization: Bearer VOTRE_JETON" http://localhost:8000/api/logout
```

### Captures d'écran

#### Session 01

![Page d'accueil de Mini-CMS](screenshots/s01-accueil.png)

![Liste des routes](screenshots/s01-route-list.png)

#### Sessions 02 à 06

![Page À propos](screenshots/s02-a-propos.png)

![Accueil avec le layout](screenshots/s03-accueil.png)

![Liste des articles](screenshots/s03-articles.png)

![Détail d'un article](screenshots/s03-article.png)

![Articles de la session 04](screenshots/s04-articles.png)

![Liste paginée des articles](screenshots/s05-articles.png)

![Formulaire avec erreurs de validation](screenshots/s05-formulaire.png)

![Modification d'un article](screenshots/s06-modification.png)

![Confirmation de suppression](screenshots/s06-suppression.png)

#### Sessions 07 à 10

![Liste des articles avec catégories, auteurs et tags](screenshots/s07-liste-relations.png)

![Détail d'un article avec tags et articles similaires](screenshots/s07-detail-tags.png)

![Formulaire des relations](screenshots/s08-formulaire-relations.png)

![Page d'une catégorie](screenshots/s08-page-categorie.png)

![Message après la création d'un article](screenshots/s09-message-flash.png)

![Article introuvable](screenshots/s09-article-introuvable.png)

Le back-office des catégories et des tags, les validations en français et les pages 404/503 sont également implémentés.

#### Sessions 12 à 15

![Accès administrateur refusé à un auteur](screenshots/s12-admin-interdit.png)

![Menu sans les liens réservés à l'administrateur](screenshots/s12-menu-auteur.png)

![Réponse paginée de GET /api/posts](screenshots/s13-api-liste.png)

![Erreur 422 de validation JSON](screenshots/s13-api-422.png)

![Réponse API 201 à la création d'un article](screenshots/s14-api-201.png)

![Réponse API 403 en modifiant l'article d'un autre auteur](screenshots/s14-api-403.png)

### Choix d'architecture

#### Pourquoi les écritures de l'API passent par PostPolicy

La Policy est la règle d'autorisation partagée par le site et l'API. Une seule décision détermine si l'auteur peut modifier ou supprimer un article; le jeton prouve l'identité, mais ne donne pas de droits supplémentaires. Cela évite qu'un client API contourne les permissions appliquées au site.

#### Pourquoi preventLazyLoading est activé

`Model::preventLazyLoading(! app()->isProduction())` rend visibles les relations oubliées en développement. Sans chargement anticipé, afficher la catégorie et les tags de chaque article d'une liste peut exécuter une requête supplémentaire par article (problème N+1). Les contrôleurs chargent ces relations avec `with()`; l'option désactivée en production ne fait pas échouer le site pour cette vérification de développement.

#### Pourquoi l'API utilise des jetons et non la session

Les routes API sont sans état et ne s'appuient pas sur la session du site. Un script, Postman ou une application mobile présente un jeton Bearer dans chaque requête protégée. Sanctum permet de révoquer le jeton courant sans déconnecter les autres appareils de l'utilisateur.
