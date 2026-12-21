# User Flow — Plateforme Cinéma

## 1. Objectif

Décrire le parcours principal d'un spectateur, depuis la page d'accueil jusqu'à la confirmation de réservation, ainsi que le parcours secondaire d'un membre qui publie un avis et le parcours de l'administrateur.

## 2. Parcours principal — Trouver et réserver une séance

1. **Arrivée sur l'accueil :** le visiteur découvre les films à l'affiche, une barre de recherche et des filtres par genre, format et ville.
2. **Exploration :** il choisit un genre, un format, une ville ou tape un titre. La grille de films se met à jour sans rechargement complet ; un état vide propose de réinitialiser les filtres.
3. **Choix du film :** il clique sur une carte pour ouvrir la modale des séances (ou la fiche film complète en version applicative) et lit le synopsis, la durée, l'âge minimum et les séances.
4. **Choix de la séance :** il sélectionne une date, une heure, une salle et un format dans la liste des séances à venir.
5. **Connexion :** la réservation exige un compte. La plateforme redirige vers la connexion ou l'inscription, puis revient à la séance choisie.
6. **Réservation :** le membre choisit le nombre de places et valide. La plateforme vérifie la capacité restante.
7. **Confirmation :** un récapitulatif affiche le film, la salle, la date, l'heure, le nombre de places et un numéro de réservation.

```text
Accueil
  └─> Recherche / filtres
        ├─> Aucun résultat ─> Réinitialiser les filtres ─> Accueil
        └─> Carte film
              └─> Séances (modale / fiche film)
                    ├─> Séance complète ─> Choisir une autre séance
                    └─> Réserver
                          ├─> Non connecté ─> Connexion / Inscription ─> Retour séance
                          └─> Connecté ─> Choix du nombre de places ─> Confirmation
```

## 3. Cas alternatifs et erreurs

- **Séance complète :** la séance est signalée « Complète » et le bouton est désactivé ; un message propose une autre séance.
- **Film introuvable :** une page 404 claire propose de revenir à l'accueil.
- **Utilisateur non connecté :** la consultation reste libre, mais la réservation affiche un message et un lien vers la connexion.
- **Capacité insuffisante :** un message indique le nombre de places restantes.
- **Champs invalides :** un message d'erreur apparaît sous le champ concerné, avec un résumé accessible.
- **Accès refusé :** page 403 claire avec retour à l'accueil.

## 4. Parcours membre — Gérer ses sorties et publier un avis

1. **Accès au compte :** le membre ouvre son profil depuis la barre de navigation.
2. **Mes réservations :** il consulte ses réservations futures et passées, puis peut annuler une réservation à venir.
3. **Favoris :** il ajoute ou retire un film de sa liste personnelle.
4. **Avis :** depuis une fiche film, il rédige une note et un commentaire. L'avis est enregistré avec le statut « en attente ».
5. **Modération :** l'avis n'apparaît publiquement qu'après validation par l'administrateur.

```text
Profil membre
  ├─> Mes réservations ─> Annuler une réservation à venir ─> Confirmation + places libérées
  ├─> Mes favoris ─> Ajouter / retirer un film
  └─> Fiche film ─> Rédiger un avis ─> Statut « en attente » ─> Modération
```

## 5. Parcours administrateur — Mettre à jour le catalogue

1. **Connexion administrateur :** accès protégé à l'espace d'administration.
2. **Gestion des films :** création ou modification d'un film avec ses genres et informations pratiques.
3. **Gestion des salles :** création ou modification d'une salle et de sa capacité.
4. **Planification des séances :** ajout d'une séance avec film, salle, date, heure et format.
5. **Modération des avis :** liste des avis en attente, publication ou refus.
6. **Déconnexion :** fin de session sécurisée.

```text
Connexion admin
  ├─> Films ─> Créer / modifier
  ├─> Salles ─> Créer / modifier
  ├─> Séances ─> Planifier / annuler
  ├─> Avis en attente ─> Publier / Refuser
  └─> Déconnexion
```

## 6. Étapes critiques pour l'expérience

- La recherche et les filtres doivent répondre vite et afficher un état vide clair.
- La fiche film et la modale doivent présenter toutes les informations utiles sans défilement excessif.
- La réservation doit indiquer clairement les erreurs et la confirmation.
- L'espace membre ne doit afficher que les données du membre connecté.
- L'espace administrateur doit être inaccessible aux visiteurs et aux membres.

## 7. Messages et états d'interface

- **Chargement :** indicateur discret pendant la mise à jour des filtres.
- **Vide :** message « Aucun film ne correspond à votre recherche » avec bouton de réinitialisation.
- **Erreur :** message sous le champ concerné, relatif à la saisie.
- **Succès :** bandeau de confirmation après réservation ou annulation.
- **Accès refusé :** page 403 claire avec retour à l'accueil.

## 8. Opportunités d'amélioration future

- `[À CONFIRMER]` Envoi d'un e-mail de confirmation de réservation.
- `[À CONFIRMER]` Rappel automatique avant la séance.
- `[À CONFIRMER]` Carte des cinémas et filtrage géographique avancé.
- `[À CONFIRMER]` Recommandations de films proches des favoris.

## 9. Documents associés

- [UI Kit](./ui-kit.md)
- [Maquette interactive](./maquettes/index.html)
- [Personas](../analyse/personas.md)
- [Product Backlog](../../scrum/product-backlog.md)
