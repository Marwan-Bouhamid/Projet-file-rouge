# Note de cadrage — Plateforme Cinéma

## 1. Présentation du projet

La **Plateforme Cinéma** est une application web de découverte et de réservation de séances de cinéma. Un visiteur consulte les films à l'affiche, compare les séances et prépare sa sortie. Un membre réserve une place, gère ses favoris et publie des avis. Un administrateur tient le catalogue à jour et modère les contenus.

Le projet s'inscrit dans le cadre de la formation **Solicode Tanger**, avec une organisation Scrum et des livraisons progressives par sprints.

`[À CONFIRMER]` Le nom commercial, le périmètre exact et le public prioritaire doivent être validés avec le Product Owner.

## 2. Contexte et problème à résoudre

`[À CONFIRMER]` Les spectateurs perdent du temps entre les sites de films, les pages des salles et les applications de réservation. Les horaires, les formats et les places disponibles sont dispersés.

Hypothèses de travail :

- Les visiteurs veulent trouver rapidement un film et une séance proche.
- Les membres veulent réserver sans ressaisir leurs informations à chaque fois.
- Les administrateurs veulent publier et mettre à jour un catalogue sans compétence technique.

## 3. Objectifs SMART

- **Spécifique :** livrer une plateforme web responsive qui présente les films, les séances et permet une réservation simple.
- **Mesurable :** viser au moins 50 films publiés et 100 séances en ligne au premier trimestre `[À CONFIRMER]`.
- **Atteignable :** construire le produit par tranches verticales testées, avec Laravel 13 et MySQL 8.0.
- **Réaliste :** limiter la première version à la consultation, la réservation, les avis et l'administration.
- **Temporel :** cadrer et maquetter au Sprint 0, livrer le socle technique au Sprint 1, puis les fonctionnalités par itérations.

Ces objectifs sont des cibles, pas des résultats mesurés.

## 4. Périmètre

### In-Scope — inclus dans la première version

- Page d'accueil avec films à l'affiche et section « Prochainement ».
- Recherche par titre et filtres par genre, format et ville.
- Fiche film avec synopsis, durée, âge minimum, note moyenne et séances à venir.
- Compte membre : inscription, connexion, profil et favoris.
- Réservation d'une séance avec choix du nombre de places et annulation.
- Avis membre modéré avant publication.
- Espace administrateur : films, salles, séances, genres, réservations et modération des avis.
- Pages d'erreur claires (404, 403) avec retour à l'accueil.

### Out-of-Scope — hors périmètre initial

- Paiement en ligne réel : la réservation est simulée ou réglée sur place.
- Application mobile native : la plateforme web est responsive.
- Recommandations personnalisées par intelligence artificielle.
- Programmes de fidélité, cartes d'abonnement et messagerie instantanée.

## 5. Acteurs

- **Visiteur** : consulte les films, les séances et les avis sans compte.
- **Membre** : réserve, gère ses favoris, son profil et ses avis.
- **Administrateur** : gère le catalogue, les salles, les séances et modère les avis.

## 6. Contraintes

- **Techniques :** Laravel 13, PHP 8.5, MySQL 8.0, Blade, Tailwind CSS v4, Preline UI, Alpine.js.
- **Qualité :** tests PHPUnit avec `php artisan test` au vert avant validation.
- **Temps :** sprints courts avec un périmètre réaliste par itération.
- **Sécurité :** authentification, contrôle des rôles, protection CSRF et validation des formulaires.
- **Accessibilité :** navigation clavier, contrastes suffisants, libellés explicites.
- **Données :** aucune donnée personnelle réelle dans la maquette ; les films d'exemple sont fictifs.

## 7. Livrables du Sprint 0

- Dépôt Git structuré avec `README.md`.
- `docs/cadrage/note-cadrage.md` et `docs/cadrage/stack-technique.md`.
- `docs/produit/vision-produit.md` et `scrum/product-backlog.md`.
- `docs/analyse/empathie.md` et `docs/analyse/personas.md`.
- `docs/conception/user-flow.md`, `docs/conception/ui-kit.md` et `docs/conception/maquettes/index.html`.
- Socle Laravel dans `src/` avec deux bases MySQL configurées, route `/hello` et test `HelloWorldTest` au vert.
- `sprints/pv-review-0.md` et `sprints/retrospective-0.md`.

## 8. Risques et hypothèses

- Absence d'entretiens utilisateurs réels pendant le Sprint 0 : les hypothèses produit sont marquées `[À CONFIRMER]`.
- Dépendance à MySQL local : prévoir une base de test séparée et des identifiants dédiés.
- Risque de périmètre trop large : respecter la priorisation MoSCoW et livrer par tranches.
- Disponibilité des données de films : utiliser un jeu de données fictif pour la maquette et les tests.

## 9. Critères de validation

- Les livrables sont rédigés en français clair, encodés en UTF-8 et reliés par des liens relatifs valides.
- La maquette fonctionne sur mobile, tablette et ordinateur, sans erreur JavaScript.
- `php artisan test` passe au vert dans `src/`.
- Le Product Owner valide le backlog et prononce la décision de fin de Sprint 0.
