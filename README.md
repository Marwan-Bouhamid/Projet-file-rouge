# Plateforme Cinéma — Projet Fil Rouge

Projet pédagogique réalisé dans le cadre de la formation **Solicode Tanger**. La **Plateforme Cinéma** est une application web responsive qui permet de découvrir les films à l'affiche, consulter les séances, réserver des places et partager des avis.

> **Sprint 0 — travail autonome assisté par IA.** Les besoins produit de ce dépôt sont des hypothèses de travail marquées `[À CONFIRMER]` tant qu'ils n'ont pas été validés par un Product Owner et de vrais utilisateurs.

## Vision en une phrase

Permettre à un spectateur de trouver rapidement un film, une séance et une salle, puis de préparer sa sortie au cinéma depuis un ordinateur ou un smartphone.

## Acteurs

- **Visiteur** : parcourt les films, les séances et les avis sans compte.
- **Membre** : réserve une place, gère ses favoris et publie des avis.
- **Administrateur** : gère le catalogue, les salles, les séances et modère les avis.

## Fonctionnalités prévues

- Consulter les films à l'affiche et les films prochainement disponibles.
- Rechercher un film par titre et filtrer par genre, format et ville.
- Consulter la fiche d'un film et ses séances à venir.
- Réserver une séance et retrouver ses réservations.
- Ajouter un film à ses favoris et rédiger un avis modéré.
- Administrer les films, les salles, les séances et les avis.

## Stack technique

- **Backend** : Laravel 13 sous PHP 8.5.
- **Base de données** : MySQL 8.0 (`cinema_plateforme` en développement, `cinema_plateforme_test` pour les tests).
- **Frontend cible** : Blade, Tailwind CSS v4, Preline UI et Alpine.js.
- **Tests** : PHPUnit 12 avec `php artisan test`.
- **Outils** : Composer, Node.js, Vite, Git et GitHub.

## Structure du dépôt

- `docs/` : cadrage, produit, analyse et conception.
- `scrum/` : Product Backlog.
- `sprints/` : procès-verbal de revue et rétrospective du Sprint 0.
- `src/` : application Laravel 13 (socle technique du Sprint 0).

## Démarrage rapide

Prérequis : PHP 8.5, Composer, MySQL 8.0 et Node.js.

```bash
cd src
composer install
copy .env.example .env
php artisan key:generate
```

1. Créer les deux bases MySQL : `cinema_plateforme` et `cinema_plateforme_test`.
2. Renseigner les identifiants MySQL dans `src/.env` et `src/.env.testing` (adapter `DB_PORT` si le service MySQL standard écoute sur `3306`).
3. Lancer les migrations et les tests :

```bash
php artisan migrate
php artisan test
php artisan serve
```

La route de démonstration est accessible sur `http://127.0.0.1:8000/hello`.

> **Note environnement de vérification :** le service MySQL local sur le port `3306` n'étant pas accessible sans son mot de passe `root`, une instance MySQL 8.0.46 dédiée a été utilisée sur `127.0.0.1:3307` (compte `cinema_app`, bases `cinema_plateforme` et `cinema_plateforme_test`). `src/.env`, `src/.env.testing` et `src/phpunit.xml` sont réglés sur ce port ; pour un MySQL standard, remplacer `3307` par `3306`.

## Documentation

- [Index de la documentation](./docs/README.md)
- [Note de cadrage](./docs/cadrage/note-cadrage.md)
- [Stack technique](./docs/cadrage/stack-technique.md)
- [Vision Produit](./docs/produit/vision-produit.md)
- [Product Backlog](./scrum/product-backlog.md)
- [Carte d'empathie](./docs/analyse/empathie.md)
- [Personas](./docs/analyse/personas.md)
- [User Flow](./docs/conception/user-flow.md)
- [UI Kit](./docs/conception/ui-kit.md)
- [Maquette HTML responsive](./docs/conception/maquettes/index.html)
- [Procès-verbal de Review 0](./sprints/pv-review-0.md)
- [Rétrospective 0](./sprints/retrospective-0.md)

## Équipe

- **Product Owner** : à confirmer `[À CONFIRMER]`.
- **Scrum Master** : Marwan Bouhamid.
- **Équipe de développement** : Marwan Bouhamid, assisté par IA.
