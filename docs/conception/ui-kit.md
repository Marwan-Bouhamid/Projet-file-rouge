# UI Kit — Plateforme Cinéma

## 1. Intention visuelle

L'interface évoque une salle de cinéma moderne : fond clair et lumineux en mode jour, fond bleu nuit en mode sombre, accents rouge et or, typographie lisible et cartes de films mises en valeur. Le design reste sobre pour ne jamais gêner la lecture des informations pratiques.

## 2. Palette de couleurs

- **Fond clair :** `#F8FAFC` (gris très clair).
- **Fond sombre :** `#0B1120` (bleu nuit).
- **Surface claire :** `#FFFFFF`.
- **Surface sombre :** `#111827`.
- **Texte principal :** `#0F172A`.
- **Texte secondaire :** `#64748B`.
- **Primaire (rouge cinéma) :** `#E11D48`.
- **Primaire au survol :** `#BE123C`.
- **Accent (or) :** `#F59E0B`.
- **Succès :** `#16A34A`.
- **Erreur :** `#DC2626`.
- **Bordure :** `#E2E8F0`.

Le mode sombre réutilise les mêmes accents avec des surfaces bleu nuit et un texte clair. Les couleurs ne sont jamais le seul vecteur d'information (badges, texte et icônes accompagnent les états).

## 3. Typographie

- **Titres :** `Instrument Sans` ou à défaut pile système sans-serif, graisse 700.
- **Texte courant :** pile système sans-serif, taille de base 16 px, graisse 400.
- **Petites légendes :** 12 px, majuscules, espacement léger.
- **Hiérarchie :**
  - H1 : 36 à 48 px sur grand écran, 32 px sur mobile.
  - H2 : 24 à 28 px.
  - H3 : 18 à 20 px.
  - Texte de carte : 14 à 16 px.
- **Interlignage :** 1,5 pour les paragraphes, 1,2 pour les titres.

## 4. Espacement et grille

- **Unité de base :** 4 px.
- **Espacements courants :** 8, 12, 16, 24, 32 et 48 px.
- **Largeur maximale :** 1280 px.
- **Grille des films :** 1 colonne sur mobile, 2 colonnes sur tablette, 3 colonnes sur grand écran.
- **Rayon des cartes :** 12 px.
- **Rayon des boutons :** 8 px.
- **Ombre :** discrète, réservée aux cartes et à la modale.

## 5. Composants principaux

### Barre de navigation

- Logo et nom de la plateforme à gauche.
- Liens « Accueil », « Films », « Prochainement », « Comment ça marche ».
- Champ de recherche sur grand écran (ou barre dédiée dans la section films).
- Bouton « Mode sombre / Mode clair » et bouton « Se connecter ».
- Menu hamburger sur mobile avec tiroir déroulant et fermeture au clavier.

### Hero

- Slogan principal en grand.
- Texte court qui explique la valeur de la plateforme.
- Bouton primaire « Voir les films » et lien secondaire « Comment ça marche ».
- Encadré « Séance en 3 étapes » ou bandeau d'information.

### Barre de recherche et filtres

- Champ de recherche avec icône loupe et libellé accessible.
- Filtres par genre : Tous, Action, Drame, Comédie, Science-fiction, Animation.
- Filtres par format : Tous, Standard, 3D, IMAX.
- Sélecteur de ville : Toutes les villes, Tanger, Tétouan, Rabat.
- État actif en rouge primaire avec `aria-pressed="true"`.
- Compteur de résultats et bouton de réinitialisation en cas d'absence de résultat.

### Carte de film

- Affiche ou bloc visuel de remplacement avec dégradé et titre lisible (pas d'image externe).
- Genre, format et durée.
- Titre du film en gras.
- Court synopsis de deux lignes.
- Note moyenne (étoile + valeur) et âge minimum.
- Action « Voir les séances » avec focus clavier visible.
- Effet de survol discret.

### Modale de séance

- Titre du film et informations clés (genre, durée, âge, note).
- Liste des séances avec date, heure, salle et format.
- Bouton « Réserver » sur chaque séance disponible ; bouton désactivé pour une séance complète.
- Message explicite si l'utilisateur n'est pas connecté.
- Fermeture par bouton, touche Échap ou clic à l'extérieur.
- En-tête lisible, contenu défilable sur mobile, piège de focus simple et retour du focus à la carte d'origine.

### Section « Prochainement »

- Deux cartes de films avec date de sortie prévue et action « Me rappeler plus tard » (maquette).
- Données d'exemple signalées comme fictives.

### Pied de page

- Rappel de la démarche et des genres.
- Informations sur le projet pédagogique.
- Liens vers la documentation du dépôt.
- Mention « Maquette Sprint 0 — données d'exemple fictives ».

## 6. États et accessibilité

- **Focus :** anneau visible `2 px` sur tous les éléments interactifs.
- **Contraste :** texte et fond conformes au niveau AA.
- **Libellés :** chaque champ possède un `label` ou un `aria-label`.
- **Navigation clavier :** tous les boutons et la modale sont accessibles ; Échap ferme la modale et le menu mobile.
- **Images :** les visuels décoratifs portent `aria-hidden="true"` ou un texte alternatif descriptif.
- **Messages :** état vide et erreurs compréhensibles sans couleur seule ; zone d'annonce `aria-live="polite"` pour les résultats et confirmations.
- **Mouvement :** respect de `prefers-reduced-motion`.

## 7. Responsive

- **Mobile :** une colonne, menu tiroir, modale plein écran, texte 14 à 16 px, filtres défilables horizontalement.
- **Tablette :** deux colonnes de films, barre de recherche et filtres visibles.
- **Ordinateur :** trois colonnes de films, navigation complète visible.

## 8. Technologies de la maquette

- `maquettes/index.html` est un fichier **HTML/CSS/JS autonome**, sans dépendance CDN ni étape de build, pour s'ouvrir hors ligne dans n'importe quel navigateur.
- Les tokens CSS (`--color-primary`, `--color-accent`, etc.) reprennent la palette de ce UI Kit.
- Le JavaScript vanilla gère la recherche, les filtres combinés, l'état vide, la modale de séances, le mode sombre persistant et le menu mobile.
- Dans l'application Laravel cible, ces mêmes tokens et composants seront transposés en Blade, Tailwind CSS v4, Preline UI et Alpine.js.

## 9. Documents associés

- [User Flow](./user-flow.md)
- [Maquette interactive](./maquettes/index.html)
- [Stack technique](../cadrage/stack-technique.md)
