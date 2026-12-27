# Methode de l'accueil (widget Methode, roue et scene collante)

**Domaine** : mise-en-page · **Creee** : 2026-11-29 · **Derniere intervention** : 2026-12-27

> Une fonctionnalite n'a **qu'une seule fiche** sur toute la vie du projet. Une nouvelle
> intervention sur le meme sujet enrichit celle-ci : la tete est reecrite, le journal recoit
> une entree. On ne cree jamais de seconde fiche.

## Objectif metier

La section `#methode` de la maquette `Accueil v5`, sous les services : surtitre « Methode », titre « Un seul interlocuteur, du premier echange au suivi de votre site. », puis cinq etapes (Premier echange, L'esquisse, La maquette, Le developpement, La mise en ligne). La section reste a l'ecran pendant que les etapes defilent : les titres glissent dans une fenetre, le texte de l'etape lue s'affiche dessous avec une barre de progression, et une grande roue a droite tourne d'un cran par etape en montrant sa photo, une pastille teal portant le mot de l'etape face au texte, reliee par un trait pointille orange. La cliente change textes, mots de la roue, photos et leur cadrage dans Elementor.

## Decisions en vigueur

- **Mouvements lies au defilement en animations natives** (2026-12-27, « ca rame » sur telephone) : `creerAnimations()` anime traits, pastilles, titres et progression par `element.animate()` sur une `ViewTimeline` (plage `contain`) ; sans elle, memes animations en pause, `currentTime` pose a chaque image. Remplace la variable `--esw-methode-pos`, qui faisait recalculer le style de toute la section a chaque image : ne pas y revenir. Ecartes, mesures a l'appui : variable posee sur les seuls elements mobiles (moitie du gain), `@property` non heritee (pire).
- **Mobile : simple fondu des textes** (0,2 s puis 0,45 s), sans volet ni masque. `--esw-methode-haut` n'est remesuree que si la largeur change (la barre d'adresse change la hauteur en plein defilement).
- **Textes des etapes balayes de gauche a droite, a partir de 768 px** (demande le 2026-12-27), l'inverse en remontant : un volet masque glisse et le texte glisse d'autant en sens inverse (`transform` seuls, `methode.js` pose volet et texte). Ecartes, mesures a l'appui : `mask-position` anime (repeint a chaque image, a-coups), un `<span>` anime par mot (plus lourd). La pastille active grandit par `scale`, plus par `width`. Barre de progression fixe, sous la hauteur du plus long texte (`--esw-methode-haut`).
- **Widget maison « Methode de l'accueil »** (`esw-methode`, ADR 0001) portant toute la section, en-tete compris : surtitre et titre sont places dans la scene collante, des widgets natifs ne s'y positionneraient pas. Repeteur d'etapes : titre, texte, mot de la roue, photo, point de cadrage x / y (`--esw-methode-x/-y` par `selectors` `{{CURRENT_ITEM}}`, lus en `object-position`).
- **Contenu = vraie liste** `<ol>` : `h3` (numero `aria-hidden` + titre) et `p` par etape. **A plat** sans JS, en mouvement reduit, dans l'editeur et sans `container-type` : en-tete puis etapes empilees, devant la roue arretee sur l'etape 1. La roue entiere est `aria-hidden`, photos `alt=""` et `loading="lazy"` force.
- **Mode anime** (`.esw-methode--anime`, pose par `methode.js`) : section de `100vh + (n − 1) × 105vh` (80vh sous 768 px), scene `sticky` de 100vh. Le script lance les animations liees au defilement et pose **`est-active`** sur etape, photo et pastille de l'etape arrondie ; il n'ecoute le defilement que quand la section est a l'ecran (`IntersectionObserver`), une mesure par image. **Course = hauteur de la section − hauteur de la scene**, jamais `innerHeight` : sur mobile celui-ci varie avec la barre d'adresse alors que la scene fait `100vh`, et la progression n'atteignait pas la derniere etape.
- **Toute la geometrie en CSS**, d'apres les formules de la maquette, en unites de la scene (`container-type: inline-size`, `cqw`) : retrait gauche `clamp(24px, 6cqw, 96px)`, roue `max(340px, min(150vh, 1500px, 130cqw, (100cqw − 538px − gauche) × 1,25))` (la boucle « reduire tant que le texte n'a pas 400 px » de la maquette, resolue), texte `clamp(300px, …, 500px)`, roue rentree de 30 % de sa taille (22 % mobile). Rotation `−pos × 360°/n` ; pastille i a `180° + i × pas + rotation` (l'etape lue revient toujours a 180°) ; opacite, echelle et fondu des titres selon la distance `|i − pos|` : `clesTitre()` dans `methode.js`.
- **Fenetre des titres sans `mask-image` ni `overflow`** : les textes, enfants des `li`, sont positionnes sous la fenetre ; un masque ou un `overflow` les aurait coupes. Le fondu aux bords est un facteur d'opacite par titre (`clamp(0, (1,7 − d) / 1,088, 1)`, la rampe du masque de la maquette).
- **Barre de progression recopiee dans chaque etape** (decorative) : elle suit le texte de l'etape, dont la hauteur varie, sans mesure en JS.
- **Textes des etapes inactives a `opacity: 0`, pas masques aux technologies d'assistance** : un lecteur d'ecran lit la liste entiere, titre puis texte.
- **Mobile (≤ 767 px)** : roue en fond, centree a 64 % de la hauteur, opacite 0,55, voile creme degrade ; trait pointille masque ; texte 17 px.
- **Deux classes** sur titre, nom d'etape et image : `.elementor-kit-N h2 / h3` imposent la typographie du kit, `.elementor img` impose `height: auto` (photo paysage ecrasee en haut du disque).
- Pastille au repos : 16 × 16 px sans rembourrage (le rembourrage de la pastille active en faisait un ovale de 20 × 16).
- Ecarte : en-tete en widgets natifs (non positionnable dans la scene collante) ; calcul de la geometrie en JS (la maquette le fait, le CSS suffit) ; liste de titres dupliquee `aria-hidden` pour l'animation (doublon de contenu) ; mesure JS de la hauteur des textes pour placer une barre unique ; plafond du nombre d'etapes (conseil dans le panneau, une section plus longue reste correcte) ; tailles de police en jetons (dette commune a toutes les sections, a traiter en une fois).

## Fichiers et fonctions

- `src/Elementor/Widgets/Methode.php` — `champsEtape()`, `etapesParDefaut()`, `render()`, `etape()`, `roue()`, `photo()`.
- `assets/css/components/methode.css` — a plat, puis `.esw-methode--anime`, puis mobile 767 px.
- `assets/js/components/methode.js` — `clesTitre()`, `creerAnimations()`, `animer()` : mode anime, `est-active`.
- `src/Elementor/WidgetsManager.php` — widget, style et script `esw-methode`.

## Points de vigilance

- **Photos en WebP** (2026-12-24, medias 263 a 267, qualite 72) a la place des JPEG 66 a 70, gardes dans la mediatheque (68 sert a un article). En base, a reporter en preprod. Sources de 1200 px de large : les deux photos 16/9 sont encore etirees de 12 % a 1280, il faudrait des originaux plus grands.
- **Sources des photos** (Pexels, credit non obligatoire, donne dans les Mentions legales, page 148, en base) : esquisse = 196644 (picjumbo.com), maquette = 326512 (Tranmautritam), premier echange = 7255320 (MART PRODUCTION, retouchee). Developpement et mise en ligne : origine non verifiee.
- Le `sizes` des photos recopie la formule de la roue (`methode.css`) : les changer ensemble. Voir [[realisations-accueil]] (`PhotoRognee`).

- **Ecran large mais peu haut** (≤ 760 px ; 2026-12-24) : lignes de 48 px, titres reduits, sinon le titre (4 lignes) touche les etapes et le texte du developpement (6 lignes) sort en bas. Textes des etapes revus le meme jour (en base) : l'apres mise en ligne passe par un contrat de maintenance ou un devis.
- **Sticky** : aucun ancetre de `.esw-methode__scene` ne doit avoir `overflow: hidden / auto`, `transform`, `filter` ou `contain` (aujourd'hui : `body` en `overflow-x: clip`, sans effet). Le conteneur Elementor `#methode` doit rester sans debordement masque.
- Le rappel « ne pas masquer le debordement » est aussi dans la description du repeteur.
- Le conteneur `#methode` : pleine largeur, rembourrage 0, fond global `creme`. Un rembourrage decalerait la roue et la scene.
- Textes d'etape : trois ou quatre lignes au plus (rappel dans le panneau) : un texte plus long descend sous la barre et peut sortir de l'ecran sur un petit mobile.
- La hauteur de section suit le nombre d'etapes ; de 3 a 6 conseille. Avec une seule etape, pas d'animation (le script s'arrete), la section reste a plat.
- Widget mis en cache (`is_dynamic_content()` a `false`) : apres modification du rendu, purger `_elementor_element_cache` de la page.
- Section posee par un script jetable non conserve (`Document::save()`, `--user=1`), comme hero et services : a refaire en preprod (ou exporter la page). Photos importees : ID 66 a 70, textes alternatifs renseignes (inutilises par le widget).

## Tests

- Pas de test automatise. Mesure le 2026-11-29 en Chrome headless (agent render-inspector), defilement reel aux positions 0 / 0,5 / fin. A 1440 × 900 : section 4680 px (900 + 4 × 945), scene collee (top 0), `pos` 0 / 2 / 4 et etape active 0 / 2 / 4 ; roue 1019,5 px centree a y = 450, bord gauche a 624 ; traits -0 / -144 / -288deg ; h3 actif opacite 1 teal, voisins 0,26 / scale 0,86, autres 0 ; un seul texte visible ; pastille active 132 px centree sur le bord gauche de la roue, les autres 20 px ; trait pointille de 40 px finissant 12 px avant la pastille ; barre 0 / 0,5 / 1 ; en-tete top 108, h2 42 px, sans chevauchement avec la fenetre des titres (321-579) ; texte actif et barre sous la fenetre, dans l'ecran (bas 732). A 390 × 844 : section 3544,8 (844 + 4 × 675), roue 507 px a 0,55, trait masque, h2 28 px, bas de la barre 686. `scrollWidth` = largeur de la fenetre. Mouvement reduit : pas de mode anime, liste a plat, tous les textes a opacite 1. Ancre `#methode` : debut de section sous le header. PHPCS, `node --check`.
- Remesure apres les correctifs de revue : image = disque aux 5 etapes (927,7 px a 1440, 461,4 a 390), `object-position` par etape ; fin de course `pos` 4,0000 / 3,9999 et barre pleine aux deux largeurs ; pastilles inactives 16 × 16.
- 2026-12-27, processeur ralenti 4 fois, 412 × 780 en densite 3 : recalcul de styles de 21 a 3 ms par image, 60 images par seconde tenues, avec ou sans `ViewTimeline`. Positions et opacites egales a l'ancien rendu (moins de 1 px) a 412, 820 et 1440 px, 7 points de defilement.
- Non verifie : Firefox et Safari (`cqw`, `rotate` / `scale` / `translate` en proprietes, `color-mix`), editeur Elementor (repeteur, apercu a plat), lecteur d'ecran reel, vrai appareil mobile (barre d'adresse et `100vh`), console du navigateur.

## Journal

> Entrees en ajout, la plus recente en premier. Au-dela de 250 lignes, de 15 ko ou de 10 entrees, le
> journal ancien s'archive dans `archives/<fiche>-journal.md` (voir `09-memoire.md`).

### 2026-12-27 — ralentissement sur telephone

Animations natives liees au defilement a la place de `--esw-methode-pos`, fondu simple des textes sous 768 px.

### 2026-12-24 — correctifs d'accessibilite (audit `.claude/audits/2026-12-24-web-moderne.md`)

Numeros d'etape en `--esw-color-orange-texte` (4,9:1) : l'orange de la charte faisait 2,67:1 sur creme.

### 2026-11-29 — creation

Widget Methode, feuille et script, section posee sous les services de la page Accueil, cinq photos de la maquette importees (ID 66 a 70).

**Difficulte** : la maquette calcule toute la scene en JS a chaque defilement (taille de roue par boucle, positions, opacites), et masque la fenetre des titres par `mask-image`, qui aurait aussi coupe les textes places sous elle tout en restant dans la meme liste semantique.
**Solution** : geometrie resolue en CSS (unites `cqw`, valeur absolue par `max()`), un seul nombre pose par le script ; fondu des titres par opacite plutot que par masque. Puis, au premier rendu, les photos paysage ne remplissaient pas le disque : `.elementor img { height: auto }` passait devant la classe seule, corrige par une seconde classe.

Revue (code-reviewer, wordpress-reviewer) : aucun bloquant. Corrige : course mesuree sur la scene et non sur `innerHeight` ; pastille au repos ronde ; conseil 3-6 etapes et rappel du debordement dans le panneau. Ecarte : plafond d'etapes, jetons de police (dette de serie), suppression du repli `<img>` par URL (meme compromis que Services).
