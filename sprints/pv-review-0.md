# Procès-verbal de Review 0 — Plateforme Cinéma (travail autonome)

## 1. Fiche d'identification

- **Sprint évalué :** Sprint 0 — Cadrage, vision, analyse, maquette et socle Laravel.
- **Date :** 21 décembre 2026.
- **Modalité :** revue technique autonome assistée par IA, sans réunion avec le Product Owner.
- **Participants :** Marwan Bouhamid (Scrum Master / équipe de développement) et l'agent IA.
- **Product Owner :** non présent `[À CONFIRMER]`.
- **Sprint Goal :** produire tous les livrables du Sprint 0 et vérifier le socle Laravel 13 / MySQL / PHPUnit.

## 2. Livrables présentés

- `README.md` : présentation du projet, structure et démarrage rapide.
- `docs/cadrage/note-cadrage.md` : contexte, objectifs SMART, périmètre, acteurs, contraintes et risques.
- `docs/cadrage/stack-technique.md` : stack Laravel 13, PHP 8.5, MySQL 8.0, Blade, Tailwind CSS v4, Preline UI, Alpine.js, PHPUnit 12.
- `docs/produit/vision-produit.md` : Point of View, Product Goal, piliers et indicateurs de succès.
- `scrum/product-backlog.md` : 15 User Stories, 67 points, priorisation MoSCoW, DoR et DoD proposées.
- `docs/analyse/empathie.md` et `docs/analyse/personas.md` : hypothèses marquées `[À CONFIRMER]`, sans faux entretiens.
- `docs/conception/user-flow.md` : parcours visiteur, membre et administrateur.
- `docs/conception/ui-kit.md` : palette, typographie, composants, états et accessibilité.
- `docs/conception/maquettes/index.html` : maquette HTML/CSS/JS autonome et responsive.
- `src/` : socle Laravel 13 avec `HelloWorldController`, `hello.blade.php`, route `/hello` et `HelloWorldTest`.
- `sprints/pv-review-0.md` et `sprints/retrospective-0.md`.

## 3. Vérifications techniques réalisées

- **Environnement :** PHP 8.5.11, Composer 2.10.3, Node.js 24.20.0.
- **Framework :** Laravel 13.48.0 (squelette `laravel/laravel` v13.11.0), PHPUnit 12.5.50.
- **Base MySQL :** MySQL 8.0.46 ; bases `cinema_plateforme` et `cinema_plateforme_test` créées avec `utf8mb4_unicode_ci` et un compte applicatif dédié `cinema_app`.
- **Migrations :** les trois migrations Laravel par défaut ont été exécutées avec succès sur les deux bases.
- **Tests :** `php artisan test` passe à 100 % : 4 tests, 7 assertions, 0 échec. Le seul fichier `HelloWorldTest.php` totalise 2 tests et 5 assertions.
- **Route `/hello` :** nommée `hello`, testée en HTTP 200 avec présence des textes « Plateforme Cinéma — Hello World », la version de Laravel et la version de PHP ; vérifiée aussi par un appel HTTP réel sur `php artisan serve`.
- **Maquette :** fichier HTML autonome sans CDN ni build. Vérifiée dans Chromium : 6 cartes affichées, filtre « Drame » qui retourne 2 films, filtre ville « Rabat », recherche sans résultat avec état vide, modale de séances (3 séances, 1 séance complète désactivée), réservation simulée affichée, fermeture par Échap et clic extérieur, menu mobile et bascule de thème, aucune erreur console.
- **Limite MySQL :** le mot de passe `root` du service MySQL local sur le port 3306 n'était pas disponible. Une instance MySQL 8.0.46 dédiée a été initialisée et lancée sur `127.0.0.1:3307` pour créer les bases et vérifier migrations et tests. `src/.env`, `src/.env.testing` et `src/phpunit.xml` sont configurés sur ce port ; `src/.env.example` conserve le port standard 3306.

## 4. Conformité à la Definition of Done

- Documentation en français clair, UTF-8, reliée par des liens relatifs : conforme.
- Hypothèses produit non validées marquées `[À CONFIRMER]` : conforme.
- Socle Laravel et test `HelloWorldTest` au vert : conforme.
- Deux bases MySQL configurées dans `.env` et `.env.testing` : conforme pour l'environnement de vérification (port 3307).
- Maquette responsive sans dépendance de build et sans erreur JavaScript : conforme.
- Validation du Product Backlog par le Product Owner : non réalisée.
- Test de la maquette avec de vrais utilisateurs : non réalisé.
- Validation sur appareils mobiles physiques : non réalisée (seuls les points de rupture CSS et le menu mobile ont été vérifiés).

## 5. Décision de fin de Sprint 0

- **Décision prononcée :** aucune. Aucun GO ni No-Go officiel n'est déclaré dans ce document.
- **Motif :** la Review 0 officielle avec le Product Owner n'a pas eu lieu.
- **Condition de passage au Sprint 1 :** validation explicite du Product Owner après revue des livrables et confirmation des hypothèses.

## 6. Points à trancher en Review 0

- Confirmer l'identité du Product Owner.
- Valider les hypothèses d'empathie, les personas et les objectifs SMART.
- Valider l'ordre MoSCoW, les estimations et le périmètre du Sprint 1.
- Confirmer les règles de réservation, d'annulation et de modération des avis.
- Confirmer le port et les identifiants MySQL définitifs du poste de développement et de l'environnement cible.
- Recueillir les premiers retours utilisateurs sur la maquette.

## 7. Documents associés

- [Rétrospective 0](./retrospective-0.md)
- [Note de cadrage](../docs/cadrage/note-cadrage.md)
- [Stack technique](../docs/cadrage/stack-technique.md)
- [Product Backlog](../scrum/product-backlog.md)
- [Maquette interactive](../docs/conception/maquettes/index.html)
