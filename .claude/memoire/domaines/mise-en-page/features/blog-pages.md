# Pages Blog (page Blog, archives par thème, recherche, page d'un article)

**Domaine** : mise-en-page · **Creee** : 2026-12-02 · **Derniere intervention** : 2026-12-27

> Une fonctionnalite n'a **qu'une seule fiche** sur toute la vie du projet. Une nouvelle
> intervention sur le meme sujet enrichit celle-ci : la tete est reecrite, le journal recoit
> une entree. On ne cree jamais de seconde fiche.

## Objectif metier

Publier des conseils pour les artisans et commerçants du Vaucluse (maquettes « Blog » et « Article »), écrits par la cliente dans Elementor (ADR 0007).
- **Page Blog** (`/blog/`, page 128 = page des articles) : en-tête éditable, article « À la une », menu déroulant des thèmes, recherche derrière une loupe (fiche [Responsive mobile](responsive-mobile.md)), nombre d'articles, grille de cartes, pages.
- **Archive d'un thème** (`/blog/categorie/{theme}/`) et **recherche** (`/?s=…`) : même gabarit, en-tête tiré du thème ou des termes cherchés.
- **Page d'un article** (`/blog/{article}/`) : progression de lecture, fil d'Ariane, thème, titre, chapô, auteur, date et temps de lecture, image ; sommaire collant et partage à côté du corps ; appel ; « Écrit par » ; « Dans le même esprit ».

## Decisions en vigueur

