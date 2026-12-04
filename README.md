# API de prêt de matériel scientifique

## Description

Cette API REST permet de gérer le prêt et la consultation de matériel scientifique.

Elle permet aux utilisateurs authentifiés de créer et de gérer les matériels dont ils sont responsables.

Chaque matériel appartient à une catégorie et peut posséder plusieurs caractéristiques.

L'API utilise Laravel, Sanctum et SQLite pour gérer les données et sécuriser les opérations.

Les utilisateurs peuvent consulter les matériels publiquement et effectuer des opérations protégées après authentification.

## Les quatre modèles principaux

| Modèle            | Rôle dans l'application                                     |
| ----------------- | ----------------------------------------------------------- |
| User              | Représente l'utilisateur qui crée et gère ses matériels.    |
| Materiel          | Ressource principale représentant un matériel scientifique. |
| CategorieMateriel | Regroupe les matériels par catégorie.                       |
| Caracteristique   | Représente les caractéristiques associées aux matériels.    |

## Installation

### Bash

```bash
git clone https://github.com/raniabn149-rgb/api-pret-materiel-scientifique.git
cd api-pret-materiel-scientifique

composer install

cp .env.example .env
php artisan key:generate

touch database/database.sqlite

php artisan migrate:fresh --seed
php artisan test
```

### PowerShell

```powershell
git clone https://github.com/raniabn149-rgb/api-pret-materiel-scientifique.git
cd api-pret-materiel-scientifique

composer install

Copy-Item .env.example .env
php artisan key:generate

New-Item -ItemType File -Force database/database.sqlite

php artisan migrate:fresh --seed
php artisan test
```

Pour utiliser SQLite, vérifier dans le fichier `.env` :

```env
DB_CONNECTION=sqlite
```

### Démarrer le serveur

```bash
php artisan serve
```

L'API est disponible à l'adresse :

`http://127.0.0.1:8000`

## Comptes de test

Les comptes suivants sont créés automatiquement par le seeder.

| Utilisateur | Email                  | Mot de passe |
| ----------- | ---------------------- | ------------ |
| Admin       | admin@example.com      | password123  |
| Technicien  | technicien@example.com | password123  |

Ces comptes sont destinés uniquement aux tests locaux.

## Endpoints

Base URL : `http://127.0.0.1:8000/api`

| Méthode   | Endpoint                    | Description                            | Authentification  |
| --------- | --------------------------- | -------------------------------------- | ----------------- |
| POST      | `/register`                 | Inscription d'un utilisateur           | Non               |
| POST      | `/login`                    | Connexion et génération d'un jeton     | Non               |
| POST      | `/logout`                   | Déconnexion et révocation du jeton     | Oui               |
| GET       | `/user`                     | Informations de l'utilisateur connecté | Oui               |
| GET       | `/materiels`                | Liste paginée des matériels            | Non               |
| GET       | `/materiels/{id}`           | Détails d'un matériel                  | Non               |
| POST      | `/materiels`                | Création d'un matériel                 | Oui               |
| PUT/PATCH | `/materiels/{id}`           | Modification d'un matériel             | Oui, propriétaire |
| DELETE    | `/materiels/{id}`           | Suppression d'un matériel              | Oui, propriétaire |
| GET       | `/categorie-materiels`      | Liste des catégories                   | Non               |
| GET       | `/categorie-materiels/{id}` | Détails d'une catégorie                | Non               |
| GET       | `/caracteristiques`         | Liste des caractéristiques             | Non               |
| GET       | `/caracteristiques/{id}`    | Détails d'une caractéristique          | Non               |

### Filtrage

**1. Filtrer les matériels par catégorie**

```text
GET /api/materiels?categorie_materiel=materiel-optique
```

**2. Filtrer les matériels par caractéristique**

```text
GET /api/materiels?caracteristique=electrique
```

**3. Filtrer les catégories par catégorie parente**

```text
GET /api/categorie-materiels?parent_id=3
```

La valeur utilisée pour les filtres par catégorie et caractéristique est leur slug.

Le filtre `parent_id` utilise l'identifiant de la catégorie parente.

## Authentification par jeton

L'API utilise Laravel Sanctum pour protéger les opérations d'écriture.

Les étapes d'authentification sont :

1. Envoyer une requête POST vers `/api/login` avec l'email et le mot de passe.
2. Récupérer le jeton retourné dans la réponse JSON.
3. Ajouter ce jeton dans l'en-tête `Authorization` des requêtes protégées.

Format :

```text
Authorization: Bearer <token>
```

La déconnexion utilise `/api/logout` et révoque le jeton courant.

