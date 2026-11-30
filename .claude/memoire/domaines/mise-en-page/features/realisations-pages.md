# Pages Realisations (page par type, archives par type, page projet, favoris)

**Domaine** : mise-en-page · **Creee** : 2026-11-30 · **Derniere intervention** : 2026-11-30

> Une fonctionnalite n'a **qu'une seule fiche** sur toute la vie du projet. Une nouvelle
> intervention sur le meme sujet enrichit celle-ci : la tete est reecrite, le journal recoit
> une entree. On ne cree jamais de seconde fiche.

## Objectif metier

Montrer les projets d'Esquisse Web au-dela du ruban de l'accueil (fiche [Realisations de l'accueil](realisations-accueil.md), qui porte aussi le type de contenu).
- **Page Realisations** (`/realisations/`, page Elementor 99) : en-tete editable, nombre de projets publies, puis un groupe par type de projet (site vitrine, e-commerce, application web) en damier. Chaque groupe est un carrousel a fleches : le favori du type, puis trois autres projets, et « Voir plus » vers l'archive du type s'il y en a davantage.
- **Archive d'un type** (`/realisations/categorie/{type}/`) : tous les projets du type.
- **Page projet** (`/realisations/{slug}/`) : en-tete, apercu des ecrans, chiffres cles, recit, fiche technique, galerie, resultat et temoignage, appel, projet suivant.
- La cliente choisit dans le tableau de bord le favori de chaque type et l'ordre des projets et des groupes ; elle edite les textes des types dans Types de projet.

## Decisions en vigueur

- **Adresses** : page Elementor `realisations` ; taxonomie `esw_type_realisation` **publique**, `rewrite` `realisations/categorie` (`hierarchical` false) ; **pas d'archive du type de contenu** (`has_archive` false, l'ancienne `/realisations/tous-les-projets/` repond 404). `TypeRealisation::lienPage()` donne l'adresse de la page (retour des archives et des pages projet).
- **La taxonomie est enregistree avant le type de contenu** : ses regles passent avant celles des projets, dont la regle des fichiers joints `realisations/[^/]+/([^/]+)/?$` capterait `/realisations/categorie/{type}/`.
- **Favori = meta du type** (`esw_favori` = ID du projet), pas du projet : un seul par groupe par construction, rien a retirer ailleurs. `Favori::de( WP_Term )` ne rend qu'un projet **publie et encore de ce type** (sinon 0). Colonne « Favori » de la liste d'admin : etoile `<button aria-pressed>`, AJAX `esw_favori` (droits `edit_posts`, `edit_post` du projet, `edit_term` du type, nonce) qui renvoie le favori de chaque type pour mettre a jour les autres lignes. Remplace la colonne « Mise en avant » 1/2/3 (`MiseEnAvant`, meta `esw_mise_en_avant`, supprimes).
- **Groupe d'un projet = son type** (`TypeRealisation::typeDe()`, le premier par nom, comme le badge de `Realisation`).
- **Ordre des groupes = champ ACF « Rang »** du type (meta de terme `esw_ordre`), lu par `TypeRealisation::types()` ; sans rang, apres les autres, par nom. Le meme ordre regle les **sous-menus par type** (`MenusParType` : `edit.php` filtre par la taxonomie, surligne par `submenu_file`, liste triee par « Ordre » tant qu'aucune colonne n'est triee).
- **Contenu d'un groupe** (`Groupes`) : favori + `AUTRES` (3) projets du type par `menu_order` puis date ; si le type compte plus de projets visibles, derniere diapositive « Et N autres projets » + lien (libelle du widget, defaut « Voir plus ») vers `get_term_link()`. Libelle vide : pas de derniere diapositive. Type sans projet publie : pas de groupe. **Comptes par requete** (`Groupes::compter()`, `found_posts` d'une requete d'une ligne), pas `wp_count_posts()` ni `term->count` : le bandeau compte les projets **distincts ayant un type**, publies, sans mot de passe (un projet sans type n'apparait nulle part et ne compte pas) ; chaque groupe, ses projets visibles.
- **Projets proteges par mot de passe** : exclus des groupes, de l'archive, du ruban de l'accueil, du « projet suivant » et du favori (`has_password => false`) ; la page projet affiche le formulaire du coeur (`post_password_required()`), ses champs ne passant pas par `the_content()`.
- **Carrousel maison**, pas Swiper (`elementor-carrousel` de la bibliotheque) : meme principe que `avis.js` (diapositives superposees, `est-actif` / `est-sortant`, fleches, balayage > 40 px horizontal), sans defilement automatique. Les anneaux restent fixes pendant que le contenu glisse : hors de portee d'un fondu Swiper sans le detourner.
- **Decor de meme geometrie** : les anneaux ne sont pas dans les diapositives mais dans `Liste::decor()`, une rangee vide aux **memes classes** (`esw-projets__projet`, capture fantome de meme hauteur) superposee dans la meme case de grille. La plus haute diapositive fixe la hauteur, toutes s'y etirent : le visuel tombe au meme endroit (ecart mesure 0 px). En mobile, la carte sauge est celle du decor, les diapositives sont transparentes.
- **Transition** : `--esw-sens` (1, -1 sur `est-inverse`) ; entree depuis le cote de la capture (`translate` ∓48 px), sortie vers celui du texte, fondu ; masquage par `visibility` (retire de la tabulation et de l'arbre d'accessibilite). Mouvement reduit : bascule immediate.
- **Accessibilite** : `section` `aria-roledescription="carrousel"` titree par le `h2` du type ; diapositives `role="group"` « k sur n » ; projets en `h3` ; position « 01 / 05 » `aria-hidden` ; zone d'etat polie « 2 sur 5 : Nom » (modele traduit en `data-esw-modele`). Navigation rendue `hidden`, retiree par le script : sans JS ou dans l'editeur, diapositives les unes sous les autres, sans decor.
- **Captures a hauteur fixe** : 360 px, 220 px sous 760 px, `object-fit: cover`, `object-position: top` (pages entieres capturees).
- **Archive d'un type** : gabarit du theme `taxonomy-esw_type_realisation.php` ; en-tete = nom et description du terme (repli « Tous les projets « X », clients et demos. »), compteur, rangees alternees (`Liste::rendre( posts, total )`), `PAR_PAGE` 24, ordre « Ordre » puis date (`ordonnerArchive()` sur `is_tax`).
- **Page projet** : gabarit `single-esw_realisation.php` → `Page::rendre()` ; libelles selon la nature (demo : « L'idee », « Ce que la demo montre » ; client : « Le point de depart », « Ce que ca a change ») ; bloc vide non rendu ; appel = template Elementor « Realisation — appel » (104), seule partie editable dans Elementor.
- **Champs ACF en 9 onglets** (`Champs`), emplacements numerotes en groupes (ACF gratuit sans repeteur ni galerie) : meta `{groupe}_{sous-champ}` (`esw_etape_2_titre`), lues par `Fiche::depuis()`.
- **Assets** des gabarits par `Gabarits` (Elementor gratuit sans Theme Builder) ; widget `RealisationsGroupes` (`esw-realisations-groupes`) pour la page.
- Ecarte : barre de filtres par type et « Voir plus » de bas de liste (remplaces par les groupes) ; archive de tous les projets ; template Elementor d'en-tete d'archive (« Realisations — archive », 102 : texte fixe, pas adapte au type) ; rang 1/2/3 sur le projet (unicite a maintenir a la main).

## Fichiers et fonctions

- `src/Realisations/TypeRealisation.php` — `types()`, `typeDe()`, `lienPage()`, `ordonnerArchive()`, `VERSION_REECRITURE` (3).
- `src/Realisations/Favori.php`, `assets/js/admin/favori.js` — colonne, `de()`, `enregistrer()` (AJAX).
- `src/Realisations/MenusParType.php` — `ajouter()`, `surligner()`, `ordonner()`.
- `src/Realisations/Champs.php` — groupes ACF du projet (9 onglets) et du type (« Rang »).
- `src/Realisations/Liste.php` — `rendre()` (archive), `compteur()`, `rangee( projet, rang, en_diapo )`, `decor()`, `sens()`, `prechargerPhotos()`.
- `src/Realisations/Groupes.php` — `rendre()`, `projets()`, `groupe()`, `plus()`, `navigation()`.
- `src/Elementor/Widgets/RealisationsGroupes.php` — widget « Realisations par type » (libelle « Voir plus »).
- `assets/css/components/realisations-liste.css`, `assets/js/components/realisations-liste.js` — rangees, groupes, carrousel (`carrousel()`), trace des anneaux (`tracer()`).
- `taxonomy-esw_type_realisation.php` — archive d'un type.
- `single-esw_realisation.php`, `src/Realisations/Page.php`, `Fiche.php`, `assets/css/components/realisation.css`, `assets/js/components/realisation.js` — page projet.
- `src/Realisations/Gabarits.php`, `src/AssetsManager.php` — assets des deux gabarits, marqueurs du template d'appel.

## Points de vigilance

- Changer le slug du type, de la taxonomie ou l'ordre d'enregistrement : incrementer `VERSION_REECRITURE`, verifier `wp rewrite list --match=/realisations/categorie/x/` (sous Git Bash : `MSYS_NO_PATHCONV=1`).
- Un projet nomme « categorie » serait inaccessible.
- Un favori depublie ou passe dans un autre type est ignore (`Favori::de()`), mais sa meta reste : le groupe repart sur l'ordre « Ordre ».
- Un projet a deux types apparait dans les deux groupes, mais son badge affiche le premier type par nom, et il ne peut etre favori que de celui-ci (`typeDe()`). Un seul type par projet reste la regle de saisie.
- La meta `esw_favori` d'un type survit au depart du projet vers un autre type : s'il revient, il redevient favori.
- « Projet suivant » : tous types confondus, ordre « Ordre » puis date, borne a `PLAFOND_SUIVANT` (100) projets : au-dela, pas de lien suivant.
- Le widget est dynamique (`is_dynamic_content()` par defaut) : apres changement de son `render()`, purger `_elementor_element_cache` de la page 99.
- Contenu local pose par script (non versionne) : page 99 (widget `esw-realisations-groupes`), template 104, projets demo 96/97/98, rangs 1/2/3 des types 6/8/10, favoris 73/75/77, type 8 renomme « E-commerce » (`e-commerce`). A refaire en preprod.
- Template 102 « Realisations — archive » inutilise, **non supprime** (pas de corbeille pour `elementor_library`, suppression definitive laissee a l'utilisateur).
- Les descriptions des types sont vides : l'archive affiche la phrase de repli.

## Tests

- Pas de test automatise. Mesure le 2026-11-30 en Chrome headless (agent render-inspector), a 1440 × 900 et 390 × 844 tactile, avec trois projets temporaires (supprimes) pour la diapositive « Voir plus » : ecart decor / diapositive active 0 px (3 groupes, 2 largeurs) ; capture gauche / droite / gauche ; image 360 / 220, `cover`, `50% 0%` ; cinq clics : 02…05 puis 01, zone d'etat juste, anneaux immobiles ; a 150 ms, entree depuis −48 px (groupe normal), +48 px (inverse) ; tabulation : lien de la diapositive active puis fleches seulement ; 390 : decor rgb(244, 246, 239), diapositive transparente, anneaux 0,7, balayage 120 px → 02 ; mouvement reduit : `transition: none` ; pas de debordement horizontal. Archive : 5 rangees alternees, h1 70 / 40 px, intro 20 / 18 px.
- Admin, par requetes authentifiees : sous-menus dans l'ordre des rangs et surlignes, liste filtree triee par « Ordre », etoiles `aria-pressed` justes ; AJAX : bascule, retrait sans effet sur un non-favori, nonce invalide 403, sans session 400 ; champ « Rang » sur l'ecran du type.
- Mot de passe (projet 98 protege le temps du test) : bandeau 05, groupe a 1 projet sans fleches, formulaire sur la page projet, archive 01 ; retabli.
- Adresses : `/realisations/`, `/realisations/categorie/{type}/` 200, `/tous-les-projets/` 404.
- Non verifie : erreurs console (non exposees par l'outil), Firefox et Safari, lecteur d'ecran reel, editeur Elementor (apercu a plat), ecran d'edition ACF du projet dans Gutenberg, vrai appareil tactile.

## Journal

> Entrees en ajout, la plus recente en premier. Au-dela de 250 lignes, de 15 ko ou de 10 entrees, le
> journal ancien s'archive dans `archives/<fiche>-journal.md` (voir `09-memoire.md`).

### 2026-11-30 — creation

Page Realisations, archive, page projet, champs ACF en 9 onglets, puis refonte demandee par l'utilisateur dans la meme branche : groupes par type en carrousels, favori par type, sous-menus par type, archives par type a la place de l'archive de tous les projets, filtres retires, captures a hauteur fixe.

**Difficulte** : (1) collisions de classes (`esw-projets__etiquette` du libelle de filtre et des points forts) et en-tete d'archive en `calc(50% - 28px)` sous les anneaux ; (2) anneaux debordant de la page (5 px a 1440, 26 px a 1024) ; (3) garder les anneaux fixes pendant que le contenu glisse, sans calculer leur position ; (4) la nouvelle adresse `/realisations/categorie/{type}/` captee par la regle des fichiers joints des projets ; (5) favori unique par groupe.
**Revue** (code-reviewer, wordpress-reviewer, security-auditor) : corrige le compteur (projets sans type), les projets a mot de passe, le champ mort `Realisation::$type_slug`, le balayage de la galerie sans test d'axe, des fleches au nom identique dans les trois carrousels, des couleurs recopiees (`color-mix` sur l'accent). Ecarte : `rel=noreferrer` sur le lien du site client (la politique par defaut n'envoie que l'origine, utile au client), prefixe de `est-inverse` (convention `est-*` des etats dans tout le theme), cache de `types()` (`get_terms` deja en cache de requete), course de deux clics dans `favori.js` (desactiver le bouton perdrait le focus), decoupage de `Page.php` (482 lignes), teinte `#e8ecdd` de la legende (pas de jeton equivalent).
**Solution** : (1) libelle renomme `__libelle`, filtres au-dessus des anneaux ; (2) `overflow-x: clip` sur `main` de l'archive et `.elementor > .e-con:has(.esw-projets)` ; (3) un decor aux memes classes que les diapositives, dans la meme case de grille ; (4) taxonomie enregistree avant le type de contenu ; (5) favori stocke sur le terme, pas sur le projet.
