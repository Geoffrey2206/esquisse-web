# Hero de l'accueil (widget Hero, intro animee)

**Domaine** : mise-en-page · **Creee** : 2026-11-29 · **Derniere intervention** : 2026-11-29

> Une fonctionnalite n'a **qu'une seule fiche** sur toute la vie du projet. Une nouvelle
> intervention sur le meme sujet enrichit celle-ci : la tete est reecrite, le journal recoit
> une entree. On ne cree jamais de seconde fiche.

## Objectif metier

Le hero de la maquette `Accueil v5` : une carte photo plein ecran, l'accroche, le titre « De *l'idee* a la realite. », un texte et le bouton « Demander mon diagnostic gratuit », avec l'intro animee de 5 s (photo qui recule, cadre trace jusqu'au bouton, compteur 0-100 %, mots du titre qui montent, entree de l'en-tete). La cliente change photos, cadrage, textes (et leurs versions mobile ou courtes) et lien dans Elementor, sans code.

## Decisions en vigueur

- **Widget maison « Hero de l'accueil »** (`esw-hero`, ADR 0001) pose seul dans un conteneur pleine largeur sans rembourrage de la page « Accueil » (ID 62 en local, page d'accueil du site). Le reglage de page « Transparent sur le hero » (fiche En-tete) y est actif, `hide_title` aussi.
- **Une seule chronologie CSS** : `--esw-hero-t` (`@property` `<number>`, **valeur initiale 1 = etat final**) animee de 0 a 1 en **5 s** (5,2 s dans la maquette, ramenee sous le seuil de WCAG 2.2.2), `cubic-bezier(.45,0,.55,1)` (ease-in-out quad de la maquette). Chaque element en tire son etat par `calc( clamp() )` sur les seuils de la maquette (table en tete de `hero.css`). Consequence : sans animation (mouvement reduit, editeur, `.esw-hero-sans-intro`), tout est en place sans regle supplementaire.
- **Le texte est rendu en PHP** : titre decoupe par mot saisi en `<span class="esw-hero__mot" style="--i: N">` (unite animee) ; les passages entre astérisques deviennent des `<em class="esw-hero__relief">` **a l'interieur** du mot, meme colles a une lettre ou a une ponctuation (`d'*idee*.`). Nombre impair d'astérisques : laisses visibles. `style="--i"` en ligne : une donnee lue par `calc()`, `attr()` type etant trop recent. Le JS ne produit aucun texte.
- **`hero.js` = geometrie seulement** : `d` des chemins `.esw-hero__cadre` (part du bord gauche du bouton, fait le tour a `--esw-hero-cadre-marge`, revient au bord droit ; sans amorce sous 768 px) et `.esw-hero__contour` (pilule), `offset-path` de la tete orange, classe `esw-hero--trace`. `ResizeObserver` + hook `frontend/element_ready/esw-hero.default` pour l'editeur. Marge et rayon du cadre sont des `@property <length>` : `getComputedStyle` les rend en px.
- **Premier `focusin` de la page → `esw-hero-sans-intro` sur `<html>`** : l'intro s'acheve d'un coup, aucun lien n'est atteint invisible. Classe a sens unique : un `:has( :focus-visible ) { animation: none }` relancerait l'intro a la sortie du focus.
- **Compteur** = `@property --esw-hero-pct <integer>` lu par `counter-reset`, dans un `<span aria-hidden>` (le contenu genere d'un `::after` du lien entrerait dans son nom accessible).
- **Bouton = pilule du Bouton d'appel agrandie** (trait `PiluleAppel`, mesures `--esw-appel-*` : 72 px, pastille 40, marge 16, texte `clamp(19px,1.75vw,24px)`), centre a 16 px du bas de la carte ; fond creme et ombre sur `::before` pour pouvoir les faire apparaitre. Inerte (`pointer-events`) jusqu'a t = 0,935 (4,1 s), comme la maquette. Ombre derivee de l'encre.
- **Variantes de textes** : accroche et texte « mobile » sous 768 px (`__large` / `__mobile`), textes du bouton « courts » sous 480 px (`__long` / `__court`, generique dans `bouton-appel.css`). La version masquee l'est par `display: none`.
- **Photo** : `<picture>` avec `<source media="(max-width: 767px)">` pour la photo mobile, `wp_get_attachment_image( 'full', loading=false, sizes=100vw )`. Pas de `fetchpriority` pose par le widget : l'optimiseur d'Elementor l'ajoute (et le doublait). Les logos portent `fetchpriority="auto"` pour qu'il ne le donne plus au wordmark de l'en-tete.
- **Voile** : jeton `--esw-color-voile` (`#042421`, `variables.css`), en `color-mix()` ; pas une couleur du kit.
- **En-tete** : son premier enfant entre a 1,93 s pendant 0,57 s (t 0,3 → 0,5), regle dans `hero.css` sous `body:has( .esw-hero )` ; sur l'enfant et pas sur `<header>`, dont les etats fixe / sortie ont leurs propres animations.
- **Recul au defilement** (+5 % sur 450 px) en `animation-timeline: scroll()`, sous `@supports` : rien ailleurs.
- **Ecarts assumes a la maquette** : intro de 5 s au lieu de 5,2 ; la pastille fait signe une fois, a 5,4 s, au lieu de boucler (WCAG 2.2.2) ; `100svh` (la barre d'adresse mobile cachait le bouton) ; italique du titre en 400 (500 non servie) ; survol du bouton garde sous 480 px (la maquette le coupait).
- Ecarte : GSAP (≈ 70 ko pour une chronologie) ; chronologie en `requestAnimationFrame` (flash au demarrage du JS differe, et rien sans JS) ; cadre en `<rect>` etire en `preserveAspectRatio="none"` (coins deformes, depart impose au coin).

## Fichiers et fonctions

- `src/Elementor/Widgets/Hero.php` — controles (Photo, Textes, Bouton), `render()`, `photo()`, `accroche()`, `paragraphe()`, `variantesMobile()`, `motsDuTitre()`.
- `src/Elementor/Widgets/PiluleAppel.php` — trait `piluleAppel( $lien, $options )` : balisage du bouton d'appel, option `avant` (balisage sur), `variantesTexte()`. Utilise par `BoutonAppel` et `Hero`.
- `assets/css/components/hero.css` — chronologie, `@property`, mise en page, mobile 767 / 479 px, entree de l'en-tete, mouvement reduit, editeur.
- `assets/js/components/hero.js` — `geometrie()`, `tracer()`, `initialiser()`, focus.
- `assets/css/variables.css` — jeton `--esw-color-voile`.
- `assets/css/components/bouton-appel.css` — mesures `--esw-appel-*`, enveloppe `__contenu`, `__long` / `__court`.
- `src/Elementor/Widgets/LogoTheme.php` — `fetchpriority="auto"` sur les logos.

## Points de vigilance

- **Seuils en double** : les durees de l'en-tete (1,93 s / 0,57 s), de l'inertie du bouton (4,1 s) et du signe de la pastille (5,4 s) sont les seuils t convertis par la courbe ; changer la duree ou la courbe de l'intro oblige a les recalculer (`k` tel que ease(k) = t).
- `hero.js` lit le bouton (`offsetTop`, `offsetLeft`) pour placer le cadre : sans lien saisi, pas de bouton, le cadre se ferme au centre du bas.
- Le point de rupture 768 px du cadre (`AVEC_AMORCE` dans `hero.js`) suit celui de `hero.css` (767) : les garder ensemble.
- Sans `@property` (navigateurs anciens), `--esw-hero-t` passe de 0 a 1 d'un coup a mi-parcours : etat final garanti, intro perdue.
- La photo est le LCP : l'optimiseur d'Elementor ne lui donne `fetchpriority=high` que si aucune image plus haut dans la page n'en a deja (voir `LogoTheme`).
- Le delai de 5,4 s du signe de la pastille se rejoue a chaque retour du hero a l'ecran (`bouton-appel.js` retire puis remet la classe) : le signe attend apres un defilement. Mineur, laisse en l'etat.
- Pour l'intro, seul le clavier la passe (un clic de souris aussi, par le focus) ; l'en-tete reste invisible ~2 s.
- En local, l'intro demarre 1 a 1,5 s apres la navigation (premier rendu) : a mesurer en production.
- Page Accueil, photos (« Hero accueil — bureau », « … (mobile) », alt identique) et page d'accueil du site poses par un script jetable non conserve : a refaire en preprod (ou exporter la page).

## Tests

- Pas de test automatise. Verifie le 2026-11-29 en Chrome headless (agent render-inspector) : etat final a 1440 (carte 1408 x 868, h1 86 px, bouton 500 x 72 a 16 px du bas, cadre 1352 x 788), chronologie a 0,5 / 1,5 / 2,6 / 4 / 5 s conforme aux seuils, 800 px (amorce du cadre au bord du bouton), 390 px en emulation (photo mobile, textes mobile et courts, texte a 128 px du bas, bouton 310 px, pas de debordement), mouvement reduit (etat final a 0,2 s), Tab reel a 1 s (intro achevee, en-tete visible), survol (fond 488 x 60), non-regression du bouton du pied de page (60 px, pastille 36, survol 48), `fetchpriority=high` unique sur la photo, console propre. `node --check` sur `hero.js`.
- Non verifie : Firefox et Safari (`@property`, `offset-path`, `animation-timeline`), edition dans l'editeur Elementor (hook `element_ready`, absence d'intro), lecteur d'ecran reel, vrai appareil mobile.

