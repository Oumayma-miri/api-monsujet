# api-logement-etudiant

## Description

Cette API permet aux bailleurs de publier des logements destinés aux étudiants.
Les utilisateurs peuvent consulter les annonces et les filtrer par ville.
Chaque logement appartient à un propriétaire et à une ville, et peut proposer plusieurs équipements.
Les lectures sont publiques; les créations, modifications et suppressions sont protégées par jeton.

## Les quatre rôles

| Rôle | Modèle | Exemple |
|---|---|---|
| Propriétaire | `User` | Un bailleur qui publie ses logements |
| Ressource principale | `Logement` | Une annonce de logement étudiant |
| Ressource parente | `Ville` | Tunis, Sfax, Sousse |
| Étiquette | `Equipement` | Wifi, Parking |

## Installation

À l’invite de création de `database/database.sqlite`, répondre `yes`.

### Bash

```bash
git clone https://github.com/Oumayma-miri/api-monsujet.git
cd api-monsujet
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test
php artisan serve
```

### PowerShell

```powershell
git clone https://github.com/Oumayma-miri/api-monsujet.git
cd api-monsujet
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test
php artisan serve
```

## Comptes de test

- `amine@example.com` / `password`
- `sara@example.com` / `password`

## Endpoints

| # | Méthode | URI | Accès | Codes |
|---:|---|---|---|---|
| 1 | POST | `/api/login` | Public | 201, 422 |
| 2 | GET, HEAD | `/api/logements` | Public | 200 |
| 3 | GET, HEAD | `/api/villes` | Public | 200 |
| 4 | GET, HEAD | `/api/user` | Jeton Sanctum requis | 200, 401 |
| 5 | POST | `/api/logout` | Jeton Sanctum requis | 204, 401 |
| 6 | POST | `/api/logements` | Jeton Sanctum requis | 201, 401, 422 |
| 7 | PUT, PATCH | `/api/logements/{logement}` | Jeton Sanctum et propriétaire requis | 200, 401, 403, 404, 422 |
| 8 | DELETE | `/api/logements/{logement}` | Jeton Sanctum et propriétaire requis | 204, 401, 403, 404 |
| 9 | GET, HEAD | `/api/logements/{logement}` | Public | 200, 404 |
| 10 | GET, HEAD | `/api/villes/{ville}` | Public | 200, 404 |

Le filtre par ville s’utilise avec `GET /api/logements?ville=sfax`.

## Authentification par jeton

`POST /api/login` renvoie un jeton Sanctum dans la propriété `token`.
Pour les routes protégées, transmettre `Authorization: Bearer <token>`.
`POST /api/logout` révoque le jeton utilisé pour la requête.

## Codes d'erreur

- **200** — La requête de lecture ou la modification a réussi.
- **201** — Une ressource a été créée ou un jeton a été émis.
- **204** — L’opération a réussi sans contenu de réponse.
- **401** — L’authentification est absente ou le jeton est invalide ou révoqué.
- **403** — L’utilisateur authentifié n’est pas autorisé à modifier ou supprimer ce logement.
- **404** — Le logement ou la ville demandé n’existe pas.
- **422** — Les données sont invalides ou les identifiants de connexion sont incorrects.

## Exemple curl.exe

Remplacer `<token>` par le jeton obtenu avec `POST /api/login`.

```powershell
$body = @'
{
  "ville_id": 1,
  "titre": "Studio pres de la fac",
  "description": "Studio calme et lumineux.",
  "loyer": 400,
  "surface": 25,
  "nombre_chambres": 1,
  "disponible_le": "2027-01-15",
  "meuble": true,
  "equipements": [1, 2]
}
'@

$body | curl.exe -X POST "http://localhost:8000/api/logements" `
  -H "Accept: application/json" `
  -H "Authorization: Bearer <token>" `
  -H "Content-Type: application/json" `
  --data-binary "@-"
```

## Collection Postman

La collection se trouve dans [docs/postman/api-logement-etudiant.postman_collection.json](docs/postman/api-logement-etudiant.postman_collection.json).
Elle utilise les variables `{{base_url}}` et `{{token}}`.
La requête « Login » enregistre automatiquement le jeton; l’exécuter en premier.

## Choix d'architecture

## Choix d'architecture

### Pourquoi la ressource principale appartient-elle à l'utilisateur, et que protège la Policy ?

Dans la vraie vie, c'est le bailleur qui publie son logement, donc c'est logique que chaque logement appartienne à l'utilisateur qui l'a créé. Le `user_id` est rempli automatiquement dans `store` avec l'utilisateur connecté, le client ne peut pas le choisir. La Policy vérifie que c'est bien le propriétaire avant une modification ou une suppression. Sans elle, Sara pourrait changer le loyer du logement d'Amine ou supprimer son annonce, et les étudiants verraient des fausses informations. Dans ce cas, l'API renvoie 403.

### À quel besoin réel d'un utilisateur de l'API répond le filtre ?

Un étudiant qui est accepté dans une université à Sfax ne cherche pas un logement à Tunis ou à Sousse. Avec `?ville=sfax`, il voit directement les logements de sa ville, sans charger toute la liste et trier lui-même. C'est aussi pratique pour une application mobile qui veut afficher les logements par ville. J'utilise le slug de la ville parce qu'il est lisible dans l'URL et unique.

### Quelle requête produirait un problème N+1 sans with(), et comment l'avez-vous évité ?

La requête `GET /api/logements` affiche pour chaque logement sa ville, son propriétaire et ses équipements. Sans `with()`, Laravel ferait une requête pour la liste, puis trois requêtes en plus pour chaque logement, donc environ 31 requêtes pour une page de 10. Avec `with(['user', 'ville', 'equipements'])`, il n'y a que 4 requêtes, peu importe le nombre de logements. En plus, j'ai activé `preventLazyLoading` dans `AppServiceProvider`, donc si j'oublie une relation, Laravel affiche une erreur en développement et je le vois tout de suite.