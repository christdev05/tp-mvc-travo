# TP Travo

Application PHP MVC pour suivre des chantiers/projets : gestion des projets, membres, mises a jour et decisions avec workflow de validation.

## Stack technique

- PHP (architecture MVC maison)
- MySQL / MariaDB
- Routing interne via `app/Core/Router.php`
- Front via vues PHP + classes utilitaires CSS

## Installation rapide

1. Cloner le projet.
2. Creer une base de donnees nommee `travo`.
3. Importer le schema :
   - `database/schema.sql`
4. Verifier les identifiants DB dans `config/config.php` :
   - `DB_HOST`
   - `DB_NAME`
   - `DB_USER`
   - `DB_PASS`
5. Verifier `BASE_URL` dans `config/config.php` pour correspondre a ton environnement local.

## Comptes de demo

Comptes precharges via `database/schema.sql` :

- `demo@travo.test`
- `validator@travo.test`

Mot de passe pour tous :
- `password123`

## Workflow applicatif

### 1) Authentification

1. Un utilisateur s'inscrit ou se connecte.
2. La session est stockee dans `$_SESSION['auth']`.
3. Les ecrans metier proteges utilisent `requireAuth()` cote controleurs.

### 2) Cycle d'un projet

1. Creation d'un projet (`/projects/create` puis `/projects/store`).
2. Le projet est associe a l'utilisateur createur (`user_id`).
3. Le createur peut modifier/supprimer son projet.
4. Le projet peut contenir :
   - des membres (`project_members`)
   - des updates (`project_updates`)
   - des decisions (`decisions`)
   - des medias (`media`)

### 3) Roles projet

- `member` : membre standard
- `validator` : peut valider/rejeter des decisions
- `manager` : privileges proches de validator

### 4) Workflow des decisions (important)

Statuts disponibles :
- `draft`
- `pending`
- `approved`
- `rejected`
- `cancelled`

Transitions autorisees :
- `draft` -> `pending`, `cancelled`
- `pending` -> `approved`, `rejected`, `cancelled`
- `rejected` -> `draft`
- `approved` -> (final)
- `cancelled` -> (final)

Regles metier principales :
- L'auteur ou un role validateur/manager peut envoyer en `pending`.
- `approved`/`rejected` sont reserves aux validateurs/managers.
- Un auteur ne peut pas s'auto-`approved`/`rejected`.
- Chaque transition ecrit une entree dans `decision_logs`.

## Routes principales

Les routes sont definies dans `config/routes.php`.

- Home : `/`, `/about`
- Auth : `/register`, `/login`, `/logout`, `/account`
- Projets :
  - `GET /projects`
  - `GET /projects/create`
  - `POST /projects/store`
  - `GET /projects/{id}`
  - `GET /projects/{id}/edit`
  - `POST /projects/{id}/update`
  - `POST /projects/{id}/delete`
- Updates :
  - `GET /projects/{id}/updates`
  - `GET /projects/{id}/updates/create`
  - `POST /projects/{id}/updates/store`
- Decisions :
  - `GET /projects/{id}/decisions`
  - `GET /projects/{id}/decisions/create`
  - `POST /projects/{id}/decisions/store`
  - `GET /projects/{id}/decisions/{decisionId}`
  - `POST /projects/{id}/decisions/{decisionId}/update`
  - `POST /projects/{id}/decisions/{decisionId}/transition`