## Journal

> Entrees en ajout, la plus recente en premier. Au-dela de 250 lignes, de 15 ko ou de 10 entrees, le
> journal ancien s'archive dans `archives/<fiche>-journal.md` (voir `09-memoire.md`).

### 2026-11-29 — creation

Widget Hero, trait `PiluleAppel` extrait de `BoutonAppel`, mesures du bouton d'appel en proprietes, page Accueil creee et posee en page d'accueil, photos de la maquette importees (recuperees par `read_file` de l'artefact, qui les depose dans le scratchpad).

**Difficulte** : reproduire une chronologie React (un `setState` par image) sans JS de rendu, sans flash au chargement d'un script differe et avec un etat final garanti sans JS. Puis, au premier rendu : `fetchpriority="high"` en double sur la photo, et en realite pose sur le wordmark masque de l'en-tete.
**Solution** : une propriete `@property` animee dont la valeur initiale est l'etat final, tout le reste en `calc()`. Pour la priorite : l'optimiseur d'Elementor (`modules/image-loading-optimization`) re-ajoute `fetchpriority` a une image qui l'a deja et le donne au premier `<img>` de plus de 50 000 px² ; `fetchpriority="auto"` sur les logos, rien sur la photo.

Revue (code-reviewer, wordpress-reviewer) : aucun bloquant. Corrige : espace parasite du titre quand l'astérisque touche une lettre ou une ponctuation (relief deplace a l'interieur du mot) ; intro ramenee a 5 s (WCAG 2.2.2) et delais recalcules ; voile en jeton, ombre derivee de l'encre ; `phpcs:disable` du gabarit remplace par un `phpcs:ignore` par `echo` ; crochet de l'editeur branche tout de suite si Elementor est deja initialise. Ecarte : `fetchpriority="high"` pose par le widget (c'est ce qui le doublait) ; `width`/`height` sur l'image de repli (absolue, pas de decalage) ; `ResizeObserver` sur le bouton (ses dimensions ne dependent que de la carte) ; fusion de `variantesMobile` et `variantesTexte` (points de rupture et classes differents, a revoir a la troisieme) ; delai de signe rejoue au retour a l'ecran (mineur).
