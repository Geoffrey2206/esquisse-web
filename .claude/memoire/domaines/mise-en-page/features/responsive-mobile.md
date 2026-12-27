# Responsive mobile

**Domaine** : mise-en-page · **Creee** : 2026-12-26 · **Derniere intervention** : 2026-12-26

## Objectif metier

Site confortable au doigt sur un telephone courant (390 px, sans debordement des 320).

## Decisions en vigueur

- **Corrections dans le theme, pas dans Elementor** : la preprod recoit le theme par GitHub, sa base est separee.
- **`--esw-haut-page`** (36 a 56 px, a toutes les largeurs depuis le 2026-12-27) : air sous le header, le meme sur toutes les pages. `global.css` l'applique au premier conteneur des pages Elementor (sauf accueil et 404), les gabarits par `var( --esw-haut-page )` : il remplace le rembourrage haut regle dans Elementor. Contact le redefinit sur `.esw-contact` (40 px en tablette, 88 px sur ordinateur, pour que les anneaux ne touchent pas le header).
- **Accueil sous 768 px, sections rapprochees** (demande le 2026-12-27) : rembourrages reduits dans `services.css`, `realisations.css`, `apropos.css` ; presque rien avant la methode et « A propos », dont la scene collante garde deja la hauteur du header au-dessus de son contenu. Bouton du hero : texte court jusqu'a 767 px (`hero.css`), sa largeur est faite pour lui.
- **De 480 a 767 px (telephone deplie)**, demande le 2026-12-27 : menu en volet des 480 px, plein ecran en dessous ; page projet avec le telephone pose devant l'ordinateur, fiche technique en largeur (deux colonnes, trois des 600 px).
- **Boutons a largeur fixe sous 768 px**, jamais toute la ligne : 300 px (`global.css` pour ceux d'Elementor « justifies », `bouton-appel.css`, formulaire), 240 px pour « Voir le projet », 246 px dans le hero.
- **Contact sous 768 px : le formulaire d'abord**, la photo fondue dans le haut du formulaire, derriere le titre (choix de l'utilisateur le 2026-12-27 parmi cinq : medaillon, demi-cercle au bord, arche, fond entier ecartes). Photo et formulaire dans la meme case de grille (`contact.css`), coordonnees dessous (au clavier, elles sont lues avant). Badge « Reponse sous 48h » masque, le texte le dit.
- **Article sous 768 px** : h1 de 28 a 40 px, chapo 18, h2 26, appel 16. Espace insecable avant « : ; ? ! » dans le h1 (`Blog\Page`).
- **Bouton d'appel** : texte centre dans la pilule par defaut (`bouton-appel.css`), plus de reglage par page ; seul le hero sous 768 px le recentre a cote de la pastille. Survol et signe de la pastille reserves a la souris (`hover: hover`) ; au doigt, l'etat restait colle.
- **Pied de page en 2 x 2** : conteneurs en `display: contents`, une seule grille sur `.esw-pied` ; reseaux sociaux par `order`. Sur Contact, l'appel part mais les reseaux restent. Colonne titree « Reseaux » par `::before` (sans titre sur ordinateur, « Reseaux sociaux » ne tient pas sur une ligne).
- **Galerie d'un projet** : defilement natif cale (`scroll-snap`) a la place du `translate` et du `touchend`.
- **Engagements** : liste verticale reliee par un fil ; la rangee qui defilait passait pour un defaut.
- **Barre du blog** : themes dans un `<details>`, champ replie derriere la loupe (`blog.js`), a toutes les largeurs. Le rond de la loupe s'etire en pilule vers la gauche et emmene sa loupe (`width`, modele choisi par l'utilisateur) ; le bouton d'ouverture, sans dessin, est pose dessus.
- **Liste des services** : un seul lien par service, « Decouvrir » (texte court sous 768 px). L'appel au diagnostic, repete quatre fois, le concurrencait ; il reste sur la page de chaque service.
- **Carte de la realisation (accueil)** : en colonne, photo ronde coupee par le coin, texte a gauche, points forts en lignes. Vaut aussi pour deux projets sur ordinateur ; le projet seul garde la carte large. Ecartes : medaillon, version sans carte.
- **Chiffres d'un projet** : un anneau par chiffre a toutes les largeurs (ordinateur aussi depuis le 2026-12-27 : cales a gauche entre deux filets, ils laissaient un vide a droite) ; en mobile, unite sous le nombre (`Page::valeur()`), un sur deux decale. Ecartes : une ligne par chiffre, un grand et deux petits.
- **« En bref »** : anneaux numerotes relies par un fil, a toutes les largeurs, comme les engagements. Plus de pastilles.
- **Survol des boutons Elementor** redit dans `global.css` (orange, encre) : vert sauge vu sur « Demander mon diagnostic gratuit », jamais reproduit en local. Cause supposee : regle du kit absente, le survol des liens (`link_hover_color`) prend alors la main. Un survol regle sur un bouton precis reste prioritaire.

