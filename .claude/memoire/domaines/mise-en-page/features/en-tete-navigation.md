# En-tete et menu mobile (widget Navigation)

**Domaine** : mise-en-page · **Creee** : 2026-11-29 · **Derniere intervention** : 2026-11-29

> Une fonctionnalite n'a **qu'une seule fiche** sur toute la vie du projet. Une nouvelle
> intervention sur le meme sujet enrichit celle-ci : la tete est reecrite, le journal recoit
> une entree. On ne cree jamais de seconde fiche.

## Objectif metier

Un en-tete fidele a la maquette `Accueil v5`, que la cliente modifie sans code : les liens dans Apparence > Menus, le logo, les boutons, l'e-mail et la mention dans Elementor. Sur l'accueil, l'en-tete se pose en transparent sur la photo du hero, puis une barre creme descend au defilement. En dessous de 1000 px, un menu plein ecran teal remplace les liens.

## Decisions en vigueur

- **Widget maison « Navigation du site »** (`esw-navigation`), pose dans le template Elementor « Header » (ADR 0001) : Nav Menu et Sticky sont reserves a Pro.
- **Liens = menu WordPress** (controle « Menu affiche », par defaut l'emplacement `menu-1` « Header » d'Hello), premier niveau seulement. `aria-current="page"` vient de WordPress ; le pied de page pourra lire le meme menu.
- **Menu mobile = `<dialog>` modal** ouvert et ferme par les commandes d'invocation (`commandfor` / `command="show-modal"` / `"close"`), sans JS. Echap, focus garde, page inerte et retour du focus sont ceux du navigateur ; `autofocus` sur « Fermer ». `navigation.js` ne fait que : repli sans commandes natives, fermeture au clic sur un lien et a l'elargissement au-dela de 1000 px. Verrou du defilement en CSS (`html:has( .esw-menu-mobile[open] )`).
- **Mode « transparent sur le hero » = reglage de page** Elementor (Reglages de la page > En-tete, `esw_header_sur_hero`), lu par `SiteHeader` qui ajoute `esw-header--sur-hero` au `<header>`. Pas de detection automatique du hero : une page sans photo n'aurait plus qu'un texte creme sur creme.
- **Un seul en-tete**, pas deux navigations comme la maquette (l'une dans le hero, l'autre fixe) : liens et landmarks en double sinon. Etats portes par `<header>` : sticky creme par defaut ; absolu transparent en retrait de `--esw-hero-marge` ; `esw-header--fixe` (glisse depuis le haut) et `esw-header--sortie` (remonte) poses par `navigation.js`, via un IntersectionObserver sur un repere a 85vh — pas d'ecouteur de defilement.
- **`header.css` dit l'etat, `navigation.css` l'affichage** : le premier publie des proprietes `--esw-nav-*` (couleurs, logo affiche, largeur, rembourrage), le second les lit.
- **Logos par defaut = logo compact v3** (`esquisse-web-compact-couleur.svg` et `-negatif.svg`, vectorises, 460 x 194, affiches a 150 px ; minimum de la charte : 140 px). Remplacables dans le widget par une image de la mediatheque.
- **Ecarts assumes a la maquette** : numeros 01-04 du menu mobile en sauge pale (orange sur teal 2,64:1, sauge pale 4,66:1), l'orange reste sur l'arc decoratif ; boutons ronds a 48 px (`--esw-cible-tactile`) au lieu de 46 ; graisse 500 des libelles retombee sur 400 (non servie) ; page en cours soulignee dans la barre (la maquette ne la marquait pas).
- **Couleurs translucides derivees des jetons** par `color-mix()` (creme 60 % / 16 %, sauge pale 22 %, ombre orange 32 %), decor SVG colore en CSS : un changement de la charte suit partout.
- **JS en ecouteurs delegues au document** : dans l'editeur, le widget est rendu a nouveau a chaque reglage.
- Limite documentee dans le controle « Menu affiche » : six liens courts au plus, sinon la barre deborde vers 1000 px (grille `1fr auto 1fr`, liens sans retour a la ligne).
- Ecarte : saisir les liens dans un repeteur du widget — pas d'`aria-current` automatique, pas de partage avec le pied de page.
- Ecarte : wordmarks SVG de la charte en `<img>` — leur texte est en `<text>` sans police embarquee ; en image, il sort dans une police de repli. Ecarte aussi : PNG de la maquette (premiere version, remplacee).
- Ecarte : animation de fermeture du `<dialog>` en JS — `transition-behavior: allow-discrete` la donne la ou `overlay` existe, fermeture seche ailleurs.

- **De 768 a 999 px, le menu s'ouvre en volet a droite** (400 px, voile sur la page), pas en plein ecran : meme `<dialog>`, CSS seul, plus la fermeture au clic sur le voile dans `navigation.js`. Choisi le 2026-12-27 ; ecartes : liens dans la barre, carte sous le bouton.

## Fichiers et fonctions

