# Realisations de l'accueil (type de contenu, widget Realisations, ruban en boucle, affichage selon le nombre de projets)

**Domaine** : mise-en-page · **Creee** : 2026-11-30 · **Derniere intervention** : 2026-12-24 (pages : voir [Pages Realisations](realisations-pages.md))

> Une fonctionnalite n'a **qu'une seule fiche** sur toute la vie du projet. Une nouvelle
> intervention sur le meme sujet enrichit celle-ci : la tete est reecrite, le journal recoit
> une entree. On ne cree jamais de seconde fiche.

## Objectif metier

La section `#realisations` de la maquette `Accueil v5`, sous la methode : surtitre « Realisations », titre « De l'esquisse au site livre. », bouton « Toutes les realisations », puis un ruban de photos rondes qui defile en boucle. Au survol (ou au focus clavier), la pastille s'ouvre en carte teal : type et contexte, nom, description, points forts en etiquettes, « Realise avec … », « Voir le projet → ». Points et compteur « k / n » sous le ruban. La cliente ajoute, ordonne et modifie les projets dans le tableau de bord ; ils serviront aussi aux futures pages Realisations et projet. Au lancement, le site n'aura qu'un ou deux projets reels : l'affichage suit leur nombre jusqu'a l'arrivee du ruban.

## Decisions en vigueur

