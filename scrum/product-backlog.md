# Product Backlog initial — Plateforme Cinéma

- **Projet :** Plateforme Cinéma.
- **Product Owner :** à confirmer `[À CONFIRMER]`.
- **Scrum Master :** Marwan Bouhamid.
- **Statut :** proposition initiale issue d'un travail autonome assisté par IA ; aucun entretien utilisateur réel n'a été mené.
- **Format des User Stories :** « En tant que [acteur], je veux [objectif], afin de [bénéfice]. »
- **Estimation :** Story Points relatifs (1, 2, 3, 5, 8) ; valeurs de travail à confirmer avec le Product Owner.

## 1. Règles de rédaction et critères INVEST

Chaque User Story apporte une valeur à un acteur, reste négociable, estimable et testable. Les stories supérieures à 8 points sont découpées. Les critères de vérification décrivent un résultat observable.

- **Indépendante :** limiter les dépendances entre stories.
- **Négociable :** décrire le besoin, pas la solution technique.
- **Valeur :** nommer le bénéfice pour le visiteur, le membre ou l'administrateur.
- **Estimable :** périmètre clair et critères compréhensibles.
- **Petite :** aucun lot supérieur à 8 points.
- **Testable :** chaque story possède une vérification concrète.

## 2. Definition of Ready (proposée)

- La story est formulée au format acteur / objectif / bénéfice.
- Les critères de vérification sont compréhensibles et testables.
- Les dépendances techniques ou produit sont identifiées.
- La story est estimée par l'équipe et priorisée par le Product Owner.

## 3. Definition of Done (proposée)

- Le code est relu, formaté et fusionné sur la branche prévue.
- Les tests Feature (et Unit si nécessaire) passent avec `php artisan test`.
- Les critères de vérification de la story sont couverts par des tests ou une vérification tracée.
- L'interface est responsive et accessible au clavier.
- La documentation utile est mise à jour.

## 4. Epics

- **Epic A — Catalogue et découverte :** US-01, US-02, US-03, US-04, US-12, US-13.
- **Epic B — Séances et réservation :** US-05, US-06, US-07, US-14.
- **Epic C — Compte, favoris et avis :** US-08, US-09, US-10.
- **Epic D — Administration et modération :** US-11, US-15.

## 5. Backlog ordonné selon MoSCoW

### Must Have — indispensable à la première version utile

1. **US-01 — Consulter les films à l'affiche** — Epic A — **5 points**
   En tant que visiteur, je veux voir les films à l'affiche sur l'accueil, afin de découvrir rapidement les sorties du moment.
   **Vérification :** l'accueil affiche les films publiés avec titre, genre, âge minimum et une action vers la fiche film. Un message clair apparaît si aucun film n'est publié.

2. **US-02 — Rechercher un film par titre** — Epic A — **3 points**
   En tant que visiteur, je veux rechercher un film par titre, afin de le trouver sans parcourir tout le catalogue.
   **Vérification :** la recherche renvoie les films dont le titre correspond (sans tenir compte de la casse) et affiche « aucun résultat » sinon.

3. **US-03 — Filtrer les films par genre, format et ville** — Epic A — **3 points**
   En tant que visiteur, je veux filtrer les films par genre, format et ville, afin de voir seulement ceux qui m'intéressent.
   **Vérification :** les filtres se combinent et la liste se met à jour sans rechargement complet de la page.

4. **US-04 — Consulter la fiche d'un film** — Epic A — **5 points**
   En tant que visiteur, je veux ouvrir la fiche d'un film, afin de lire son synopsis, sa durée, son âge minimum et ses séances.
   **Vérification :** la fiche affiche les informations du film et la liste de ses séances à venir. Un film inexistant renvoie une page 404 claire.

5. **US-05 — Voir les séances d'un film** — Epic B — **5 points**
   En tant que visiteur, je veux voir les séances d'un film par date, heure, salle et format, afin de choisir celle qui me convient.
   **Vérification :** les séances sont triées par date et heure croissantes ; seules les séances futures sont proposées.

