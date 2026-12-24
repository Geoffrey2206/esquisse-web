# A propos de l'accueil (widget A propos, portrait revele au defilement)

**Domaine** : mise-en-page · **Creee** : 2026-12-06 · **Derniere intervention** : 2026-12-14

> Une fonctionnalite n'a **qu'une seule fiche** sur toute la vie du projet. Une nouvelle
> intervention sur le meme sujet enrichit celle-ci : la tete est reecrite, le journal recoit
> une entree. On ne cree jamais de seconde fiche.

## Objectif metier

La section `#apropos` de la maquette `Accueil v5`, entre les avis et le pied de page, oubliee a l'integration de l'accueil : portrait de Geoffrey-Alexandre Contat, surtitre « A propos », nom en titre, quatre paragraphes de parcours, citation en italique a filet orange. Sur ordinateur, la scene reste a l'ecran pendant que le portrait s'ouvre en cercle, passe du gris a la couleur, que l'anneau orange se trace, puis que les textes montent un a un. Sur mobile, la photo collee en plein ecran s'ouvre en disque, grandit jusqu'a couvrir l'ecran, se voile de creme, et le texte defile par-dessus. Textes, citation, photo et point visible se modifient dans Elementor.

## Decisions en vigueur

- **Widget maison « A propos de l'accueil »** (`esw-apropos`, ADR 0001) portant toute la section, en-tete compris : portrait et textes sont dans la meme scene collante, comme la Methode. Reglages : surtitre, titre, texte (WYSIWYG, `parse_text_editor()` + `wpautop` + `wp_kses_post`), citation, photo, point visible x / y (`--esw-apropos-x/-y` et `--esw-apropos-yn` sans unite, par `selectors`). Textes de la maquette par defaut.
- **A plat** sans JS, en mouvement reduit et dans l'editeur : portrait rond et textes, dans leur etat final (les variables valent par defaut `p = 1`). Grille `auto-fit` 380 px : deux colonnes, une seule sous ~860 px.
- **Le script ne pose que la progression** : `--esw-apropos-p` (0 a 1, ordinateur : depuis le haut de section a 0,6 ecran, course = hauteur − 0,4 ecran) ou `--esw-apropos-t` (0 a 3, mobile : haut de section en hauteurs d'ecran, mesure sur le portrait colle et non `innerHeight`). Ouverture, filtres, anneau, opacites : formules de la maquette en CSS, `c(x, y)` ecrit `clamp( 0, ( v − x ) / ( y − x ), 1 )`. L'ease-in-out de l'agrandissement mobile est remplace par un smoothstep (`g² (3 − 2g)`), sans condition en CSS.
- **Ordinateur anime (>= 768)** : section 240vh, scene `sticky` 100vh, haut rembourre de la hauteur du header + 16 px ; **toujours deux colonnes** (en une seule, portrait et textes depassaient l'ecran d'une tablette). Rang des textes : titre 0, deux premiers paragraphes 1, suivants 2, citation 3 ; surtitre a part.
- **Mobile anime (<= 767)** : scene et grille en `display: contents`, le portrait colle seul (100vh, dans le flux), le contenu le suit avec 60vh de marge (a 160vh du haut de section, comme la maquette) : il entre par le bas a t = 1,6, quand le disque couvre l'ecran et que le voile monte, puis passe par-dessus le portrait colle. **Disque centre sur le point visible vertical** (`--esw-apropos-cy`, borne sous le header et au-dessus du bas), pas a 46 % comme la maquette : la photo remplit l'ecran en hauteur, le recadrage vertical n'a pas d'effet et le disque a 46 % montrait le pull, pas le visage. Rayon final = distance au coin le plus loin (`hypot()`). Chaque bloc de texte apparait en entrant a l'ecran (`est-vue` par `IntersectionObserver` du script, transition CSS) : `esw-apparition` aurait anime les memes `opacity` / `translate` que la progression sur ordinateur.
- **Citation en `<p>`**, pas en `<blockquote>` : ce sont ses propres mots, pas une source citee.
- Photo : `loading="lazy"` force, `sizes` « 100vh » sur mobile (elle remplit l'ecran en hauteur). Texte alternatif lu dans la mediatheque.
- Revue : `hypot()` garde aussi l'animation ordinateur, qui ne s'en sert pas (supporte partout depuis 2023, repli a plat accepte) ; `--esw-header-hauteur` fixe (89 px depuis le logo v3) borne le disque et la scene, header mesure a 88 px, barre d'administration non prise en compte (visiteurs connectes seulement).
- Ecarts assumes a la maquette : trait orange du surtitre aussi sur ordinateur (comme toutes les sections) ; deux colonnes de 768 a ~860 px ; disque mobile centre sur le visage.

## Fichiers et fonctions

- `src/Elementor/Widgets/APropos.php` — `texteParDefaut()`, `render()`, `sansCoupure()` (mots composes du titre sur une ligne, en CSS : le nom garde son vrai trait d'union), `portrait()`, `photo()`.
- `assets/css/components/apropos.css` — a plat, anime ordinateur (`min-width: 768px`), mobile (a plat puis anime).
- `assets/js/components/apropos.js` — `animer()` : `mesurer()` (p ou t), observateur `lignes` (`est-vue`).
- `src/Elementor/WidgetsManager.php` — widget, style et script `esw-apropos`.

## Points de vigilance

- **Sticky** : aucun ancetre du portrait (mobile) ou de la scene (ordinateur) en `overflow: hidden / auto`, `transform`, `filter` ou `contain`. Le conteneur Elementor `#apropos` : pleine largeur, rembourrage 0, fond global `creme`, sans debordement masque. `.esw-apropos` est en `overflow-x: clip` (sans effet sur le collage).
- Le « point visible vertical » doit viser le **visage** : sur mobile il place le disque, pas seulement le recadrage.
- Texte : **enregistre dans la page** depuis le 2026-12-14, les quatre paragraphes et la citation reecrits le 2026-12-24 (citation aussi en base desormais ; bas a 683 a 1024 × 768) (le defaut du widget reste celui de la maquette). Les quatre paragraphes actuels tiennent a l'ecran a 1024 × 768 (bas de la citation a 697, 71 px de marge ; 674 avec le texte de la maquette) : peu de place pour allonger.
- Widget mis en cache (`is_dynamic_content()` a `false`) : apres modification du rendu ou des `selectors`, purger `_elementor_element_cache` et `_elementor_css` de la page 62.
- Section posee par un script jetable non conserve (`Document::save()`, `--user=1`) apres `.esw-avis` ; photo : media 12 (« Portrait chaleureux dans une bibliotheque cosy »), texte alternatif « Portrait de Geoffrey-Alexandre Contat » saisi a cette occasion. A refaire en preprod (ou exporter la page).
- L'optimiseur d'images d'Elementor ajoute son propre `loading="lazy"` : l'attribut est double dans le HTML (meme cas sur la Methode), sans effet.

## Tests

- Pas de test automatise. Mesure le 2026-12-06 en Chrome headless (agent render-inspector, defilement reel). Ordinateur 1440 × 900, 1024 × 768, 820 × 1180 : section 240vh, scene collee (top 0) ; aux jalons p = 0 / 0,3 / 0,55 / 0,75 / 1 : cercle 12 % → 50 % (atteint a 0,55), grayscale 1 → 0, contrast 1,25 → 1, echelles 1,15 → 1 et 0,6 → 1, anneau −120 → −60deg, trace 0 → 92 (le `calc()` de `stroke-dasharray` est applique) ; titre visible a 0,45, paragraphes 1-2 a 0,55, 3-4 a 0,65, citation a 0,75. Deux colonnes aux trois largeurs, portrait 480 / 445,5 / 356,7, bas de la citation dans l'ecran (784 / 674 / 922), surtitre sous le header ; h2 50 / 38,9 / 32 px ; pas de debordement horizontal. Mobile 390 × 844 : portrait colle 390 × 844, marge du contenu 506,4 (60vh) ; rayon 0 → 152,1 → couverture, grayscale, anneau et voile aux seuils attendus ; toutes les lignes `est-vue` a opacite 1 en fin de section. Mouvement reduit : a plat, etat final, textes visibles. PHPCS, `node --check`.
- Remesure apres centrage du disque mobile : centre 245,1 px (69 + 152,1 + 24), `transform-origin` identique, rayon final 649,8 pour un coin le plus loin a 629,8 (4 coins couverts) ; visage entier dans le disque a t = 1 ; ordinateur inchange.
- Non verifie : console JS (l'outil ne la remonte pas), Firefox et Safari (`hypot()`, `clip-path` en `calc()`, `scale` / `rotate` / `translate` en proprietes), editeur Elementor (WYSIWYG, apercu a plat), vrai appareil mobile (barre d'adresse et `100vh`), lecteur d'ecran reel.

## Journal

> Entrees en ajout, la plus recente en premier. Au-dela de 250 lignes, de 15 ko ou de 10 entrees, le
> journal ancien s'archive dans `archives/<fiche>-journal.md` (voir `09-memoire.md`).

### 2026-12-14 — evolution (texte)

Texte reecrit et valide dans Notion (fiche [[seo-referencement]]) : experience terrain reliee au quotidien des clients, plus d'« Apres… », cible et zone citees une fois ; seuls les faits de la maquette sont repris. Ecrit dans le reglage `texte` de la page 62.

**Difficulte** : aucune ; texte 15 % plus long, verifie a l'ecran (render-inspector : 1440 / 1024 / 820, bas de citation 823 / 697 / 956 ; mobile, tous les blocs a l'opacite 1).
**Solution** : —

### 2026-12-06 — creation

Section `#apropos` oubliee a l'integration de l'accueil : widget A propos, feuille et script, section posee apres les avis sur la page Accueil (62), texte alternatif de la photo 12 renseigne.

**Difficulte** : la maquette calcule chaque image en JS (rayon du disque, filtres, opacites de sept lignes) et tient deux balisages distincts, ordinateur et mobile. Puis, a la mesure mobile, le disque centre a 46 % de l'ecran montrait le pull : la photo remplit l'ecran en hauteur, son point visible vertical ne recadrait rien.
**Solution** : un seul balisage, la scene et la grille passees en `display: contents` sur mobile pour que le portrait colle seul ; deux progressions posees par le script, tout le reste en CSS. Disque centre sur le point visible vertical, borne sous le header.

Revue (code-reviewer, wordpress-reviewer) : aucun bloquant. Corrige : commentaire du script (observation des lignes a toutes les largeurs), formulation de la fiche sur la position du texte mobile (160vh, voulu par la maquette, pas un recouvrement manque). Ecarte : garde `hypot()` limitee au mobile (supporte partout), hauteur reelle du header en variable (dette commune), defauts des paragraphes sans `__()` (meme choix que les etapes de la Methode), `sizes` mobile a 100vh (variante un peu trop grande, sans effet).