- **Type de contenu `esw_realisation`** (ADR 0003) : titre = nom, extrait = description, image mise en avant = photo, attribut « Ordre » = rang. Adresse `/realisations/{slug}/`, **sans archive du type** : page Elementor `realisations` et archives par type de projet (fiche [Pages Realisations](realisations-pages.md)). Taxonomies `esw_type_realisation` (hierarchique pour les cases a cocher, sans arborescence ; **publique** depuis les archives par type, `realisations/categorie/{type}/`, enregistree avant le type de contenu) et `esw_technologie` (`sort` + `args.orderby = term_order` : l'ordre de saisie fait foi, sinon tri par nom ; non publique), `show_in_rest`. Groupe d'un projet : `TypeRealisation::typeDe()`.
- **Champs en ACF declares dans le code** (`acf_add_local_field_group` sur `acf/include_fields`) : `esw_contexte` (texte, apres le type dans le badge : « Refonte », « Projet demo »), `esw_points_forts` (une etiquette par ligne), `esw_cadrage_x/y` (curseurs 0-100, `object-position`). **Lecture par `get_post_meta()`** dans `Realisation::depuis()`, jamais `get_field()` : ACF desactive, l'affichage reste.
- **Regles de reecriture regenerees une fois par version** (`VERSION_REECRITURE`, option `esw_reecriture_realisations`) a `init` 99 : le changement de theme ne suffit pas en preprod, ou le theme est deja actif.
- **Widget maison « Realisations de l'accueil »** (`esw-realisations`, ADR 0001) pour le ruban seul ; en-tete en widgets natifs (`esw-entete-section`, `esw-apparition`), deux boutons a visibilite responsive comme les services. Reglages : nombre (1-9, defaut 3), « Realise avec », « Voir le projet », secondes par projet (defaut 7, la maquette : 42 s pour 2 jeux de 3). **Pas de liste de choix des projets** : un SELECT2 rempli dans `register_controls()` relancerait une requete a chaque page vue ; l'ordre se regle par l'attribut « Ordre ».
- **`is_dynamic_content()` laisse a vrai** : le rendu suit les realisations, pas les reglages ; mis en cache il ne suivrait pas une realisation modifiee.
- **Affichage selon le nombre de projets rendus** (choix de l'utilisateur, 2026-12-06) : sous `SEUIL_RUBAN` (3), le ruban montrerait le meme projet cote a cote. **1** : `esw-realisations--fixe --seul`, carte ouverte en permanence, horizontale comme la maquette a partir de 1025 px, en colonne dessous (le nom reste visible en mobile). **2** : `--fixe --duo`, deux cartes en colonne (photo `clamp(180px, 18vw, 240px)`, texte centre, rayon 28 px), cote a cote des 768 px, meme hauteur (`align-items: stretch`), « Voir le projet » en bas. Modes fixes : `--esw-realisations-o: 1` sur la racine, piste en grille (max 440 px par colonne) avec la gouttiere du site (la section est pleine largeur pour le ruban), **suivi non rendu** donc `realisations.js` ne lance rien. **3 et plus** : ruban. La colonne est la base des modes fixes ; le `--seul` a partir de 1025 restaure la geometrie de la carte large.
- **0 projet : section masquee**, en-tete et boutons compris : le widget rend sur le site un marqueur `esw-realisations-absentes` (`hidden`), et `.e-con.e-parent:has( .esw-realisations-absentes ) { display: none }`. Dans l'editeur, le message d'aide reste. Ecarte : filtre `elementor/frontend/container/should_render` — le document entier est en cache (`_elementor_element_cache`, 24 h), le conteneur y est fige ; seul un widget dynamique est rendu a chaque vue.
- **HTML = la liste une fois** (`ul role="list"`, un `a` par projet ; texte dans un `div`, un `h3` n'etant pas permis dans un `span`). `realisations.js` clone la liste autant de fois qu'il faut pour couvrir fenetre + 600 px (carte ouverte), copies `aria-hidden`, liens `tabIndex = -1`, images `loading = eager` (meme adresse, rien de plus a telecharger ; differees, elles arrivaient en retard au bouclage). Pas `inert` : il couperait aussi le survol et le clic souris sur les copies.
- **Defilement WAAPI** `translateX(0 → −largeur d'un jeu)`, en boucle, duree = n × secondes. Retenu par un ensemble de raisons (`bouton`, `survol`, `focus`, `ecran`) : vide, il defile.
- **Focus clavier seulement** (`:focus-visible`, critere de l'ouverture en CSS ; un clic donne aussi le focus et figeait le ruban). Le decalage de la piste passe dans `fenetre.scrollLeft`, la carte est ramenee dans la fenetre, encore a la fin de la transition `width` de la carte elle-meme (pas `fond` ni `stroke`, plus courtes) ; il revient dans l'animation au depart du focus, qui rejoue aussi un redimensionnement survenu entre-temps.
- **Boucle = n × (plus petite pastille + ecart)**, lue **transitions coupees** (`est-en-mesure`) : sur une carte ouverte elle etait gonflee de ~460 px, et en pleine transition de taille (`vw`) fausse de 7 px par pastille.
- Survol : souris et stylet figent le ruban (`pointerType` autre que `touch`), comme `(hover: hover)` ouvre la carte.
- **Bouton pause** (ajout a la maquette, RGAA 13.8) : libelle masque permute par le script ; points et compteur `aria-hidden` ; suivi rendu `hidden`, retire par le script.
- **Etat ouvert en une propriete** `--esw-realisations-o` (0/1) : largeur, fond (`color-mix`), opacite et decalage du texte, angle de l'arc (+70°), delai de transition en sont calcules. Declencheurs : `:focus-visible` (≥ 768 px) et `:hover` sous `(min-width: 768px) and (hover: hover) and (pointer: fine)`.
- **Couleur creme posee sur `.esw-realisations__details`, pas sur le lien** : `.elementor-kit-4 a:hover` (0,2,1) passait le lien en sauge au survol, texte illisible sur le teal. Meme correctif sur `.esw-services__texte`.
- **A plat** sans JS, en mouvement reduit et dans l'editeur : fenetre `overflow-x: auto`, piste centree (`margin: auto`) tant qu'elle tient, pas de copies.
- Geometrie de la maquette : pastille `clamp(200px, 21vw, 300px)` (190 sous 768), ouverte `clamp(300px, 27vw, 380px)` + 460 px de texte, fenetre `clamp(340px, 30vw, 420px) + 40px` (240 sous 768), ecart 36 px. Arcs de depart `−20 + rang × 360/n` (decor, en style en ligne).
- Ecarte : repeteur du widget (ressaisie pour les pages Realisations) ; boite de champs maison (ACF installe) ; carrousel Swiper de la bibliotheque (`elementor-carrousel` : diapositive par diapositive, largeurs fixes, saute quand une pastille s'elargit) ; `translateX(-50%)` de la maquette (faux des qu'une carte s'ouvre) ; `inert` sur les copies.

## Fichiers et fonctions

- `src/Realisations/TypeRealisation.php` — `enregistrer()` (type et taxonomies), `regenererReecriture()`.
- `src/Realisations/Champs.php` — `declarer()` : groupe ACF local, constantes des cles.
- `src/Realisations/Realisation.php` — `depuis( WP_Post )`, `technologiesEnPhrase()` (« A, B et C »).
- `src/Elementor/Widgets/Realisations.php` — `projets()` (WP_Query bornee, `no_found_rows`, `update_post_thumbnail_cache`), `render()` (mode selon le nombre, `SEUIL_RUBAN`), `carte()`, `suivi()` (ruban seulement), `photo()`, `rendreVide()` (message dans l'editeur, marqueur sur le site).
- `assets/css/components/realisations.css`, `assets/js/components/realisations.js` — `animer()` : `construire()`, `suivre()`, `montrer()`.
- `src/Theme.php`, `src/Elementor/WidgetsManager.php` — services, widget, style et script `esw-realisations`.

## Points de vigilance

- **Photo ronde floue = `sizes`** (`src/Support/PhotoRognee.php`) : WordPress ajoute `auto` devant le `sizes` des images differees, et le navigateur prend alors la largeur du cercle, pas celle de la photo paysage qui le remplit (300 x 147 etiree a 290 px de haut). `auto` est coupe sur tout le site (`wp_img_tag_add_auto_sizes`) : chaque `sizes` du theme doit donc etre juste, multiplie par `PhotoRognee::coefficient()` pour une photo rognee dans un cercle ou un carre.

- **2026-12-24** : titre de section « Les sites que j'ai crees pour mes clients. » (en base). Photo du projet avec le texte alternatif de la mediatheque : le renseigner pour chaque projet. Les copies du ruban restent `aria-hidden`.
- Contenu pose par un script jetable non conserve (`Document::save()`, `--user=1`) : realisations 73 / 75 / 77, photos 74 / 76 / 78, section `#realisations` apres `#methode`. A refaire en preprod (ou exporter page et contenus). ACF a installer en preprod et en production.
- Changer le slug du type ou ajouter un type : incrementer `VERSION_REECRITURE`, sinon 404.
- La page Elementor `realisations` et les pages projet `/realisations/{slug}/` cohabitent (pas d'archive du type) ; une page enfant de `realisations` serait captee par la regle du type, un projet nomme « categorie » par celle des archives par type.
- **Un seul type de projet par realisation** : le badge prend le premier par nom si deux sont coches.
- **Sans projet, tout le conteneur de premier niveau qui porte le widget disparait** : un autre contenu pose dans cette section disparait avec lui. Le widget doit rester dans un conteneur `e-parent` qui ne porte que les realisations. Sans `:has()`, la section reste visible sans ruban.
- **Ruban, sous 768 px et au tactile, la carte ne s'ouvre pas** (comme la maquette ; avec 1 ou 2 projets, le texte est toujours visible) : un visiteur voyant ne voit que les photos ; le nom n'est que dans le nom accessible du lien. Limite assumee de la maquette, a rouvrir si besoin (legende sous la pastille en mobile).
- Points forts : courts (30 caracteres environ), deux ou trois ; le texte de la carte ouverte (ruban, et projet seul a partir de 1025) a des largeurs fixes (370-380 px) et `nowrap` sur nom, badge, technos : un nom tres long est coupe. Les cartes en colonne passent a la ligne.
- Projets de demonstration en base : 73 / 75 / 77 / 96 / 97 / 98, tous publies (6, ruban). A depublier ou supprimer avant la mise en ligne, pour ne garder que les vrais.
- Le ruban mesure un jeu a la construction : une carte ouverte pendant un redimensionnement fausse la boucle jusqu'au suivant.

## Tests

- Pas de test automatise. Mesures en Chrome headless (agent render-inspector, defilement et souris reels).
- Ruban (2026-11-30) : a 1440, 3 originaux + copies `aria-hidden` (liens -1, images `eager`), carte 300 → 840 × 380 au survol, texte creme rgb(250, 249, 245) sur teal rgb(6, 96, 87) (resume 7,1:1), piste figee au survol, au focus clavier et par le bouton pause, reprise ensuite ; au clavier, chaque carte ouverte entierement dans la fenetre (aussi a 1024) ; clic souris sans `:focus-visible` : ruban non fige ; boucle juste apres redimensionnement a chaud, avec ou sans survol ou focus. A 390 tactile : pastille 190, pas d'ouverture. Mouvement reduit : a plat, suivi masque. Console vide.
- Peu de projets (2026-12-06), 0 / 1 / 2 / 6 publies a 1440, 1024, 768, 390 : 0 → `#realisations` en `display: none` ; 1 → 840 × 380 en pilule a 1440, colonne de 440 dessous (350 a 390, 20 px de gouttiere) ; 2 → deux cartes de 440 et meme hauteur (621,5 a 1440, 565,8 a 1024, 608,5 a 768), empilees a 390 ; texte dans la carte (`.details` = contenu, 294 a 390) ; « Voir le projet » au bas de chaque carte ; pas de suivi, de copie ni d'animation ; `scrollWidth` = fenetre ; fleche +6 px au survol ; 6 → ruban `--anime` inchange. PHPCS, `node --check`.
- Non verifie : Firefox et Safari (`color-mix` avec `calc()`, `rotate` en propriete, `:has()`), editeur Elementor (apercu a plat, message vide, modes fixes), ecran d'edition ACF dans Gutenberg, lecteur d'ecran reel, vrai appareil tactile.

## Journal

### 2026-12-24 — correctif (photos nettes)
- **Change** : `Support\PhotoRognee` ; `sizes` revus dans Realisations, Services (`Cartes`), Methode et ServicesListe (calcul du rapport mis en commun).
- **Difficulte** : corriger le seul `sizes` etait sans effet, `auto` passait devant. Mesure de nettete a faire avec `getBoundingClientRect()` : `offsetWidth` ignore un `scale` (faux defaut sur les ecrans lateraux de la page projet).

### 2026-12-06 — evolution
- **Change** : affichage selon le nombre de projets rendus, pour un lancement avec un ou deux projets reels : 0 → section masquee, 1 → carte ouverte fixe, 2 → deux cartes en colonne, 3 et plus → ruban (`SEUIL_RUBAN`). Choix d'affichage faits par l'utilisateur.
- **Difficulte** : (1) le masquage de la section par `elementor/frontend/container/should_render` ne prenait pas : le document Elementor entier est en cache (`_elementor_element_cache`), le filtre n'est appele qu'a la reconstruction du cache, et sa decision y resterait figee jusqu'a 24 h ; (2) mesure : cartes du duo de hauteurs inegales (la piste du ruban est `align-items: center`), cartes collees aux bords sous 1025 (section pleine largeur pour le ruban) ; texte deborde de 76 a 101 px sous 1025, invisible (la carte coupe) : `.details`, centre par la carte, prenait la largeur de son plus long enfant (380 px), et le `max-width: 100%` s'y rapportait.
- **Revue** (code, WordPress) : description du reglage imprecise (nombre affiche, pas publie ; tout le conteneur masque), largeurs 370 / 380 et `nowrap` redeclares pour le projet seul, fleche decalee collee au survol tactile, classe `--fixe` repetee — corriges. Ecarte : retirer `n < 2` du script (protege un ruban construit a la main).
- **Solution** : (1) marqueur `esw-realisations-absentes` rendu par le widget (dynamique, donc recalcule a chaque vue) et `:has()` sur le conteneur `e-parent` ; piege ajoute a l'index du domaine ; (2) `align-items: stretch` et gouttiere du site sur la piste des modes fixes ; `max-width: 100%` plutot que `width: auto` (les largeurs de base tiennent dans la carte large) et `width: 100%` sur `.details` (sans effet en ligne, ou `flex: 1` decide).

### 2026-11-30 — evolution
- **Change** : type de projet rendu public (archives par type), `TypeRealisation::types()` / `typeDe()` / `lienPage()`, `VERSION_REECRITURE` 3 ; tout le reste (page Realisations, archives, page projet, favoris, sous-menus) dans la fiche [Pages Realisations](realisations-pages.md).
- **Difficulte** : la fiche depassait 15 ko avec les pages ; sujet et fichiers distincts du ruban.
- **Solution** : fiche separee pour les pages, celle-ci garde le ruban et le type de contenu.

### 2026-11-30 — creation
- **Change** : type de contenu Realisation, champs ACF, widget et section `#realisations` de l'accueil, trois projets de la maquette.
- **Difficulte** : (1) la source des projets — repeteur ou type de contenu — engageait les futures pages ; (2) une piste translatee hors a gauche ne se ramene pas a l'ecran au focus ; (3) photos des copies differees, en retard au bouclage ; (4) technologies triees par nom (« WooCommerce et WordPress ») ; (5) texte de la carte ouverte illisible au survol : la couleur de survol des liens du kit (0,2,1) l'emportait.
- **Revue** (code, WordPress) : `transitionend` capte par la mauvaise transition, focus souris qui figeait le ruban, redimensionnement pendant le focus perdu, `h3` dans un `span`, boucle mesuree sur une carte ouverte, stylet, libelles d'edition incomplets — corriges. Ecartes : `wp_sprintf_l()` (sa traduction francaise donne « A, B, et C ») ; interrogation periodique du centre remplacee par un calcul (12 lectures toutes les 400 ms, gain nul) ; doute sur l'ordre des termes via le cache de `WP_Query` (verifie au rendu : « WordPress et WooCommerce ») ; textdomain jamais charge (anterieur, sources en francais).
- **Solution** : (1) type de contenu choisi par l'utilisateur, ACF installe par lui, groupe declare en PHP et lecture sans ACF (ADR 0003) ; (2) decalage converti en `scrollLeft` au focus, rendu dans l'animation au depart ; (3) `loading = eager` sur les copies ; (4) taxonomie `sort` + `orderby term_order` ; (5) couleur posee sur les enfants du lien, piege ajoute a l'index du domaine.