- **Gabarits du thème** (pas de Theme Builder) : `home.php`, `category.php`, `search.php` → `Archive::rendre( $wp_query )` ; `single.php` → `Page::ouvrir()`, filtre `the_content`, `Page::fermer()`. Parties éditables dans Elementor : templates « Blog — en-tête » (144, widgets natifs dans un conteneur `esw-entete-section`, contient le `h1`) et « Article — appel » (146, conteneur teal marqué `esw-appel-anneau`), trouvés par leur titre ; sans template d'en-tête, repli sur un `h1` « Blog ».
- **Requête principale** (`Requetes`, `pre_get_posts`, hors admin et hors flux) : 9 par page (`PAR_PAGE`), `ignore_sticky_posts`, `has_password => false` ; recherche limitée aux articles (seule recherche du site), recherche vide (`/?s=`) redirigée vers `/blog/` (`rechercheVide()`) ; sur la page Blog, « À la une » exclue de la grille à toutes les pages (`post__not_in`, fusionné avec l'existant). **À la une** = le plus récent des articles épinglés (« Mettre en avant »), à défaut le plus récent ; seulement en page 1 de `/blog/`. Le compteur l'inclut.
- **Thèmes = catégories** (`Themes`) : menu des thèmes non vides, ordre du champ ACF « Rang » (méta `esw_ordre`) puis nom ; la catégorie par défaut n'est jamais montrée (ni menu, ni badge). Thème affiché d'un article : le premier par rang. Filtres et recherche **côté serveur** (liens, formulaire GET vers `home_url( '/' )`, champ replié derrière la loupe).
- **Barre des thèmes, recherche et nombre d'articles** : rendus à partir de deux articles publiés dans le blog (`Requetes::plusieurs()`), pas avant ; sans article sous « À la une », `.esw-blog__liste` n'est pas rendue non plus. Ouvert, le champ fait 360 px à côté du menu ; sous 768 px, il prend toute la barre à la place du menu.
- **Sommaire de 900 à 1199 px** : colonne de 190 à 250 px, écart de 36 px, au profit du texte (624 px au lieu de 500 à 930) ; boutons de partage sur deux rangées.
- **Article** (`Article::depuis()`) : temps de lecture = mots de `post_content` (copie texte écrite par Elementor) / 200, 1 min au moins ; chapô = extrait saisi seulement ; extrait de carte = extrait saisi, à défaut 28 mots du texte.
- **Cartes** (`Cartes`) : lien = le titre, étendu à la carte par `::after` (nom accessible = titre) ; contour de focus sur la carte (`:has( :focus-visible )`) ; « Lire l'article » `aria-hidden`. Carte « À la une » : `isolation: isolate`, anneau en `z-index: -1` placé sur la carte (requête de conteneur à 840 px pour la position en deux colonnes) — aucun ancêtre positionné entre le lien et la carte.
- **Corps de l'article** : écrit dans Elementor (widgets Titre, Éditeur de texte, Image, Encadré, FAQ) ; `article.css` lui donne la typographie de la maquette, deux classes pour battre le kit, un réglage de widget passe devant. Écart avant un `h2` = 36 px de marge + 20 px d'écart du conteneur. Questions fréquentes = widget FAQ dans le corps, donc **avant** l'appel (la maquette les met après).
- **Pas de pastille de theme dans l'en-tete d'un article** (retiree le 2026-12-27) : le fil d'Ariane porte deja le theme et son lien.
- **Sommaire** (`Sommaire::traiter()`) : `id` posé sur chaque `<h2>` du HTML rendu (texte → `sanitize_title`, dédoublonné ; `id` posé à la main gardé, et en double le titre sort du sommaire ; `data-id` n'est pas un `id`) ; rendu à partir de 2 titres. `article.js` : cible lue dans `href` sans décodage (`sanitize_title` peut laisser des `%xx` littéraux), titre courant (`aria-current="location"`) au tiers haut de l'écran, repli derrière un bouton sous 900 px (bouton `hidden` sans script, liste ouverte), barre de progression `--esw-lecture`. Ancre : `scroll-margin-top: 40px` qui s'ajoute au `scroll-padding-top` du document (header).
- **Partage** : LinkedIn et Facebook (nouvelle fenêtre, `noopener noreferrer`), « Copier le lien » révélé seulement si `navigator.clipboard` et contexte sécurisé (masqué en local http), confirmation (ou échec) en `role="status"`. E-mail (`mailto:`) masqué à la souris (`hover: hover` et `pointer: fine`, demande du 2026-12-27) : sans messagerie installée, le clic ne faisait rien ; gardé au doigt.
- **Auteur** : nom affiché et « Renseignements biographiques » du profil ; photo = champ ACF « Photo » du profil (méta `esw_photo`), pas Gravatar. Sans biographie, pas de « Écrit par ». Son lien « Découvrir mes services » (libellé dans le code) mène à `Services\TypeService::lienPage()` : seul couplage du blog vers un autre module.
- **Gabarits** : `single.php` ne sert que les articles (autres types → `index` du thème parent) ; article protégé = `h1` et formulaire du cœur dans `.esw-article-protege`, exclu des listes, du « À la une » et des articles liés. Cartes sans extrait : pas de paragraphe vide.
- **Dans le même esprit** : 3 articles du même thème, complétés par les plus récents (deux requêtes `no_found_rows`).
- **Images face à l'optimiseur d'Elementor** (`Support\ImagePrioritaire`) : les gabarits vident son tampon en entrant (`vider()`, méthode publique `flush_header_buffer`) ; la photo de tête (« À la une », image de l'article, première carte d'un thème ou d'une recherche) passe par le filtre `wp_content_img_tag` (`rendre()`) et reçoit seule `fetchpriority="high"` ; les autres cartes sont en `lazy` posé par le thème. L'en-tête de l'article est envoyé **avant** le filtre `the_content`, sans tampon de sortie par-dessus celui d'Elementor.
- **Adresses** : structure `/blog/%postname%/`, base des catégories `blog/categorie`, des étiquettes `blog/etiquette` (réglages du site, pas du code).
- Écarté : Gutenberg pour les articles et article entier en Elementor Canvas (ADR 0007) ; filtre instantané en JS de la maquette (ne porterait que sur la page affichée) ; FAQ en champs ACF (hors de l'éditeur Elementor) ; Gravatar.

- **Textes validés le 2026-12-24** (Notion, fiche « Blog », section « Proposition ») : en-tête, appel, thème « Entretien » renommé « Maintenance » (identifiant d'URL `maintenance`), présentation du thème Site vitrine, extrait de l'article 130. Référencement : [[seo-referencement]].
- **Un seul article publié (130)** ; 132 à 142 en brouillon, contenu de maquette d'une vingtaine de mots. Rédaction après la mise en ligne (décision de l'utilisateur) : ne pas les republier tels quels. D'ici là, « À la une » seule et une pastille de thème.

## Fichiers et fonctions

- `home.php`, `category.php`, `search.php`, `single.php` — gabarits.
- `src/Blog/Requetes.php` — `ajuster()` (`pre_get_posts`), `une()`, `plusieurs()`, `lienBlog()`, `PAR_PAGE`.
- `src/Blog/Archive.php` — `rendre()`, `entete()`, `filtres()`, `pages()`, `TEMPLATE_ENTETE`.
- `src/Blog/Page.php` — `ouvrir()`, `fermer()`, `aside()`, `partage()`, `auteur()`, `suite()`, `TEMPLATE_APPEL`.
- `src/Blog/Article.php`, `Themes.php`, `Cartes.php` (`grille()`, `carte()`, `une()`), `Sommaire.php`, `FilAriane.php`.
- `src/Blog/Champs.php` (ACF : rang du thème, photo de l'auteur), `src/Blog/Gabarits.php` (assets).
- `src/Support/ImagePrioritaire.php` — `vider()`, `rendre()`.
- `src/Elementor/Widgets/Encadre.php`, `assets/css/components/encadre.css` — widget « Encadré « À retenir » ».
- `assets/css/components/blog.css` (fil d'Ariane, listes, cartes, « Dans le même esprit »), `article.css`, `assets/js/components/article.js`.
- `src/AssetsManager.php` — lit aussi les marqueurs des templates 144 (page Blog) et 146 (article).

## Points de vigilance

- Les templates sont liés par leur **titre** (« Blog — en-tête », « Article — appel ») : renommés, ils disparaissent sans erreur. Le `h1` de la page Blog est dans le template.
- Un article créé par script sans `Document::save()` n'a pas de copie texte dans `post_content` : temps de lecture et extrait faux.
- Un article nommé « categorie » ou « page » serait inaccessible (`/blog/categorie/`, `/blog/page/N/`).
- `ImagePrioritaire::vider()` dépend du module `image-loading-optimization` d'Elementor (nom et méthode publique) ; sans lui, rien ne casse, mais la priorité revient à WordPress.
- Un thème dont tous les articles sont protégés garde sa pastille (le compte du terme les inclut) et mène à « Aucun article » ; au-delà de 20 thèmes, le plafond de requête coupe avant le tri par rang. La catégorie par défaut reste joignable par son adresse.
- `.esw-une` est un conteneur de requêtes (`container-type: inline-size`) : ne pas lui donner une largeur dépendant de son contenu.
- Contenu local posé par script (non versionné, à refaire en préprod) : réglages d'adresses, page 128 en page des articles, thèmes 13 à 16 (rangs 1 à 4, 16 = « Maintenance », description du 13), article 130 publié (extrait réécrit) et 132 à 142 en brouillon, textes des templates 144 et 146, réglages Yoast ([[seo-referencement]]), profil de l'administrateur (nom affiché, biographie, photo 12), « Bonjour tout le monde » à la corbeille.

- Lien sur fond teal : écrire aussi le `:hover` avec la classe du composant, sinon le kit (`a:hover`, 0,2,1) le repeint en sauge, presque invisible (titre « À la une », corrigé le 2026-12-27).

## Tests

- Pas de test automatisé. Le 2026-12-02, avec 7 articles publiés : PHPCS, `node --check`, pages en HTTP 200 sans erreur (`/blog/`, deux articles, deux thèmes, recherche avec et sans résultat), recherche vide 302 vers `/blog/`, article 142 protégé le temps du test (titre, formulaire, feuille, absent de la liste ; rétabli), flux RSS à 7 articles, règles de réécriture simulées (`WP::parse_request`) pour `/blog/page/2/`, `/blog/categorie/x/` et sa page 2, un article.
- Mesure le 2026-12-02 en Chrome headless (agent render-inspector), 1440 × 900 et 390 × 844 tactile, après défilement. **Blog** : h1 74 / 42 px, `em` sauge 400 ; « À la une » 572 + 572, survol (image 1,05, arc 80deg, flèche 6 px), cible du clic = lien au centre de l'image et du texte ; pastilles sur une ligne défilante bord à bord à 390 ; champ 420 × 51 ; 3 colonnes de 355 px, visuel 4/3 rempli ; contour de focus sur la carte entière ; `scrollWidth` = largeur aux deux tailles. **Article** : visuel 1144 × 490 (350 × 220 à 390) ; colonnes 300 + 758 ; aside collé à 101 px ; lien 3 actif au h2 3 ; ancre à 109 px du haut ; bouton du sommaire replié / déplié à 390 ; écart avant h2 56 px ; encadré, image 16/9, citation, h3, FAQ fermée ; appel teal et anneau rogné ; « Écrit par » ; 3 cartes liées. **Thème** : 2 cartes, première en `fetchpriority="high"`. Une seule image prioritaire par page, aucun attribut doublé.
- Non vérifié : éditeur Elementor ouvert sur un article, erreurs console (non exposées par l'outil), Firefox et Safari, lecteur d'écran réel, « Copier le lien » (contexte http en local), pagination réelle (un seul article publié).
- 2026-12-24 : en-tête de la page Blog vu en Chrome headless à 1440 et 500 px ; appel sous l'article contrôlé dans le HTML seulement.

## Journal

> Entrees en ajout, la plus recente en premier. Au-dela de 250 lignes, de 15 ko ou de 10 entrees, le
> journal ancien s'archive dans `archives/<fiche>-journal.md` (voir `09-memoire.md`).

### 2026-12-27 — survol, recherche, sommaire

Titre « À la une » illisible au survol, à toutes les largeurs : corrigé. Barre masquée avec un seul article, champ de recherche réduit, colonne du sommaire resserrée. Vérifié à 416, 768, 930 et 1366 px sur le HTML de la préprod rendu avec les classes modifiées, avec un puis sept articles (brouillons inclus en mémoire seulement).

### 2026-12-24 — correctifs d'accessibilite (audit `.claude/audits/2026-12-24-web-moderne.md`)

Sous 360 px, le `h1` de la page Blog (widget Elementor) passe a 10,7vw, avec `!important` pour passer devant le reglage d'Elementor : « votre site internet » etait coupe. « / » du fil d'Ariane tu aux lecteurs d'ecran (`content: "/" / ""`).

### 2026-12-24 — textes de la page Blog

En-tête, appel, thèmes et extrait réécrits et validés section par section ; six articles de maquette passés en brouillon. Aucun code. Vérifié sur le HTML servi, pas à l'écran.

### 2026-12-02 — creation

Page Blog, archives par thème, recherche et page d'un article d'après les maquettes ; corps écrit dans Elementor, encadré par le thème (ADR 0007) ; widget Encadré ; 7 articles de la maquette en contenu local.

**Difficulte** : (1) les catégories répondaient 404 sous `/blog/categorie/` — avec une base personnalisée, WordPress enregistre la catégorie `with_front` à false, et un `flush_rewrite_rules()` lancé dans le même processus que le changement de structure régénère l'ancienne. (2) Sur l'article, la première image du corps recevait `fetchpriority="high"` deux fois et l'image de tête aucune ; sur les thèmes, les cartes portaient deux `loading="lazy"` : l'optimiseur d'images d'Elementor met le haut de page en tampon jusqu'au premier `the_content`, ne voit pas les images rendues ensuite par le thème, et ajoute ses attributs sans voir ceux déjà posés ; un `ob_start()` autour de `the_content()` l'empêchait en plus de vider son tampon. (3) À 390, l'image de l'article débordait de 143 px : `aspect-ratio` + `min-height` reporte la hauteur minimale sur la largeur (`min-width: 0` n'y change rien). (4) Ancres du sommaire 69 px trop bas : `scroll-margin-top` s'ajoute au `scroll-padding-top` du document.
**Solution** : (1) base `blog/categorie` en entier, flush dans un processus séparé (`node bin/wp-local.mjs rewrite flush`). (2) `Support\ImagePrioritaire` : vider le tampon par la méthode publique d'Elementor en entrant dans le gabarit, photo de tête par le filtre `wp_content_img_tag`, autres images en `lazy` posé par le thème ; en-tête de l'article envoyé avant le filtre `the_content`, appelé sans tampon. (3) Sous 560 px, hauteur fixe de 220 px au lieu du ratio. (4) `scroll-margin-top: 40px` seul.

Revue (code, WordPress ; sécurité non lancée : ni authentification, ni upload, ni SQL brut, seul formulaire = recherche en GET) : recherche vide redirigée, `single.php` réservé aux articles, article protégé titré et habillé, `post__not_in` fusionné, regex d'`id` du sommaire (plus de `data-id`, `id` manuel en double écarté), cible du sommaire sans `decodeURIComponent`, échec de copie annoncé, extrait vide non rendu, pagination lue « Page N », jetons (`--esw-color-creme-texte`, partagé avec la page projet ; `color-mix` sur l'accent et le crème), largeur d'intro en px, `aria-current="location"`. Écartés : format de date en réglage du site (la maquette fixe « 18 novembre 2026 »), libellé « Découvrir mes services » éditable (bloc du gabarit, comme les libellés des pages projet et service), transient pour « À la une » (deux requêtes légères), redirection de la catégorie par défaut.