6. **US-06 — Réserver une séance** — Epic B — **8 points**
   En tant que membre, je veux réserver un nombre de places pour une séance, afin de préparer ma sortie.
   **Vérification :** la réservation est refusée si le membre n'est pas connecté, si la séance est passée ou si le nombre de places demandé dépasse la capacité restante. Une confirmation récapitulative est affichée après succès.

7. **US-07 — Consulter et annuler ses réservations** — Epic B — **5 points**
   En tant que membre, je veux retrouver mes réservations et pouvoir en annuler une, afin de gérer mes sorties.
   **Vérification :** le membre voit uniquement ses propres réservations ; l'annulation d'une réservation à venir libère les places.

8. **US-08 — S'inscrire, se connecter et modifier son profil** — Epic C — **5 points**
   En tant que membre, je veux créer un compte, me connecter et modifier mes informations, afin de réserver et de garder mon profil à jour.
   **Vérification :** un membre ne peut pas modifier le profil d'un autre utilisateur ; les champs invalides affichent un message d'erreur.

9. **US-11 — Gérer les films, salles et séances** — Epic D — **8 points**
   En tant qu'administrateur, je veux créer et modifier les films, les salles et les séances, afin de tenir le catalogue à jour.
   **Vérification :** un film ou une séance créé apparaît côté public ; un visiteur ou un membre ne peut pas accéder aux écrans d'administration.

10. **US-15 — Modérer les avis** — Epic D — **5 points**
    En tant qu'administrateur, je veux publier ou refuser un avis en attente, afin de garantir la qualité des contenus.
    **Vérification :** seul un avis publié est visible sur la fiche film ; un avis refusé reste invisible.

### Should Have — important après le socle

11. **US-09 — Ajouter un film à ses favoris** — Epic C — **3 points**
    En tant que membre, je veux ajouter ou retirer un film de mes favoris, afin de le retrouver plus tard.
    **Vérification :** le favori apparaît dans la liste personnelle du membre ; il est retiré au second clic.

12. **US-10 — Rédiger un avis sur un film** — Epic C — **5 points**
    En tant que membre, je veux rédiger une note et un commentaire sur un film, afin de partager mon avis avec les autres visiteurs.
    **Vérification :** un avis est enregistré avec un statut « en attente » et n'apparaît publiquement qu'après modération.

13. **US-12 — Partager une fiche film** — Epic A — **2 points**
    En tant que visiteur, je veux copier le lien d'une fiche film, afin de la partager avec d'autres personnes.
    **Vérification :** le lien copié ouvre la même fiche film.

### Could Have — si la capacité le permet

14. **US-13 — Voir les films prochainement à l'affiche** — Epic A — **2 points**
    En tant que visiteur, je veux consulter les films qui sortiront bientôt, afin d'anticiper mes prochaines sorties.
    **Vérification :** une section « Prochainement » affiche uniquement les films dont la date de sortie est future.

15. **US-14 — Laisser un avis sur une séance** — Epic B — **3 points**
    En tant que membre, je veux noter une séance à laquelle j'ai assisté, afin d'aider les autres spectateurs.
    **Vérification :** seul un membre ayant une réservation passée pour la séance peut laisser un avis.

### Won't Have — exclu de la première version

- Paiement en ligne et remboursement automatique.
- Application mobile native.
- Messagerie instantanée et abonnement cinéphile.
- Recommandations personnalisées par intelligence artificielle.

## 6. Synthèse des estimations proposées

- **Must Have :** 10 stories, 52 points.
- **Should Have :** 3 stories, 10 points.
- **Could Have :** 2 stories, 5 points.
- **Total :** 15 stories, 67 points.

## 7. Points à confirmer avec le Product Owner

- `[À CONFIRMER]` Identité du Product Owner et disponibilité pour les ateliers.
- `[À CONFIRMER]` Validité des hypothèses issues de l'analyse d'empathie et des personas.
- `[À CONFIRMER]` Ordre des stories Must Have et périmètre du Sprint 1.
- `[À CONFIRMER]` Règles exactes de capacité, de réservation et d'annulation.
- `[À CONFIRMER]` Champs obligatoires d'un film, d'une salle et d'une séance.
- `[À CONFIRMER]` Politique de modération des avis et notifications à l'auteur.
