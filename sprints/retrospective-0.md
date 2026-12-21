# Rétrospective 0 — Plateforme Cinéma (travail autonome)

## 1. Fiche d'identification

- **Sprint évalué :** Sprint 0 — Cadrage, analyse, maquette et socle Laravel.
- **Date :** 21 décembre 2026.
- **Modalité :** rétrospective de travail autonome assisté par IA, sans cérémonie collective.
- **Participants :** Marwan Bouhamid et l'agent IA.
- **Cadre :** bilan factuel des actions réellement réalisées pendant le Sprint 0.

## 2. Ce qui a bien fonctionné

- Tous les livrables documentaires demandés ont été produits aux chemins prévus et reliés entre eux.
- La maquette HTML est autonome (CSS et JavaScript intégrés), responsive et sans dépendance CDN ni compilation.
- Les interactions clés de la maquette ont été vérifiées dans Chromium : filtres combinés, recherche, état vide, modale, séances complètes, thème et menu mobile, sans erreur console.
- Le socle Laravel 13 a été installé avec Composer et les dépendances sont verrouillées dans `composer.lock`.
- La route `/hello`, le contrôleur, la vue et `HelloWorldTest` fonctionnent : 4 tests et 7 assertions au vert.
- Les deux bases MySQL locales ont été créées avec un compte applicatif dédié et les migrations ont été exécutées sur les deux.
- Les hypothèses produit sont clairement marquées `[À CONFIRMER]`, sans fausse interview ni chiffre inventé.

## 3. Ce qui a ralenti ou posé problème

- Le mot de passe du compte `root` du service MySQL local sur le port 3306 n'était pas disponible. Une instance MySQL 8.0.46 dédiée a dû être initialisée et lancée sur le port 3307 pour vérifier les bases, les migrations et les tests.
- Aucun entretien utilisateur réel n'était disponible pour la Plateforme Cinéma : l'empathie et les personas restent donc des hypothèses à valider.
- La Review 0 officielle avec le Product Owner n'a pas pu être tenue.
- Le port 3307 est propre à l'environnement de vérification et devra être harmonisé avec le service MySQL standard sur 3306 ou avec l'environnement cible.

## 4. Ce que l'équipe a appris

- Il faut prévoir très tôt un compte MySQL dédié au projet et ses identifiants dans la documentation de démarrage.
- Séparer les bases de développement et de test évite de polluer les données de démonstration et rend les tests reproductibles.
- Une maquette sans étape de build facilite la revue rapide et l'ouverture hors ligne.
- Écrire un test Feature simple dès le Sprint 0 permet de valider toute la chaîne route → contrôleur → vue → PHPUnit.
- Marquer explicitement les hypothèses produit évite de confondre travail autonome et décisions validées par un Product Owner.

## 5. Plan d'actions d'amélioration continue pour le Sprint 1

- **Action 1 — Sécuriser l'accès MySQL du projet.**
  - Responsable : Marwan Bouhamid.
  - Critère de mesure : `php artisan migrate` et `php artisan test` passent avec le port définitif retenu (3306 ou 3307), un compte dédié et sans variable d'environnement temporaire.
- **Action 2 — Faire valider les hypothèses produit.**
  - Responsable : Product Owner `[À CONFIRMER]`.
  - Critère de mesure : les points `[À CONFIRMER]` du backlog, des personas et de la vision sont confirmés ou corrigés dans une revue tracée.
- **Action 3 — Tester la maquette avec des utilisateurs.**
  - Responsable : Marwan Bouhamid.
  - Critère de mesure : au moins trois retours utilisateurs sont consignés sur les filtres, la recherche, la modale de séances et la lisibilité mobile.
- **Action 4 — Préparer le squelette de données du Sprint 1.**
  - Responsable : équipe de développement.
  - Critère de mesure : migrations et modèles des films, genres, salles et séances sont couverts par des tests Feature verts.
- **Action 5 — Mettre en place les rôles et l'authentification de base.**
  - Responsable : équipe de développement.
  - Critère de mesure : un visiteur ne peut pas accéder aux routes d'administration et un test Feature le vérifie.

## 6. Règles d'équipe retenues

- Écrire un test Feature avant de valider une route ou une User Story.
- Lancer `php artisan test` avant chaque déclaration d'achèvement.
- Ne jamais inventer de résultat de test, d'entretien ou de décision produit.
- Marquer toute hypothèse non validée par `[À CONFIRMER]`.
- Garder les documents Markdown clairs, en français et à jour des liens relatifs.
- Ne jamais committer de secret réel ni le fichier `src/.env`.

## 7. Documents associés

- [Procès-verbal de Review 0](./pv-review-0.md)
- [Note de cadrage](../docs/cadrage/note-cadrage.md)
- [Product Backlog](../scrum/product-backlog.md)
- [Stack technique](../docs/cadrage/stack-technique.md)
