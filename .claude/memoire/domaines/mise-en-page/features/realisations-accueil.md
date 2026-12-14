# Realisations de l'accueil (type de contenu, widget Realisations, ruban en boucle)

**Domaine** : mise-en-page · **Creee** : 2026-11-30 · **Derniere intervention** : 2026-11-30 (pages : voir [Pages Realisations](realisations-pages.md))

> Une fonctionnalite n'a **qu'une seule fiche** sur toute la vie du projet. Une nouvelle
> intervention sur le meme sujet enrichit celle-ci : la tete est reecrite, le journal recoit
> une entree. On ne cree jamais de seconde fiche.

## Objectif metier

La section `#realisations` de la maquette `Accueil v5`, sous la methode : surtitre « Realisations », titre « De l'esquisse au site livre. », bouton « Toutes les realisations », puis un ruban de photos rondes qui defile en boucle. Au survol (ou au focus clavier), la pastille s'ouvre en carte teal : type et contexte, nom, description, points forts en etiquettes, « Realise avec … », « Voir le projet → ». Points et compteur « k / n » sous le ruban. La cliente ajoute, ordonne et modifie les projets dans le tableau de bord ; ils serviront aussi aux futures pages Realisations et projet.

## Decisions en vigueur

- **Type de contenu `esw_realisation`** (ADR 0003) : titre = nom, extrait = description, image mise en avant = photo, attribut « Ordre » = rang. Adresse `/realisations/{slug}/`, **sans archive du type** : page Elementor `realisations` et archives par type de projet (fiche [Pages Realisations](realisations-pages.md)). Taxonomies `esw_type_realisation` (hierarchique pour les cases a cocher, sans arborescence ; **publique** depuis les archives par type, `realisations/categorie/{type}/`, enregistree avant le type de contenu) et `esw_technologie` (`sort` + `args.orderby = term_order` : l'ordre de saisie fait foi, sinon tri par nom ; non publique), `show_in_rest`. Groupe d'un projet : `TypeRealisation::typeDe()`.
- **Champs en ACF declares dans le code** (`acf_add_local_field_group` sur `acf/include_fields`) : `esw_contexte` (texte, apres le type dans le badge : « Refonte », « Projet demo »), `esw_points_forts` (une etiquette par ligne), `esw_cadrage_x/y` (curseurs 0-100, `object-position`). **Lecture par `get_post_meta()`** dans `Realisation::depuis()`, jamais `get_field()` : ACF desactive, l'affichage reste.
- **Regles de reecriture regenerees une fois par version** (`VERSION_REECRITURE`, option `esw_reecriture_realisations`) a `init` 99 : le changement de theme ne suffit pas en preprod, ou le theme est deja actif.
- **Widget maison « Realisations de l'accueil »** (`esw-realisations`, ADR 0001) pour le ruban seul ; en-tete en widgets natifs (`esw-entete-section`, `esw-apparition`), deux boutons a visibilite responsive comme les services. Reglages : nombre (1-9, defaut 3), « Realise avec », « Voir le projet », secondes par projet (defaut 7, la maquette : 42 s pour 2 jeux de 3). **Pas de liste de choix des projets** : un SELECT2 rempli dans `register_controls()` relancerait une requete a chaque page vue ; l'ordre se regle par l'attribut « Ordre ».
- **`is_dynamic_content()` laisse a vrai** : le rendu suit les realisations, pas les reglages ; mis en cache il ne suivrait pas une realisation modifiee.
- **HTML = la liste une fois** (`ul role="list"`, un `a` par projet ; texte dans un `div`, un `h3` n'etant pas permis dans un `span`). `realisations.js` clone la liste autant de fois qu'il faut pour couvrir fenetre + 600 px (carte ouverte), copies `aria-hidden`, liens `tabIndex = -1`, images `loading = eager` (meme adresse, rien de plus a telecharger ; differees, elles arrivaient en retard au bouclage). Pas `inert` : il couperait aussi le survol et le clic souris sur les copies.
- **Defilement WAAPI** `translateX(0 → −largeur d'un jeu)`, en boucle, duree = n × secondes. Retenu par un ensemble de raisons (`bouton`, `survol`, `focus`, `ecran`) : vide, il defile.
- **Focus clavier seulement** (`:focus-visible`, le meme critere que l'ouverture en CSS) : un clic ou un Ctrl+clic donne aussi le focus au lien et figeait le ruban. Le decalage de la piste passe dans `fenetre.scrollLeft` (meme rendu), puis la carte est ramenee dans la fenetre (et encore a la fin de sa transition de largeur) ; au depart du focus, il revient dans l'animation. La correction de fin d'ouverture n'ecoute que la transition `width` de la carte elle-meme (`fond` et `stroke`, plus courtes, consommaient un ecouteur `once`). Un redimensionnement pendant le focus est rejoue au depart du focus.
- **Boucle = n × (plus petite pastille + ecart)** : mesuree sur une carte ouverte (survol au chargement ou au redimensionnement), elle etait gonflee de ~460 px et le ruban sautait a chaque tour. Lue **transitions coupees** (classe `est-en-mesure` le temps de la lecture) : la taille en `vw` transite 0,6 s apres un redimensionnement, et lue en chemin la boucle etait fausse de 7 px par pastille.
- Survol : souris et stylet figent le ruban (`pointerType` different de `touch`), comme `(hover: hover)` ouvre la carte. Le navigateur ne sait pas ramener a l'ecran une carte translatee hors a gauche.
- **Bouton pause** (ajout a la maquette, RGAA 13.8 : la pause au survol ne sert ni au clavier ni au toucher). Libelle en texte masque permute par le script ; points et compteur `aria-hidden` (ils changent sans cesse). Points, compteur et bouton rendus en PHP avec `hidden`, retire par le script.
- **Etat ouvert en une propriete** `--esw-realisations-o` (0/1) : largeur, fond (`color-mix`), opacite et decalage du texte, angle de l'arc (+70°), delai de transition en sont calcules. Declencheurs : `:focus-visible` (≥ 768 px) et `:hover` sous `(min-width: 768px) and (hover: hover) and (pointer: fine)`.
- **Couleur creme posee sur `.esw-realisations__details`, pas sur le lien** : `.elementor-kit-4 a:hover` (0,2,1) passait le lien en sauge au survol, texte illisible sur le teal. Meme correctif sur `.esw-services__texte`.
- **A plat** sans JS, en mouvement reduit et dans l'editeur : fenetre `overflow-x: auto`, piste centree (`margin: auto`) tant qu'elle tient, pas de copies.
- Geometrie de la maquette : pastille `clamp(200px, 21vw, 300px)` (190 sous 768), ouverte `clamp(300px, 27vw, 380px)` + 460 px de texte, fenetre `clamp(340px, 30vw, 420px) + 40px` (240 sous 768), ecart 36 px. Arcs de depart `−20 + rang × 360/n` (decor, en style en ligne).
- Ecarte : repeteur du widget (ressaisie pour les pages Realisations) ; boite de champs maison (ACF installe) ; carrousel Swiper de la bibliotheque (`elementor-carrousel` : diapositive par diapositive, largeurs fixes, saute quand une pastille s'elargit) ; `translateX(-50%)` de la maquette (faux des qu'une carte s'ouvre) ; `inert` sur les copies.

## Fichiers et fonctions

- `src/Realisations/TypeRealisation.php` — `enregistrer()` (type et taxonomies), `regenererReecriture()`.
- `src/Realisations/Champs.php` — `declarer()` : groupe ACF local, constantes des cles.
- `src/Realisations/Realisation.php` — `depuis( WP_Post )`, `technologiesEnPhrase()` (« A, B et C »).
- `src/Elementor/Widgets/Realisations.php` — `projets()` (WP_Query bornee, `no_found_rows`, `update_post_thumbnail_cache`), `carte()`, `suivi()`, `photo()`, `rendreVide()` (editeur seulement).
- `assets/css/components/realisations.css`, `assets/js/components/realisations.js` — `animer()` : `construire()`, `suivre()`, `montrer()`.
- `src/Theme.php`, `src/Elementor/WidgetsManager.php` — services, widget, style et script `esw-realisations`.

## Points de vigilance

- Contenu pose par un script jetable non conserve (`Document::save()`, `--user=1`) : realisations 73 / 75 / 77, photos 74 / 76 / 78, section `#realisations` apres `#methode`. A refaire en preprod (ou exporter page et contenus). ACF a installer en preprod et en production.
- Changer le slug du type ou ajouter un type : incrementer `VERSION_REECRITURE`, sinon 404.
- La page Elementor `realisations` et les pages projet `/realisations/{slug}/` cohabitent (pas d'archive du type) ; une page enfant de `realisations` serait captee par la regle du type, un projet nomme « categorie » par celle des archives par type.
- **Un seul type de projet par realisation** : le badge prend le premier par nom si deux sont coches.
- **Sous 768 px et au tactile, la carte ne s'ouvre pas** (comme la maquette) : un visiteur voyant ne voit que les photos ; le nom n'est que dans le nom accessible du lien. Limite assumee de la maquette, a rouvrir si besoin (legende sous la pastille en mobile).
- Points forts : courts (30 caracteres environ), deux ou trois ; le texte de la carte ouverte a des largeurs fixes (370-380 px) et `nowrap` sur nom, badge, technos : un nom tres long est coupe.
- Le ruban mesure un jeu a la construction : une carte ouverte pendant un redimensionnement fausse la boucle jusqu'au suivant.

## Tests

- Pas de test automatise. Mesure le 2026-11-30 en Chrome headless (agent render-inspector, defilement et souris reels). A 1440 × 900 : 12 `li` (3 + 3 jeux de copies, toutes `aria-hidden`, liens -1), fenetre 460, carte 300 × 300, ecart 36, piste en mouvement ; survol : 840 × 380, fond teal, details opacite 1, piste figee, compteur et repere sur le projet survole, reprise a la sortie. Clavier : trois Tab sur les trois originaux, chaque carte ouverte entierement dans la fenetre (`scrollLeft` 0 / 0 / 108), piste figee ; Tab suivant sur le bouton pause, `scrollLeft` 0, reprise. Bouton pause : classe, libelle et arret puis reprise. `object-position` 50/30, 35/50, 28/40. `scrollWidth` = fenetre. h2 56 px ; bouton d'en-tete visible, celui du bas masque. A 390 × 844 tactile : carte 190, fenetre 240, anime, pas d'ouverture, boutons inverses. Mouvement reduit : pas d'anime, suivi masque, 3 `li`, fenetre defilable (678 > 390). Console vide. PHPCS, `node --check`.
- Remesure apres correctifs (1440) : au survol et au focus, nom, resume, etiquettes, lien rgb(250, 249, 245), badge et technos rgb(201, 209, 165) sur rgb(6, 96, 87), contraste du resume 7,1:1 ; texte des services rgb(34, 35, 31) avant et pendant le survol ; images des 9 copies `eager`, chargees.
- Remesure apres revue : a 1024, trois Tab sur les originaux, cartes de 760 px entierement visibles (`scrollLeft` 0 / 23 / 502), reprise au depart ; clic souris sans `:focus-visible` : ruban non fige ; boucle −1008 px a 1440, −753 a 1024, −927 apres 1440 → 1300 a chaud (avec ou sans survol), −801 apres un redimensionnement 1440 → 1100 pendant le focus, rejoue au depart ; texte en `div`, couleurs inchangees ; console vide.
- Non verifie : Firefox et Safari (`color-mix` avec `calc()`, `rotate` en propriete), editeur Elementor (apercu a plat, message vide), ecran d'edition ACF dans Gutenberg, lecteur d'ecran reel, vrai appareil tactile.

## Journal

### 2026-11-30 — evolution
- **Change** : type de projet rendu public (archives par type), `TypeRealisation::types()` / `typeDe()` / `lienPage()`, `VERSION_REECRITURE` 3 ; tout le reste (page Realisations, archives, page projet, favoris, sous-menus) dans la fiche [Pages Realisations](realisations-pages.md).
- **Difficulte** : la fiche depassait 15 ko avec les pages ; sujet et fichiers distincts du ruban.
- **Solution** : fiche separee pour les pages, celle-ci garde le ruban et le type de contenu.

### 2026-11-30 — creation
- **Change** : type de contenu Realisation, champs ACF, widget et section `#realisations` de l'accueil, trois projets de la maquette.
- **Difficulte** : (1) la source des projets — repeteur ou type de contenu — engageait les futures pages ; (2) une piste translatee hors a gauche ne se ramene pas a l'ecran au focus ; (3) photos des copies differees, en retard au bouclage ; (4) technologies triees par nom (« WooCommerce et WordPress ») ; (5) texte de la carte ouverte illisible au survol : la couleur de survol des liens du kit (0,2,1) l'emportait.
- **Revue** (code, WordPress) : `transitionend` capte par la mauvaise transition, focus souris qui figeait le ruban, redimensionnement pendant le focus perdu, `h3` dans un `span`, boucle mesuree sur une carte ouverte, stylet, libelles d'edition incomplets — corriges. Ecartes : `wp_sprintf_l()` (sa traduction francaise donne « A, B, et C ») ; interrogation periodique du centre remplacee par un calcul (12 lectures toutes les 400 ms, gain nul) ; doute sur l'ordre des termes via le cache de `WP_Query` (verifie au rendu : « WordPress et WooCommerce ») ; textdomain jamais charge (anterieur, sources en francais).
- **Solution** : (1) type de contenu choisi par l'utilisateur, ACF installe par lui, groupe declare en PHP et lecture sans ACF (ADR 0003) ; (2) decalage converti en `scrollLeft` au focus, rendu dans l'animation au depart ; (3) `loading = eager` sur les copies ; (4) taxonomie `sort` + `orderby term_order` ; (5) couleur posee sur les enfants du lien, piege ajoute a l'index du domaine.
