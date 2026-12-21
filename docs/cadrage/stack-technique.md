# Stack technique — Plateforme Cinéma

## 1. Objectif de la stack

La stack doit être simple, standard, testable et maîtrisée par l'équipe de formation. Elle repose sur **Laravel** et **MySQL**, avec des vues Blade et une maquette HTML autonome pour la phase de conception.

## 2. Versions retenues

- **Langage :** PHP 8.5 (version locale observée : PHP 8.5.11).
- **Framework backend :** Laravel 13.
- **Base de données :** MySQL 8.0.
- **Gestionnaire PHP :** Composer 2.10.
- **Frontend cible :** Blade, Tailwind CSS v4, Preline UI, Alpine.js.
- **Compilation :** Vite et Node.js (version locale observée : Node 24.20.0).
- **Tests :** PHPUnit 12.
- **Versionnage :** Git et GitHub.
- **Documentation :** Markdown.

## 3. Environnements et bases MySQL

- **Développement :** fichier `src/.env`, base `cinema_plateforme`.
- **Tests :** fichier `src/.env.testing`, base `cinema_plateforme_test`.
- **Isolation :** la base de test ne contient jamais les données de développement.
- **Connexion :** `DB_CONNECTION=mysql`, hôte `127.0.0.1`, charset `utf8mb4`, compte applicatif dédié `cinema_app`.
- **Port :** `3306` pour le service MySQL standard (valeur de `src/.env.example`). Dans l'environnement de vérification du Sprint 0, le mot de passe `root` du service 3306 n'était pas disponible : une instance MySQL 8.0.46 dédiée a été lancée sur `127.0.0.1:3307` et configurée dans `src/.env`, `src/.env.testing` et `src/phpunit.xml`.
- **Variables de test :** `src/phpunit.xml` force `APP_ENV=testing`, `DB_CONNECTION=mysql` et `DB_DATABASE=cinema_plateforme_test` ; l'hôte, le port et les identifiants de test sont lus dans `src/.env.testing`.
- **Secrets :** les identifiants réels restent locaux dans `src/.env` (ignoré par Git) ; `src/.env.testing` ne contient que le compte de développement local, sans secret de production.

Commandes de création des bases (avec un compte MySQL disposant des droits) :

```sql
CREATE DATABASE IF NOT EXISTS cinema_plateforme CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE DATABASE IF NOT EXISTS cinema_plateforme_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## 4. Organisation du dépôt

- `docs/cadrage/` : note de cadrage et stack.
- `docs/produit/` : vision produit.
- `docs/analyse/` : carte d'empathie et personas.
- `docs/conception/` : user flow, UI Kit, maquette HTML.
- `scrum/` : Product Backlog.
- `sprints/` : revue et rétrospective.
- `src/` : application Laravel 13.

## 5. Choix d'architecture

- **Contrôleurs minces :** les contrôleurs HTTP valident et délèguent la logique métier à des classes Service.
- **Modèles :** Eloquent pour l'accès aux données, sans couche Repository inutile.
- **Validation :** FormRequest pour les requêtes entrantes.
- **Vues :** Blade avec composants réutilisables et Tailwind CSS.
- **Interactions légères :** Alpine.js pour les filtres, le menu mobile et les modales.
- **Sécurité :** authentification Laravel, vérification des rôles, protection CSRF et hachage des mots de passe.

## 6. Stratégie de tests

- `tests/Unit/` : règles isolées, calculs et services sans requête HTTP.
- `tests/Feature/` : routes, pages, formulaires et accès aux données.
- Chaque route créée reçoit un test Feature.
- `php artisan test` doit passer à 100 % avant validation.
- Les tests utilisent `src/.env.testing` et la base `cinema_plateforme_test`.

## 7. Commandes utiles

Depuis `src/` :

```bash
composer install
php artisan key:generate
php artisan migrate
php artisan serve
php artisan test
npm install
npm run build
```

La maquette `docs/conception/maquettes/index.html` s'ouvre directement dans un navigateur, sans installation ni build.

## 8. Conventions de code

- Formatage avec Laravel Pint.
- Noms de méthodes, variables et routes explicites.
- Types de retour et paramètres typés en PHP.
- Commits conventionnels : `feat:`, `fix:`, `test:`, `docs:`, `chore:`.
- Aucun secret ni fichier `.env` réel dans le dépôt Git.

## 9. Points à confirmer

- `[À CONFIRMER]` Hébergement cible et nom de domaine.
- `[À CONFIRMER]` Besoin éventuel d'une API mobile avec Laravel Sanctum.
- `[À CONFIRMER]` Politique de sauvegarde de la base MySQL.
- `[À CONFIRMER]` Outil de suivi des tâches et des User Stories.