- **Services de l'accueil sur tablette (768 a 1149 px)** : 2 x 2 en cartes larges, photo ronde a gauche (116 a 168 px), texte a droite ; 564 px de haut a 930 au lieu de 1156 avec la photo au-dessus. Quatre cartes exactement (`services.css`).
- **Tablette (768 a 1024 px), corrigee dans le theme comme le mobile** : boutons « Tous les services » et « Toutes les realisations » sous les cartes (`entete-section.css` renverse la visibilite d'Elementor) ; hero, voile plus dense et surtitre sur deux lignes ; projet seul en carte large, texte a gauche ; Methode alignee sur `--esw-gouttiere`, titre a 28 px sous la barre ; pied de page, logo a gauche et appel a droite, filet, quatre colonnes dont Reseaux.
- **Page Services sur tablette** : la disposition de l'ordinateur (photo a cote du texte, traits d'une photo a l'autre) des 768 px ; l'empilement reste au telephone. Seuil de 767 px a garder identique dans `services-liste.css` et `services-liste.js`.
- **Page d'un service sur tablette** : appel avec le bouton a droite du texte ; autres services en cartes larges, une par rangee. La grille 2 x 2 de `services.css` ne vaut que pour quatre cartes exactement.
- **Contact sur tablette** (choix de l'utilisateur) : texte, coordonnees et petite photo ronde a gauche, formulaire a droite sur un disque tronque (`::before` a 190 % de la hauteur du formulaire, messages d'erreur compris) ; en 930 x 700, tout le formulaire tient a l'ouverture. Champs de 44 px, texte 16 px (minimum : iOS zoome en dessous), bouton de 54 px, tablette et mobile.
- **Methode sur telephone** : pastille de l'etape reduite a un point, son mot sortait de l'ecran.

## Fichiers et fonctions

- `assets/css/variables.css`, `global.css` — jeton et regles communes
- `assets/css/components/{hero,bouton-appel,footer,engagements,realisation,realisations,blog,article,services-liste}.css`
- `assets/js/components/blog.js`, `realisation.js` (`galerie()`), `hero.js` (`geometrie()`)
- `Realisations\Page::chiffres()`, `valeur()`, `resultat()` ; `Blog\Archive::filtres()`, `Blog\Page::partage()`, `auteur()`

## Points de vigilance

- Hello pose `transition: all` sur les champs : un champ qui redevient visible refuse le focus tant que sa `visibility` s'anime (`transition: none` sur le champ).
- Apres deploiement, vider le cache d'Elementor (rendu du widget Liste des services modifie).
- Une unite de chiffre longue (plus de 10 lettres environ) remplit l'anneau : rester court dans la fiche du projet.
- Renvois de l'article 130 vers les services : contenu en base, a poser en preprod.
- **Pied de page, ordre au clavier** : les reseaux sont dans le bloc de l'appel, donc lus avant Navigation alors qu'ils s'affichent en dernier. A corriger en preprod en deplacant le widget dans le template « Footer ».

- **Rendre la preprod en SSH** : definir `WP_CACHE` a false et `DONOTCACHEPAGE` avant `wp-load.php`, sinon WP Super Cache relit une ancienne copie et enregistre le rendu.

## Tests

- Aucun test automatise. Controle en Chrome headless a 320, 360, 390 et 1366 px, balayage tactile simule.

## Journal
### 2026-12-27 — tablette

Formats de reference donnes par l'utilisateur : 930 x 700 et 416 x 657. Verifie sur le HTML de la preprod (genere en SSH, lecture seule) servi en local avec les feuilles du depot : 416, 768, 930, 1024 sans debordement ; 1366 identique a avant, a la position pres de chaque element de l'accueil. Page Realisations et page projet « Vision d'un Jour » verifiees de meme (768, 930 ; 416, 700, 1025, 1366 inchangees). Page Services et page d'un service verifiees de meme. Blog et a propos non verifiees.


### 2026-12-26 — evolution

Pied de page : titre « Reseaux » au-dessus des icones, reduites a 48 px. Recherche du blog : rond qui s'etire en pilule. Fleches « → » tracees en SVG (`Support\Fleche`).

**Difficulte** : en Chrome headless, les transitions se figent dans un onglet non affiche, les mesures sont fausses.
**Solution** : `getAnimations()` puis `finish()` avant de mesurer.

### 2026-12-26 — creation

Premiere passe mobile, puis variantes choisies sur planche : realisation A, chiffres C, « En bref » A.

**Difficulte** : la carte du projet seul (ordinateur) partage ses regles avec la carte en colonne.
**Solution** : la colonne est la base de `--fixe`, `--seul` retablit la carte large a partir de 1025 px.

Revue : titre decode avant partage (entites), galerie qui rend la main a la molette, zone defilante hors tabulation, menu ferme par `pointerdown`.
