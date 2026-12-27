# Pages Realisations (page par type, archives par type, page projet, favoris)

**Domaine** : mise-en-page · **Creee** : 2026-11-30 · **Derniere intervention** : 2026-12-14

> Une fonctionnalite n'a **qu'une seule fiche** sur toute la vie du projet. Une nouvelle
> intervention sur le meme sujet enrichit celle-ci : la tete est reecrite, le journal recoit
> une entree. On ne cree jamais de seconde fiche.

## Objectif metier

Montrer les projets d'Esquisse Web au-dela du ruban de l'accueil ([Realisations de l'accueil](realisations-accueil.md), qui porte le type de contenu).
- **Page Realisations** (`/realisations/`, page Elementor 99) : en-tete editable, nombre de projets (a partir de 3), un carrousel par type (site vitrine, boutique en ligne, application web) en damier — favori, trois autres, « Voir plus » vers l'archive — puis la section Elementor « Le prochain projet sera peut-etre le votre. » avec trois services en photos rondes (widget `esw-services-cercles`, valide sur image le 2026-12-24 ; section absente de la maquette).
- **Archive d'un type** (`/realisations/categorie/{type}/`) : tous les projets du type.
- **Page projet** (`/realisations/{slug}/`) : en-tete, apercu, chiffres, recit et fiche technique, avant / apres, galerie, resultat et temoignage, questions frequentes, appel, projet suivant.
- La cliente choisit le favori de chaque type et l'ordre des projets et des groupes ; elle edite les textes des types dans Types de projet.

## Decisions en vigueur

- **Adresses** : page Elementor `realisations` ; taxonomie `esw_type_realisation` **publique**, `rewrite` `realisations/categorie` (`hierarchical` false) ; **pas d'archive du type de contenu** (`has_archive` false, l'ancienne `/realisations/tous-les-projets/` repond 404). `TypeRealisation::lienPage()` donne l'adresse de la page (retour des archives et des pages projet).
- **La taxonomie est enregistree avant le type de contenu** : ses regles passent avant celles des projets, dont la regle des fichiers joints `realisations/[^/]+/([^/]+)/?$` capterait `/realisations/categorie/{type}/`.
- **Favori = meta du type** (`esw_favori` = ID du projet) : un seul par groupe par construction. `Favori::de( WP_Term )` ne rend qu'un projet publie et encore de ce type. Colonne « Favori » de l'admin : etoile `<button aria-pressed>`, AJAX `esw_favori` (`edit_posts`, `edit_post`, `edit_term`, nonce) qui renvoie le favori de chaque type.
- **Groupe d'un projet = son type** (`TypeRealisation::typeDe()`, le premier par nom, comme le badge de `Realisation`).
- **Ordre des groupes = champ ACF « Rang »** du type (meta de terme `esw_ordre`), lu par `TypeRealisation::types()` ; sans rang, apres les autres, par nom. Le meme ordre regle les **sous-menus par type** (`MenusParType` : `edit.php` filtre par la taxonomie, surligne par `submenu_file`, liste triee par « Ordre » tant qu'aucune colonne n'est triee).
- **Contenu d'un groupe** (`Groupes`) : favori + `AUTRES` (3) projets par `menu_order` puis date ; au-dela, diapositive « Et N autres projets » vers l'archive (libelle du widget, vide : aucune). **Comptes par requete** (`Groupes::compter()`), pas `wp_count_posts()` ni `term->count` : projets distincts ayant un type, publies, sans mot de passe.
- **Projets proteges par mot de passe** : exclus des groupes, de l'archive, du ruban de l'accueil, du « projet suivant » et du favori (`has_password => false`) ; la page projet affiche le formulaire du coeur (`post_password_required()`), ses champs ne passant pas par `the_content()`.
- **Carrousel maison**, pas Swiper : les anneaux restent fixes pendant que le contenu glisse. Principe de `avis.js` (`est-actif` / `est-sortant`, fleches, balayage > 40 px), sans defilement automatique. Anneaux dans `Liste::decor()`, rangee vide aux **memes classes** superposee dans la meme case de grille (ecart mesure 0 px) ; en mobile, la carte sauge est le decor. Entree depuis le cote de la capture (∓48 px, `--esw-sens`), masquage par `visibility`, mouvement reduit : bascule immediate.
- **Accessibilite du carrousel** : `section` `aria-roledescription="carrousel"` titree par le `h2` du type, diapositives `role="group"` « k sur n », zone d'etat polie (modele `data-esw-modele`), navigation `hidden` retiree par le script (sans JS ou dans l'editeur : diapositives empilees, sans decor).
- **Rangee de projet sans pastilles** (`Liste::rangee()`, page Realisations, archives, carrousels, pages de service ; 2026-12-22, l'utilisateur trouvait que les pastilles passaient pour des liens) : « Client » / « Projet demo » en texte gras teal dans le surtitre, points forts en liste a puces rondes (masques sous 760 px). La page projet garde son badge en pastille.
- **Tablette (760 a 1024 px)** : liste des projets en cote a cote allege, sans « besoin », « realise avec » ni points forts (choisi le 2026-12-27 ; ecartes : grande capture au-dessus du texte, carte verte de l'accueil). Page projet : chiffres en anneaux cote a cote ; point de depart, titre a gauche et constats a droite ; fiche technique a cote des etapes (`.esw-realisation__colonne` en `display: contents`) ; avant / apres en scene, telephone devant l'ordinateur sur un disque coupe, legendes dessous (choisi le 2026-12-27 ; ecartes : bascule ordinateur / telephone, ancien site en medaillon sans poignee) ; resultat a cote de « En bref ». Fiche technique alignee sur la premiere etape et « En bref » sur le texte par `subgrid` (rangees 2 a 4 de la grille commune, ecart de rangee nul). Appel « Un projet similaire ? » en bande arrondie, bouton a droite.
- **Captures a hauteur fixe** : 360 px, 220 px sous 760 px, `cover`, `top`.
- **Archive d'un type** : gabarit du theme `taxonomy-esw_type_realisation.php` ; en-tete = nom et description du terme (repli « Tous les projets « X », clients et demos. »), compteur, rangees alternees (`Liste::rendre( posts, total )`), `PAR_PAGE` 24, ordre « Ordre » puis date (`ordonnerArchive()` sur `is_tax`).
- **Page projet** : gabarit `single-esw_realisation.php` → `Page::rendre()` ; libelles selon la nature (demo : « L'idee », « Ce que la demo montre » ; client : « Le point de depart », « Ce que ca a change ») ; bloc vide non rendu ; appel = template Elementor « Realisation — appel » (104), seule partie editable dans Elementor.
- **Champs ACF en 9 onglets** (`Champs`), emplacements numerotes en groupes (ACF gratuit sans repeteur ni galerie) : meta `{groupe}_{sous-champ}` (`esw_etape_2_titre`), lues par `Fiche::depuis()`.
- **Assets** des gabarits par `Gabarits` (Elementor gratuit sans Theme Builder) ; widget `RealisationsGroupes` (`esw-realisations-groupes`) pour la page.
- **Compteur masque sous `Liste::COMPTEUR_MIN` (3)** : bandeau de la page et de l'archive, et « N projets » du titre de chaque groupe (`Groupes::groupe()`) — « 01 projet » souligne le peu. Le `h2` du groupe ne porte alors que le nom du type.
- **Bouton « Voir le site en ligne »** (`Page::enLigne()`) : dans la scene verte, sous l'ecran du centre, en creme, a toutes les largeurs (demande le 2026-12-27) ; a cote de la scene dans le HTML, car elle est `aria-hidden`. Sans capture, il revient dans l'en-tete.
- **Haut de page** : 36 a 56 px au lieu de 96 a 124 (demande le 2026-12-27) ; 36 px en mobile par `--esw-haut-page`.
- **FAQ en « rond des reponses »** a partir de 760 px : composant commun, voir [services-pages](services-pages.md).
- **Visionneuse de la galerie** (`Visionneuse`, `visionneuse.js`) : appui sur la capture ou son bouton, `<dialog>` modal ; un appui agrandit autour du point touche (2,5 fois au telephone, plafond : image d'origine ; 1,5 fois au moins sur grand ecran), defilement natif ensuite, pincement laisse au navigateur. Elle rend la galerie sur la derniere capture vue (evenement `esw-capture`). Ecartes : PhotoSwipe (pas de version depuis mai 2024), lightbox d'Elementor (hors charte). Captures a envoyer en 1600 px de large au moins.
- **Avant / apres** (`AvantApres`, onglet ACF) : paires ordinateur (1440 × 900) et telephone (390 × 844, densite 2) ; nouvelle capture dessous, ancienne dessus rognee par `clip-path` selon `--esw-position`. Clavier et lecteurs d'ecran : `<input type="range">` transparent, `hidden` jusqu'au script, `aria-valuetext` depuis `data-esw-modele`. Souris et doigt : `pointerdown/move` sur la vue (le pouce natif, fin, echappe au doigt sur iOS), `touch-action: pan-y`. Etiquette du cote reduit effacee sous 12 % / au-dela de 88 %. Paire incomplete ignoree. Legendes communes dans le `figcaption`. Apres le recit, avant la galerie. Titre : `h2` `screen-reader-text`, le surtitre visible est `aria-hidden` (aucun titre visible valide).
- **Questions frequentes** (`Questions`, onglet « Questions », 8 emplacements `esw_question_N_*`) : `Support\Accordeon`, h2 « {nom}, *en quelques questions.* » (une seule chaine), apres le resultat. Noeud WebPage de Yoast → `[ WebPage, FAQPage ]` + `mainEntity` (`wpseo_schema_webpage`), sauf mot de passe ou `mainEntity` deja pose. Un lien `<a href>` permis dans la reponse (`Questions::BALISES` passe a `Accordeon::rendre()`, vide par defaut : services et widget FAQ restent en texte echappe). `&amp;` garde dans le JSON-LD (HTML valide ; decoder reintroduirait des balises). Assets de l'accordeon seulement si questions.
- **Titre de la demarche** : champ `esw_etapes_titre`, `h2` sous le surtitre « Ce que j'ai fait ».
- **Un seul appel en bas de la page projet** : filtre `esw_footer_sans_appel` (`SiteFooter::isSansAppel()`), mis a vrai par `Gabarits::sansAppelDuPied()` sur une page projet **si le template 104 existe** (sinon le pied garde son appel). Le reglage « Masquer l'appel » n'existe que sur les documents Elementor.
- **`Fiche::depuis()` memoise par identifiant** : page, assets et balisage la lisent dans la meme requete.
- **SEO** : archives par type en `noindex` (Yoast, retirees du sitemap) tant qu'aucun type n'a 3 projets ; modeles de titre `%%title%% : realisation %%sep%% %%sitename%%` et `%%term_title%% : realisations %%sep%% %%sitename%%` ; titres personnalises ecrits avec « | » en dur, comme l'accueil.
- Ecarte : barre de filtres par type et « Voir plus » de bas de liste (remplaces par les groupes) ; archive de tous les projets ; template Elementor d'en-tete d'archive (« Realisations — archive », 102 : texte fixe, pas adapte au type) ; rang 1/2/3 sur le projet (unicite a maintenir a la main).

## Fichiers et fonctions

- `src/Realisations/TypeRealisation.php` — `types()`, `typeDe()`, `lienPage()`, `ordonnerArchive()`, `VERSION_REECRITURE` (3).
- `src/Realisations/Favori.php`, `assets/js/admin/favori.js` — colonne, `de()`, `enregistrer()` (AJAX).
- `src/Realisations/MenusParType.php` — `ajouter()`, `surligner()`, `ordonner()`.
- `src/Realisations/Champs.php` — groupes ACF du projet (11 onglets) et du type (« Rang »).
- `src/Realisations/Liste.php` — `rendre()` (archive), `compteur()`, `rangee( projet, rang, en_diapo )`, `decor()`, `sens()`, `prechargerPhotos()`.
- `src/Realisations/Groupes.php` — `rendre()`, `projets()`, `groupe()`, `plus()`, `navigation()`.
- `src/Elementor/Widgets/ServicesCercles.php`, `assets/css/components/services-cercles.css` — « Services en cercles » : repeteur service + texte du lien, photo prise dans le service ; arc et photo animes au survol, liste sous 768 px.
- `src/Elementor/Widgets/RealisationsGroupes.php` — widget « Realisations par type » (libelle « Voir plus »).
- `assets/css/components/realisations-liste.css`, `assets/js/components/realisations-liste.js` — rangees, groupes, carrousel (`carrousel()`), trace des anneaux (`tracer()`).
- `taxonomy-esw_type_realisation.php` — archive d'un type.
- `single-esw_realisation.php`, `src/Realisations/Page.php`, `Fiche.php`, `assets/css/components/realisation.css`, `assets/js/components/realisation.js` — page projet.
- `src/Realisations/Gabarits.php`, `src/AssetsManager.php` — assets des deux gabarits (accordeon si questions), marqueurs du template d'appel, `sansAppelDuPied()`.
- `src/Realisations/AvantApres.php` — `rendre()`, `comparaison()` ; style `.esw-comparaison*` dans `realisation.css`, script `comparaison()` dans `realisation.js`.
- `src/Realisations/Questions.php` — `rendre()` (accordeon), `baliser()` (FAQPage, Hookable dans `Theme::boot()`).
- `src/SiteFooter.php` — filtre `esw_footer_sans_appel` ; `src/Support/Accordeon.php` — parametre `$balises`.

## Points de vigilance

- Changer le slug du type, de la taxonomie ou l'ordre d'enregistrement : incrementer `VERSION_REECRITURE`, verifier `wp rewrite list --match=/realisations/categorie/x/` (sous Git Bash : `MSYS_NO_PATHCONV=1`).
- Un projet nomme « categorie » serait inaccessible.
- Un favori depublie ou passe dans un autre type est ignore (`Favori::de()`), mais sa meta reste : le groupe repart sur l'ordre « Ordre ».
- Un projet a deux types apparait dans les deux groupes, mais son badge affiche le premier type par nom, et il ne peut etre favori que de celui-ci (`typeDe()`). Un seul type par projet reste la regle de saisie.
- La meta `esw_favori` d'un type survit au depart du projet vers un autre type : s'il revient, il redevient favori.
- « Projet suivant » : tous types confondus, ordre « Ordre » puis date, borne a `PLAFOND_SUIVANT` (100) projets : au-dela, pas de lien suivant.
- Titre « Le prochain projet… » : espaces insecables voulues (`Le&nbsp;prochain&nbsp;projet`, `le&nbsp;vôtre`), et « peut-être » dans un `<span style="white-space: nowrap">`, sinon il se coupe au trait d'union.
- Le widget est dynamique (`is_dynamic_content()` par defaut) : apres changement de son `render()`, purger `_elementor_element_cache` de la page 99.
- Contenu local pose par script, a refaire en preprod : page 99 (widget, h1 `clamp(36px, 4.4vw, 56px)`, mobile `min(36px, 9.2vw)` : trois lignes de 320 a 1920, « commence » seul sur sa ligne a 60 px, section « Votre projet », Yoast), alt du media 88, template 104, rangs des types 6/8/10, type 8 « Boutique en ligne » (`boutique-en-ligne`), descriptions des types, options Yoast (modeles de titre, noindex des types), projet 73 (textes, questions, techno Elementor, Yoast) et medias 200-207. Textes valides : fiche Notion « Realisations ».
- **Avant / apres et mention de la messagerie : accord de la cliente a obtenir avant la mise en ligne.** L'ancienne capture vient de la Wayback Machine en mode `if_` (sans barre d'archive) ; le premier ecran n'inclut pas le credit de l'ancien prestataire, ne pas le montrer.
- Les deux captures d'une paire avant / apres doivent avoir la meme taille, sinon la poignee ne separe pas les memes endroits.
- Une capture headless hors fenetre (`--section`, `--pleine-page`) rend les images de la comparaison vides : mesurer la comparaison section amenee dans la fenetre.
- Inutilises, non supprimes : medias 91 et 92 (anciennes captures), template 102 « Realisations — archive » (pas de corbeille pour `elementor_library`).

## Tests

- Pas de test automatise. 2026-11-30, Chrome headless 1440 et 390 tactile, et requetes authentifiees : carrousel, decor, archive, sous-menus, etoiles et AJAX du favori (nonce, droits), projets a mot de passe, adresses (detail dans l'archive du journal).
- 2026-12-14, Chrome headless 1440 / 390 tactile : comparaison (pointeur 5 % puis 80 %, clavier 95 % annonce, etiquettes effacees aux bords), empilee en mobile, sans debordement ; h1 de la page 99 sur 3 lignes ; compteurs absents ; JSON-LD `[WebPage, FAQPage]`, 8 questions ; pied sans appel ; archives `noindex`. Non verifie : vrai iOS, lecteur d'ecran reel, aide ACF dans l'admin.
- Non verifie : erreurs console (non exposees par l'outil), Firefox et Safari, lecteur d'ecran reel, editeur Elementor (apercu a plat), ecran d'edition ACF du projet dans Gutenberg, vrai appareil tactile.

## Journal

> Entrees en ajout, la plus recente en premier. Au-dela de 250 lignes, de 15 ko ou de 10 entrees, le
> journal ancien s'archive dans `archives/<fiche>-journal.md` (voir `09-memoire.md`).

### 2026-12-26 — evolution

Visionneuse plein ecran sur la galerie. **Difficulte** : `image.width` rend la largeur affichee, pas l'originale. **Solution** : dimensions en `data-esw-largeur` / `-hauteur`, taille calculee en `cqw` / `cqh`.

### 2026-12-24 — correctifs d'accessibilite (audit `.claude/audits/2026-12-24-web-moderne.md`)

Titres des etapes d'un projet : `white-space: normal` sur le declencheur, reset.css d'Hello interdit le retour a la ligne dans un `button` (debordement des 390 px). « + » et poignee avant / apres visibles en contraste eleve (`forced-colors`). Survol du lien d'un projet en `--esw-color-orange-texte`.

### 2026-12-22 — evolution (rangees sans pastilles)

Badge de nature en texte, points forts en liste (maquette avant / apres validee par l'utilisateur), modificateur `--client` retire. Sans accroc ; rendu verifie en capture sur la page Site vitrine. Detail dans la fiche [Pages Services](services-pages.md).

### 2026-12-14 — evolution

- **Change** : textes valides le 14 decembre reportes (page 99, projet 73, types, Yoast) ; avant / apres a poignee, FAQ balisee FAQPage, titre de la demarche, compteur masque sous 3, appel du pied retire des pages projet, phrase de repli ; captures en Chrome headless. Revue (code, WordPress) : pouce du curseur trop fin au doigt, liens de l'accordeon ouverts au widget de la cliente, aide ACF rendue en lien, `mainEntity` ecrase, fiche lue trois fois, legendes indexees par libelle traduit, titre de FAQ en deux chaines, appel du pied retire meme sans template — corriges. Ecarte : decoder `&amp;` du JSON-LD, retirer `loading` / `fetchpriority` (pieges du domaine), singulier de `_n()`.
- **Difficulte** : (1) captures : bandeau cookies du site client, barre d'archive de la Wayback Machine, chargement de l'archive au-dela de 30 s, densite fixee a 1 par `mesure-rendu.mjs`, defilement `smooth` qui empechait d'atteindre le formulaire ; (2) les captures headless pleine page et de section rendaient la comparaison vide alors que les images etaient chargees ; (3) le nouveau h1, plus long, passait sur 5 lignes avec un mot seul ; (4) `Page.php` deja a 485 lignes.
- **Solution** : (1) CSS injecte pour masquer le bandeau et forcer `scroll-behavior: auto`, mode `if_` de la Wayback Machine (page archivee sans barre), copie locale du script de mesure avec delai de 120 s et densite 2 pour le telephone ; image « Sur telephone » composee en HTML puis capturee ; (2) section amenee dans la fenetre avant capture : rendu juste, artefact de la capture hors fenetre ; (3) taille ramenee a 60 px au plus, 3 lignes partout ; (4) deux classes a part, `AvantApres` et `Questions`.

Entrees anterieures : [archives/realisations-pages-journal.md](archives/realisations-pages-journal.md).

## Lecons retenues

- Une adresse sous `/realisations/` se teste dans `rewrite list` : l'ordre d'enregistrement taxonomie / type de contenu decide.
- Garder un decor fixe pendant qu'un contenu glisse : le superposer avec les memes classes, pas calculer sa position.
- Un etat unique par groupe (favori) se stocke sur le groupe, pas sur l'element.
- Une capture headless hors fenetre peut rendre vide ce qui s'affiche : mesurer dans la fenetre avant de conclure.