- `src/Elementor/WidgetsManager.php` — categorie « Widgets du site », enregistrement des widgets, `wp_register_*` des assets (repris du composant `elementor-widgets-socle`). Les feuilles dependent de `esw-global`.
- `src/Elementor/Widgets/Navigation.php` — le widget ; `menu()` rend `wp_nav_menu()` sans les id `menu-item-N` (rendu deux fois) ; `logo()` ; `bouton()` ; `renderMenuMobile()`.
- `src/Elementor/Widgets/CibleLien.php` — `target` / `rel="noopener noreferrer"` d'un controle URL.
- `src/SiteHeader.php` — `registerPageSetting()` (hook `elementor/documents/register_controls`, documents `PageBase`), `isSurHero()`, classe du `<header>` dans `render()`.
- `assets/css/components/header.css` — etats du header, barre d'admin (32 / 46 / 0 px sous 600), repere `.esw-header-repere`.
- `assets/css/components/navigation.css` — barre, points de rupture 1000 / 560 px, menu mobile (`@starting-style`).
- `assets/js/components/navigation.js` — repli des commandes, fermetures, barre fixe.
- `assets/css/variables.css` — jetons ajoutes : `--esw-courbe`, `--esw-gouttiere`, `--esw-hero-marge`, `--esw-header-hauteur` (89 px, barre mesuree a 88,3 px : 12 + logo 63 + 12 + filet).
- `assets/images/logo-assets/esquisse-web-compact-couleur.svg`, `esquisse-web-compact-negatif.svg` — logos par defaut.

## Points de vigilance

- **Le futur hero** doit reprendre `--esw-hero-marge` pour le retrait de sa carte, et poser un voile assez sombre pour le texte creme. Activer le reglage de page seulement sur une page qui commence par ce hero.
- Le reglage de page ne se voit dans l'editeur qu'apres rechargement de l'apercu (classe posee cote PHP).
- `navigation.js` et `navigation.css` doivent garder **le meme seuil de 1000 px** (`LARGEUR_BARRE`).
- `--esw-header-hauteur` (ancres) suit la hauteur reelle de la barre : a remesurer si le bouton ou le rembourrage changent.
- Le `<dialog>` est dans le top layer : il echappe au `transform` du header fixe. Ne pas le sortir du widget.
- Les logos de barre sont `loading="eager"` ; celui du menu mobile n'a pas d'attribut — un `loading` pose par le widget, l'optimiseur d'images en ajoutait un second.
- Menu local « Menu principal » : Contact pointe sur la page 125 (comme dans « Pied de page ») ; Realisations et Services restent des **liens personnalises** vers `/realisations/` et `/services/`, a remplacer par les pages 99 et 119.

## Tests

- Pas de test automatise. Verifie le 2026-11-29 en Chrome 143 headless (agent render-inspector) a 1440, 800 et 390 px, sur une page de test temporaire supprimee depuis : barre creme (69 px, couleurs, polices, sans soulignement), points de rupture, pas de debordement a 390 px, mode transparent aligne sur la carte du hero, barre fixe a 0,9 x hauteur d'ecran puis retour, menu modal (focus initial, Echap, bouton Fermer, retour du focus, verrou du defilement, fermeture a l'elargissement), survol du bouton (6,1:1), console propre.
- Apres la revue : couleurs derivees (`color-mix()`) mesurees conformes, fermeture au clic sur un lien du menu verifiee.
- Repli JS verifie en partie seulement : `commandForElement` retire du prototype, Chrome traite quand meme les attributs ; ouverture et fermeture justes, mais en double (avertissements « already open / closed » en console, propres au test).
- Non verifie : navigateur reellement sans commandes d'invocation, Firefox et Safari, lecteur d'ecran reel.

## Journal

> Entrees en ajout, la plus recente en premier. Au-dela de 250 lignes, de 15 ko ou de 10 entrees, le
> journal ancien s'archive dans `archives/<fiche>-journal.md` (voir `09-memoire.md`).

### 2026-12-24 — evolution : logo v3

Logo compact a la place des wordmarks. Toujours 150 px de large, mais 63 px de haut au lieu de 40 : la barre gagne une vingtaine de pixels.

**Difficulte** : `--esw-header-hauteur` restait a 69 px, les ancres sans marge propre arrivaient 19 px sous la barre (vu en revue).
**Solution** : jeton a 89 px, et haut de la scene Methode borne a ce jeton (surtitre rogne a 1366 x 650). A remesurer des que le logo ou sa largeur change.

### 2026-11-29 — creation

Widget Navigation, menu mobile en `<dialog>`, reglage de page « transparent sur le hero », barre fixe au defilement, wordmarks vectorises. Menu « Menu principal » et template Header remplis en local.

Revue (code-reviewer, wordpress-reviewer) : aucun bloquant. Corrige : couleurs en dur passees en `color-mix()` sur les jetons et `--esw-radius-pilule`, delais de transition annules en mouvement reduit, page en cours marquee dans la barre, `scrollbar-gutter: stable` a l'ouverture du menu, JS delegue (editeur), `bouton()` simplifie, hook `elementor/editor/after_enqueue_scripts` retire (inutile : l'apercu passe par `wp_enqueue_scripts`), limite de liens documentee. Ecarte : jetons pour chaque taille de police (valeurs propres au composant, relevees sur la maquette) ; saut de l'animation si l'on redescend pendant la sortie de 450 ms (rare, purement visuel) ; `wp_get_nav_menus()` dans `register_controls()` (servi par le cache des termes) ; URL par defaut absolues (persistees seulement si la cliente modifie le champ).

**Difficulte** : les wordmarks SVG de la charte s'affichaient en police de repli en `<img>` (texte non vectorise, police non embarquee). A la mesure, logo rogne a 147 px a 390 px (le `max-width: 100%` d'Elementor laissait la colonne `1fr` l'ecraser) et un debordement de 2 px du menu mobile qui n'etait qu'une transition pas encore finie.
**Solution** : texte des wordmarks converti en traces avec les polices de la charte (fontTools + HarfBuzz), verifie par superposition avec le SVG d'origine rendu avec ses polices ; `max-width: none` sur le logo ; remesure apres 2 s pour le menu, rien a corriger.
