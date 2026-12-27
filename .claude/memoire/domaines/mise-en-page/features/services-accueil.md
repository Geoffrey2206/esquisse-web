# Services de l'accueil (widget Services, en-tete de section, apparition)

**Domaine** : mise-en-page · **Creee** : 2026-11-29 · **Derniere intervention** : 2026-12-26

> Une fonctionnalite n'a **qu'une seule fiche** sur toute la vie du projet. Une nouvelle
> intervention sur le meme sujet enrichit celle-ci : la tete est reecrite, le journal recoit
> une entree. On ne cree jamais de seconde fiche.

## Objectif metier

La section `#services` de la maquette `Accueil v5`, sous le hero : un en-tete (surtitre « Services » suivi d'un trait orange, titre « Pense pour vos besoins *reels.* », texte, bouton « Tous les services ») et quatre cartes (Site vitrine, Boutique en ligne, Suivi et maintenance, Projet sur mesure) a photo ronde. Au survol, l'arc orange de l'anneau tourne et la photo grossit ; sur mobile, la photo sort a moitie de l'ecran. Tout apparait au defilement. Les cartes sont les services du type de contenu `esw_service` (fiche [Pages Services](services-pages.md), ADR 0005) : la cliente change textes, photos et cadrage mobile dans le menu Services, la selection et l'ordre des cartes dans le widget.

## Decisions en vigueur

- **En-tete en widgets natifs** (Titre « Surtitre », Titre h2, Editeur de texte, Bouton) dans un conteneur portant le marqueur **`esw-entete-section`** : `AssetsManager::SECTIONS` charge alors `entete-section.css`, qui n'ajoute que ce qu'Elementor ne sait pas faire : trait `::after` du surtitre (classe `esw-surtitre` sur le widget) (plus d'`<em>` dans les titres depuis le 2026-12-24), `text-wrap`. Couleurs et typographies par les globaux du kit (`surtitre`, `titresection`, `gris`, `primary`). Reutilisable tel quel pour Realisations et Avis.
- **Deux boutons « Tous les services »** : celui de l'en-tete masque sur mobile, un second sous les cartes masque sur ordinateur et tablette (visibilite responsive native), comme la maquette. Bouton secondaire en reglages natifs : fond transparent, bordure 1 px `filet`, texte `primary`, survol `#22231F12` (encre a 7 %).
- **Widget maison « Services de l'accueil »** (`esw-services`, ADR 0001) pour la grille seule, **lu depuis le type de contenu** (ADR 0005) : reglage « Services affiches » (SELECT2 multiple, ordre de selection ; vide = tous dans l'ordre « Ordre ») et texte de lien commun (« Decouvrir », fleche `aria-hidden`). Carte = service : mot-cle, nom, extrait, mention (duree), photo (image mise en avant), photo mobile et cadrage en champs. Rendu par `Services\Cartes` (aussi « Les autres services » de la page d'un service). Carte entiere en `<a>` vers la page du service, contenu en `<span>` + `<h3>` (contenu valide d'un lien). Widget dynamique (`is_dynamic_content()` vrai) : jamais mis en cache.
- **Photo decorative, `alt=""` force** : le titre de la carte, dans le meme lien, la nomme deja ; un alt doublait l'annonce. `loading="lazy"` force : WordPress epargnait la premiere, la prenant pour une image de tete.
- **Anneau SVG** (cercle 0,8 px teal, arc 1,4 px orange) : l'arc tourne par la propriete `rotate` (`--esw-services-arc` + `--esw-services-tour`, 55deg au survol / `:focus-visible`). Angles de depart -20 / 40 / 110 / 190deg en `nth-child(4n+…)` : du decor, pas un reglage.
- **Mobile (≤ 767 px)** : cercle de 250 px a `left: -125px`, la carte reculant de `--esw-gouttiere` (le rembourrage lateral de la section, saisi `var(--esw-gouttiere)` dans Elementor) : son centre tombe sur le bord de l'ecran. La photo est placee par trois champs du service (point x / y en %, taille) ecrits en proprietes CSS (`--esw-services-x/-y/-zoom`) dans l'attribut `style` de la carte (`Cartes::carte()`) : `left: 75%; top: 50%` + `translate: -x -y` (le % de `translate` se rapporte a la photo elle-meme). Photo principale en carre `zoom × 100 %` en `object-fit: cover` ; photo mobile (dans un `<picture>`) a sa hauteur naturelle. Valeurs de la maquette reprises dans les services. Ordre de l'accueil (vitrine, boutique, suivi, sur mesure) fixe par le reglage du widget, distinct de celui de la page Services.
- **Pieds de carte alignes** : texte en `flex: 1 0 auto` (carte etiree a la hauteur de la rangee de grille), `min-height: 4.6em` gardee (trois lignes au moins) ; `flex: none` sur mobile.
- **Apparition au defilement partagee** (`apparition.js`) : toute classe **`esw-apparition`** (posee dans Elementor ou par un widget), `data-esw-delai` en ms (cartes : 0 / 100 / 200 / 300). WAAPI `opacity` + `translate` 32 px, 900 ms, `cubic-bezier(.2,.7,.2,1)`, en pause jusqu'a l'`IntersectionObserver` (seuil 0,12), puis annulee une fois finie. **Rien n'est masque en CSS** : sans JS, en mouvement reduit, dans l'editeur ou sans support, tout est la. Ce qui est deja a l'ecran au chargement n'est pas anime. `focusin` dans un element en attente → `finish()`.
- **Script charge de deux facons, un seul handle** `esw-apparition` : par marqueur (`AssetsManager::SCRIPTS`) et par `get_script_depends()` du widget (enregistre dans `WidgetsManager`). `AssetsManager::script()` met en file par le seul handle s'il est deja enregistre : une seule declaration fait foi.
- Ecarte : animation d'entree native d'Elementor (ni 32 px, ni la courbe, ni le decalage entre cartes) ; en-tete integre au widget (pas reutilisable, moins editable) ; masquage initial en CSS (contenu invisible sans JS) ; angle de l'arc en reglage (decor) ; `aria-hidden` sur le mot-cle (contenu visible).

## Fichiers et fonctions

- `src/Elementor/Widgets/Services.php` — reglages et `render()` seuls.
- `src/Services/Cartes.php` — `rendre()`, `carte()`, `photo()` ; anneau par `Support\Anneau::svg()`.
- `assets/css/components/services.css` — grille, anneau, survol, mobile 767 px.
- `assets/css/components/entete-section.css` — surtitre, relief du titre (marqueur `esw-entete-section`).
- `assets/js/components/apparition.js` — apparition au defilement (classe `esw-apparition`).
- `src/AssetsManager.php` — marqueurs `esw-entete-section`, `esw-apparition` ; `script()` respecte un handle deja enregistre.
- `src/Elementor/WidgetsManager.php` — widget, style `esw-services`, script `esw-apparition`.

## Points de vigilance

- **Rembourrage lateral de la section** : le recul mobile des cartes lit `--esw-gouttiere`, pas le reglage Elementor. Le changer dans le conteneur `#services` decale le cercle sans erreur (rappel dans la description du repeteur).
- Le widget n'est plus mis en cache depuis le 2026-11-30 (lecture du type de contenu). Les autres widgets de la page le sont toujours.
- Un element `esw-apparition` hors ecran au chargement reste a `opacity: 0` tant qu'il n'est pas entre dans la fenetre : une capture ou une mesure sans defilement reel le lit invisible.
- La logique de photo (`<picture>` + repli) est dupliquee entre `Cartes::photo()` et `Hero::photo()` : extraire au troisieme usage.
- Le nom accessible d'une carte-lien concatene mot-cle, titre, texte, duree et « Decouvrir » : long, accepte pour une carte-lien.
- Liens des cartes : la page de chaque service (`/services/{slug}/`), plus d'ancres.
- Section posee par un script jetable non conserve (`Document::save()`, `--user=1`), comme le hero : a refaire en preprod (ou exporter la page). Textes alternatifs des cinq photos renseignes dans la mediatheque d'apres la maquette (inutilises par le widget, utiles ailleurs).

## Tests

- Pas de test automatise. Verifie le 2026-11-29 en Chrome headless (agent render-inspector) : a 1440, contenu 1144 px centre, padding 120, en-tete (bloc 640, bouton aligne en bas, 64 px avant la grille), surtitre 14 px + trait 28 × 1,5 orange, h2 56 px et `<em>` 400 sauge, texte 20/32 px sur 600, bouton secondaire 160 × 48, bouton du bas masque ; grille 4 × 256 px, gaps 48 / 40, cercle 256, photo 210 ronde, arcs -20 / 40 / 110 / 190deg, pieds alignes ; survol et `:focus-visible` de la carte 2 (arc 95deg, scale 1,07, fleche 4 px). A 390 : une colonne, gap 44, carte 370 × 250 au bord de l'ecran, cercle centre sur x = 0, mot-cle masque, h3 25, texte 17, photo mobile de la carte 1 servie et placee (64 %, -60,9 / -58,3 %), bouton du bas centre, `scrollWidth` 390. Apparition : 5 animations en pause au chargement, delais 0-300 ms, plus aucune animation une fois finies ; mouvement reduit : aucune ; focus clavier sur une carte avant defilement : visible. PHPCS, `node --check`.
- Apres les correctifs de revue, seulement par le HTML servi : `alt=""` et `loading="lazy"` sur les quatre photos. **Non remesure** : photo de la carte 3 couvrant le disque a 390, pieds alignes par `flex` a 1440, mise en page mobile apres `flex: none`, console du navigateur.
- Non verifie : Firefox et Safari (`rotate` / `translate` en proprietes, WAAPI `translate`), editeur Elementor (repeteur, apercu des cadrages), lecteur d'ecran reel, vrai appareil mobile.

## Journal
### 2026-12-27 — correctif

Tablette (768 a 1149 px) : grille en 2 x 2, cercle plafonne a 300 px. L'`auto-fit` donnait trois cartes puis une seule en dessous. 1149 = largeur ou quatre colonnes de 230 px (1040 px de contenu) ne tiennent plus. Mesure a 930 px sur le HTML de la preprod servi en local avec cette feuille : quatre cartes de 408 px, sans debordement ; a 416 px, liste inchangee.


> Entrees en ajout, la plus recente en premier. Au-dela de 250 lignes, de 15 ko ou de 10 entrees, le
> journal ancien s'archive dans `archives/<fiche>-journal.md` (voir `09-memoire.md`).

### 2026-12-26 — correctif

`sizes` mobile des photos calcule depuis le zoom du service (`Cartes::PHOTO_MOBILE`, 205 px : cercle de 250 moins 9 % de chaque cote) : 320 px etaient annonces pour 131 a 256 affiches. Si le cercle mobile change dans `services.css`, changer la constante.

### 2026-11-30 — evolution

Le widget lit le type de contenu `esw_service` au lieu de son repeteur (ADR 0005, fiche [Pages Services](services-pages.md)) : rendu deplace dans `Services\Cartes`, cadrage mobile en champs du service pose en `style` sur la carte, reglage de selection et d'ordre. Page Accueil (62) rebranchee par script (`cartes` retire, `services` = 113, 114, 116, 115).

**Difficulte** : le cadrage passait par les `selectors` `{{CURRENT_ITEM}}` du repeteur, qui n'existent plus hors repeteur ; et l'ordre de l'accueil differe de celui de la page Services.
**Solution** : proprietes CSS dans l'attribut `style` de chaque carte, memes noms, `services.css` inchange ; ordre de l'accueil par l'ordre de selection du reglage SELECT2.

### 2026-11-29 — creation

Widget Services, feuille d'en-tete de section par marqueur, script d'apparition partage, section posee sous le hero de la page Accueil (photos deja importees en webp : ID 15, 18 mobile, 21, 20, 7).

**Difficulte** : reproduire sur mobile le recadrage par carte de la maquette (valeurs calculees en JS, et une photo portrait a hauteur naturelle pour la premiere) sans JS, avec des reglages comprehensibles. Puis, a la mesure : la photo paysage de « Suivi » laissait le fond du disque a nu.
**Solution** : un point de la photo (x, y) et une taille, places par `left: 75%; top: 50%` et un `translate` en % de la photo elle-meme, qui vaut pour tout format ; la photo principale en carre `cover` (comme la maquette, `ih = iw`), la photo mobile seule a hauteur naturelle.

Revue (code-reviewer, wordpress-reviewer) : aucun bloquant. Corrige : `alt=""` sur la photo (doublon dans le nom du lien) ; pieds alignes par `flex` en plus du `min-height` ; handle deja enregistre mis en file sans seconde declaration ; `$aller` calcule une fois ; rappel du rembourrage dans le panneau. Corrige hors revue : `loading="lazy"` force sur la premiere photo. Ecarte : trait photo commun avec le Hero (a la troisieme copie) ; jetons pour 13 et 16 px (un seul lecteur) ; `aria-hidden` sur le mot-cle.