## Codes d'erreur HTTP

| Code HTTP | Signification                                 |
| --------- | --------------------------------------------- |
| 200       | Requête réussie                               |
| 201       | Ressource créée                               |
| 204       | Opération réussie sans contenu                |
| 401       | Utilisateur non authentifié ou jeton invalide |
| 403       | Accès interdit                                |
| 404       | Ressource introuvable                         |
| 422       | Erreur de validation des données              |

## Exemple curl.exe

Exemple de création d'un matériel avec authentification :

```cmd
curl.exe -i -X POST http://127.0.0.1:8000/api/materiels -H "Accept: application/json" -H "Content-Type: application/json" -H "Authorization: Bearer <token>" -d "{\"nom\":\"Microscope de test\",\"description\":\"Matériel scientifique\",\"marque\":\"Test\",\"numero_inventaire\":\"INV-EXEMPLE-001\",\"quantite\":2,\"date_acquisition\":\"2026-12-04\",\"disponible\":true,\"categorie_materiel_id\":1,\"caracteristiques\":[3,5]}"
```

Remplacer `<token>` par le jeton obtenu après connexion.

Ne jamais publier un vrai jeton dans le README ou sur GitHub.

## Collection Postman

La collection Postman est exportée au format Collection v2.1 dans :

`docs/postman/api-pret-materiel-scientifique.postman_collection.json`

Elle utilise les variables suivantes :

-   `base_url` : adresse de l'API, par exemple `http://127.0.0.1:8000/api`.
-   `token` : jeton obtenu après connexion.

La requête de connexion enregistre automatiquement le jeton dans la variable `token`.

Les requêtes protégées utilisent ce jeton avec l'authentification Bearer.

Aucun vrai jeton ne doit être conservé dans le fichier exporté.

## Choix d'architecture

### 1. Pourquoi la ressource principale appartient-elle à l'utilisateur, et que protège la Policy ?

La ressource principale de notre API est le matériel scientifique, car c'est l'élément que l'utilisateur crée et gère.

Chaque matériel est associé à un utilisateur grâce à la relation `user_id`.

La `MaterielPolicy` protège les opérations de modification et de suppression. Elle vérifie que l'utilisateur connecté est bien le propriétaire du matériel.

Par exemple, un technicien ne peut pas modifier ou supprimer le matériel créé par un autre utilisateur.

### 2. À quel besoin réel d'un utilisateur de l'API répond le filtre ?

Le filtre par catégorie permet à l'utilisateur de retrouver rapidement les matériels qui l'intéressent sans parcourir toute la liste.

Par exemple, un utilisateur qui cherche un microscope ou un autre équipement optique peut afficher uniquement les matériels de la catégorie « Matériel optique » avec le slug `materiel-optique`.

Les filtres par caractéristique et par catégorie parente facilitent également la recherche et rendent la consultation de l'API plus pratique.

### 3. Quelle requête produirait un problème N+1 sans with(), et comment l'avez-vous évité ?

La requête GET `/api/materiels` retourne une liste paginée de matériels avec leur catégorie et leurs caractéristiques.

Sans chargement anticipé, Laravel pourrait exécuter une requête supplémentaire pour récupérer la catégorie et les caractéristiques de chaque matériel.

Cela provoquerait un problème N+1 et augmenterait le nombre de requêtes à la base de données.

Nous avons évité ce problème avec le chargement anticipé :

```php
$query = Materiel::with([
    'categorieMateriel',
    'caracteristiques',
]);
```

Nous avons également activé `Model::preventLazyLoading(! app()->isProduction())` dans `AppServiceProvider` pour détecter les chargements paresseux pendant le développement et les tests.

Cette solution améliore les performances et permet de détecter plus facilement les problèmes de chargement des relations.

## Captures d'écran

### Liste des matériels

![Liste des matériels](docs/screenshots/liste-materiels.png)

### Filtrage par catégorie

![Filtrage par catégorie](docs/screenshots/filtre-categorie.png)

### Authentification

![Authentification](docs/screenshots/authentification.png)

### Tests Laravel

![Tests Laravel](docs/screenshots/tests-laravel.png)

## Captures d'écran

### 1. Liste des matériels

![Liste des matériels](docs/screenshots/01-liste-materiels.png)

### 2. Filtrage par catégorie

![Filtrage par catégorie](docs/screenshots/02-filtre-categorie.png)

### 3. Authentification

![Authentification](docs/screenshots/03-authentification.png)

### 4. Tests Laravel

![Tests Laravel](docs/screenshots/04-tests-laravel.png)
