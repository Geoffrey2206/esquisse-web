# Pages Services (type de contenu, page Services, page d'un service)

**Domaine** : mise-en-page · **Creee** : 2026-11-30 · **Derniere intervention** : 2026-12-24

> Une fonctionnalite n'a **qu'une seule fiche** sur toute la vie du projet. Une nouvelle
> intervention sur le meme sujet enrichit celle-ci : la tete est reecrite, le journal recoit
> une entree. On ne cree jamais de seconde fiche.

## Objectif metier

Presenter les prestations d'Esquisse Web au-dela des cartes de l'accueil (fiche [Services de l'accueil](services-accueil.md)).
- **Page Services** (`/services/`, page Elementor 119, maquette « Services ») : en-tete (surtitre, titre, texte, raccourcis vers chaque service, photo), un article par service (photo ronde, mot-cle, nom, accroche, nom et delai des formules, ligne de prix, lien vers la page du service, appel au diagnostic), « Ce qui est compris » (engagements numerotes), questions frequentes.
- **Page d'un service** (`/services/{slug}/`) : **sans maquette**, dans la charte. En-tete (mot-cle, nom, accroche, bouton vers l'appel, photo dans son anneau), formules et inclus, texte libre, projets du type lie, questions propres, appel, autres services.
- La cliente saisit chaque service une fois (menu **Services**) ; il sert a l'accueil, a la page Services et a sa page.

## Decisions en vigueur

- **Type de contenu `esw_service`** (ADR 0005) : adresse `services`, `has_archive` false (la page Elementor garde `/services/`), `supports` titre, editeur, extrait, image, attributs, revisions. Titre = nom, extrait = texte de la carte de l'accueil, image mise en avant = photo, « Ordre » = rang (`TypeService::services()` : `menu_order` puis titre, ou les identifiants donnes, dans leur ordre ; publies, sans mot de passe, `PLAFOND` 20). Regles regenerees une fois par `VERSION_REECRITURE` (1).
- **Champs ACF declares en PHP** (`Services\Champs`), tous prefixes `esw_service_` : les cles ACF derivent des noms et doivent rester distinctes de celles des realisations. Six onglets : carte de l'accueil (mot-cle, mention, photo mobile, cadrage x / y / taille), presentation (accroche, texte du lien `esw_service_lien_texte`), formules (titre de section, 4 groupes nom / prix / texte / delai, ligne de prix `esw_service_prix`, remarques une par ligne), inclus (intitule, vide = « Inclus », liste une par ligne), titre de la section formules (`esw_service_formules_titre`), questions (5 groupes question / reponse), realisations (champ taxonomie : type de projet lie, `save_terms` 0). Lus par `get_post_meta()` dans `Service::depuis()`.
- **Briques ACF partagees** : trait `Support\ChampsAcf` (onglet, message, texte, zoneTexte, titreTexte, groupe), extrait de `Realisations\Champs` **sans changer ses cles** (verifie : `field_esw_etape_1_texte` toujours la).
- **Page Services en Elementor** (mise en page de la page Realisations) : en-tete natif (`esw-entete-section`) + widget **Raccourcis** (`esw-services-raccourcis`, masques sous 768 px) ; widget **Liste des services** (`esw-services-liste`) ; widget **Engagements** (`esw-engagements`, numero dans un anneau qui tourne de 72° d'un item au suivant) ; widget **Questions frequentes** (`esw-faq`).
- **Article de la liste** (maquettes `Trait-Paralleles` et `Trait-Mobile`, https://claude.ai/artifact/TihUYcv91FoYupueXJC59n, validees et realisees le 2026-12-23) : identifiant = slug du service (cible des raccourcis). Photo ronde coupee par le bord de l'ecran, a droite puis a gauche ; **texte intermediaire** (ni texte des formules, ni remarques, ni inclus : sur la page du service seulement). **La pilule pleine mene a la page du service** (texte = champ du service, sinon reglage du widget), le diagnostic est un lien souligne. Composant en pleine largeur (`100vw`), section en `overflow-x: clip` par `:has()` ; proportions en vw (photo 40,6vw, 680 px max).
- **Traits entre les photos** (`services-liste.js`) : quatre paralleles a une seule courbe directrice en arcs de cercle, donc aucun croisement ; traces au defilement avec retard. Au-dessus de 1024 px, une courbe serpente de photo en photo ; `angleDePassage()` la fait quitter la photo plus tot quand l'ecran s'elargit, sinon elle remonte entre deux services. Jusqu'a 1024 px (tablette comprise, non dessinee), un faisceau par photo entre par le bord oppose et sort de son cote, hors du texte. Recalcul par `ResizeObserver` sur la liste ; mouvement reduit : entiers et immobiles ; sans JS : pas de traits. Couleurs en CSS (`path:nth-child( 4n + k )`). Le seuil 1024 est ecrit dans la feuille **et** dans le script.
- **`Services\Blocs`** (remarques, inclus) : page du service seulement, classes du composant en parametre (`{bloc}__remarques`).
- **h1 de la page Services** (reglage en base, page 119) : `clamp(40px, 4.4vw, 60px)`, `&nbsp;` avant « suivi. » ; « Vitrine + rendez‑vous » avec U+2011 (trait d'union insecable).
- **FAQ partagee** : `Support\Accordeon::rendre( questions, prefixe, balise )` pour le widget et la page du service (handles `esw-faq`) : `<button aria-expanded aria-controls>` dans un titre, `role="region"` jusqu'a 6 reponses, rendu ouvert par le serveur puis `faq.js` n'en ouvre qu'une ; cercle sauge pale rempli de teal ouvert. Accordeon natif ecarte.
- **Page d'un service** : `single-esw_service.php` → `Services\Page::rendre()` ; mot de passe verifie dans le gabarit. Sections rendues seulement si elles ont du contenu. Projets du type lie : `Groupes::projets( type, 1 )` (favori + 1) en rangees `Liste::rangee( …, 'h3' )` ; lien « Tous les projets « X » » seulement si le type compte plus de projets que ceux montres (`$type->count`). Appel = template Elementor **« Service — appel »** (117, copie de « Realisation — appel »), enroule avec `id="appel"` (`ElementorTemplate::wrapped()` accepte un identifiant) ; le bouton de l'en-tete n'est rendu que si l'appel l'est. Autres services : cartes de l'accueil (`Cartes::rendre()`). Assets par `Services\Gabarits` : feuilles Liste et FAQ seulement si la page a un type lie ou des questions.
- **Titres de section de la page d'un service** : `Page::titre( id, titre, souligne )`, une seule chaine, relief (italique sauge) entre asteriques (nombre impair : asteriques laissees visibles). Titre des formules = champ du service (vide : « Selon votre besoin, *pas plus.* ») ; les autres dans le code, communs aux 4 services : « Des projets *que j'ai réalises.* », « Avant de *se lancer.* », « Vous avez *un autre besoin ?* » (valides le 2026-12-22 ; l'utilisateur refuse les tournures a virgule « trop IA » du type « Ce que ca donne, en vrai. »). Restent dans le code : « Formules », « Tous les services », « Demander mon diagnostic gratuit ».
- **Section Formules de la page d'un service** (piste D de l'artefact « Site vitrine — section Formules, deux pistes », choisie le 2026-12-22 ; ecartees : colonnes statiques, liste et durees, escalier) : `Page::formules()`. Colonnes separees d'un filet sauge pale (`--esw-formules` = nombre), numero dans un cercle ouvert trace a la main (3 chemins `ANNEAUX`, en boucle), nom h3, texte, ligne delai / prix, **barre de duree relative** si au moins 2 formules ont un delai en semaines (`durees()` : plus grand nombre du delai / plus long ; « Reponse sous 48h » → aucune barre). Une formule seule : 480 px max. Inclus : bandeau teal, coches orange en bords de `::before`. Trait orange sous le relief du titre (`souligne`), **a partir de 760 px seulement** (l'`em` en inline-block ne se coupe plus). Sous 900 px : une colonne, filets horizontaux.
- **Animation de la section Formules** (`service.js`, CSS dans `service.css`) : `.est-anime` sur la section si son haut est sous 85 % de l'ecran au chargement, puis `.est-joue` **sur chaque partie** (tete, chaque formule, remarques, bandeau) a son entree (`rootMargin` bas −25 %) ; les parties d'un meme lot recoivent `--esw-ordre` (decalage 0,35 s). Montee 1,2 s, cercle 1,6 s (+0,5 s), barre 1,6 s (+1 s), coches une a une des 0,8 s. Survol (hover et mouvement permis) : colonne `translate` −8 px, cercle `rotate` −18deg — `translate` / `rotate`, pas `transform`, que l'animation occupe. Sans JS, mouvement reduit ou section deja a l'ecran : aucune classe, tout en place. Premiere version (declenchement sur la section entiere, 0,8 s) : jouee hors de l'ecran, invisible — remplacee.
- Ecarte pour la liste : les cartes de formules (trop hautes avec les nouveaux textes), « Voir plus » sur leur texte, la phrase de la carte d'accueil seule (trop courte), « Ronde 2 », `Trait-Boucles` (traits qui se croisent, brouillon), `Trait-Plume`, `Trait-Ruban`, « Fil » (traits grossiers avec des points).
- Titre du service lu brut (`wptexturize( post_title )`) : ni « Protege : » ni « Prive : » dans le h1. Photo de tete de la page d'un service en `loading="eager"` + `fetchpriority="high"`.
- Ecarte : archive du type (`archive-esw_service.php`, rien d'editable) ; FAQ et engagements en champs du service (communs a tous) ; accordeon natif d'Elementor ; une page Elementor par service (rien de commun, illisible par l'accueil).

## Fichiers et fonctions

- `src/Services/TypeService.php` — `enregistrer()`, `services( ids )`, `choix()` (options du widget de l'accueil), `lienPage()`, `regenererReecriture()`.
- `src/Services/Champs.php` — groupe `group_esw_service` ; `src/Support/ChampsAcf.php` — briques partagees.
- `src/Services/Service.php` — lecture d'un service (`depuis()`).
- `src/Services/Cartes.php` — cartes de l'accueil ; `src/Services/Blocs.php` — remarques, inclus.
- `src/Services/Page.php` (`titre()`, `offre()`, `formules()`, `durees()`), `single-esw_service.php`, `assets/css/components/service.css` — page d'un service ; `assets/js/components/service.js` (handle `esw-service`, enregistre par `WidgetsManager`) — animation des formules ; `src/Services/Gabarits.php` — ses assets (script seulement si formules).
- `src/Elementor/Widgets/ServicesListe.php` (`article()`, `formules()`, `actions()`), `ServicesRaccourcis.php`, `assets/css/components/services-liste.css` — liste et raccourcis ; `assets/js/components/services-liste.js` (`monterLarge()`, `monterEtroit()`, `angleDePassage()`, `lancer()`) — traits.
- `src/Elementor/Widgets/Engagements.php`, `assets/css/components/engagements.css`.
- `src/Elementor/Widgets/Faq.php`, `src/Support/Accordeon.php` (`rendre()`, `valides()`), `assets/css/components/faq.css`, `assets/js/components/faq.js`.
- `src/Support/BalisageFaq.php` (`ajouter()`), `src/Elementor/FaqBalisee.php` (widget `esw-faq` d'une page Elementor), `src/Services/Questions.php` (questions propres d'un service) — balisage FAQPage, detail dans la fiche [Referencement](../../general/features/seo-referencement.md).
- `src/Support/Anneau.php` — SVG de l'anneau, classes `{bloc}__anneau / __trait / __arc`.
- `src/AssetsManager.php` — template « Service — appel » lu pour les marqueurs sur la page d'un service.

## Points de vigilance

- Une **page enfant de « Services »** prendrait l'adresse d'un service du meme nom. Changer le slug du type : incrementer `VERSION_REECRITURE`, verifier `MSYS_NO_PATHCONV=1 node bin/wp-local.mjs rewrite list --match=/services/x/`.
- Le template d'appel est lie par son **titre** « Service — appel » : le renommer le retire sans erreur (ainsi que le bouton de l'en-tete).
- Les cles ACF derivent des noms : un nouveau champ de service doit garder le prefixe `esw_service_`, sinon il peut ecraser un champ de realisation.
- Le SELECT2 du widget de l'accueil liste les services au chargement de l'editeur (`TypeService::choix()`, 20 au plus).
- `Services\Gabarits` lit le service une premiere fois pour choisir ses feuilles, `Page` une seconde au rendu (metadonnees en cache).
- Contenu local pose par script jetable (`Document::save()`, `--user=1`), a refaire en preprod : services 113 a 116 (textes de la maquette, photos 15 / 21 / 7 / 20, photo mobile 18, types lies 6 / 8 / 10, 5 questions propres chacun, texte libre vide), page Services 119, textes de lien et lignes de prix des quatre services, `appel_texte` du widget (« Demander mon diagnostic »), template 117, photo d'en-tete 112 (« Croquis de maquette de site sur un carnet »), reglage `services` du widget de l'accueil.
- Questions propres : **les quatre services remplis** (5 questions chacun, Projet sur mesure le 2026-12-24) ; tous les textes libres sont vides, leur section ne s'affiche pas. **Projet sur mesure** (115) : 2 formules (« Fonction sur mesure », delai « Selon la fonction » provisoire, donc **aucune barre de duree** ; « Application web », 8 a 12 semaines) ; type lie « Application web » (10) sans projet publie, donc pas de section projets ; la mention de sa carte d'accueil dit encore « Sur diagnostic » alors que la page dit « Sur devis ». Suivi et maintenance n'a aucun type de projet lie (pas de section projets) et affiche « Forfait mensuel » en prix, seule exception a « Sur devis ».
- Les champs accroche, nom et delai des formules d'un service sont **partages avec la page Services** : les reecrire change aussi son bloc sur la page Services.
- Barres de duree : `durees()` lit le texte libre du delai (chiffres + « semaine(s) », aide du champ) ; un delai saisi autrement (« 1 mois », « une semaine ») ou des delais tous egaux : aucune barre, sans erreur. 4 formules : deux sur deux entre 900 et 1199 px (`--quatre`).
- Lien vers l'archive d'un type : `$type->count` compte aussi les projets proteges par mot de passe, que `Groupes::projets()` exclut ; le lien peut alors mener a une archive qui ne montre rien de plus (cas rare).
- Trait sous le titre : `pathLength` + `stroke-dasharray`, sans `vector-effect: non-scaling-stroke` (qui peut faire ignorer `pathLength` hors Chrome).
- **Suite prevue** : feuille d'anneau commune (`.esw-anneau`, `__trait`, `__arc`) emise par `Support\Anneau` ; aujourd'hui la geometrie de l'anneau est repetee dans `services.css` et `service.css` (seuls `inset` de la photo et rotation different), et Engagements dessine son propre anneau 56 × 56.
- Les ancres de la page Services sont les slugs nus (`#site-vitrine`) : un service nomme comme un identifiant de la page entrerait en collision (identifiants Elementor haches, risque faible).
- Le lien « Posez-la-moi directement » de la FAQ et l'appel de la liste pointent vers `/contact/` (page 125) ; les liens d'appel de la liste et du template « Service — appel » recoivent `?service=<slug>` (`Formulaires\LienService`), qui coche le service dans le formulaire (fiche [Page Contact](page-contact.md)).

## Tests

- Pas de test automatise. PHPCS, `node --check` sur `faq.js`. Pages `/`, `/services/`, `/services/{slug}/` 200 sans erreur PHP ; ecran d'edition d'un service (groupe « Details du service », valeurs relues par ACF) et liste d'admin, par requetes authentifiees ; cles ACF des realisations inchangees.
- Mesure le 2026-12-22, section Formules animee (render-inspector, 1440 / 390 tactile, defilement par pas de 200 px) : parties declenchees a l'ecran (73-78 % de la hauteur), colonnes decalees par lot a 1440, une par une a 390, etat final complet, mouvement reduit sans classe, Suivi et maintenance sans barre, pas de debordement ni d'erreur console au defilement.
- Mesure le 2026-11-30 (render-inspector, 1440 / 390 tactile ; detail dans le journal archive) : page Services (h1, pastilles, articles alternes, engagements sans debordement, FAQ une ouverte a la fois, ancres sous le header), page d'un service (en-tete deux colonnes, projets alternes, `#appel` a 170 px), accueil (4 cartes) ; `scrollWidth` = largeur partout.
- Mesure le 2026-12-23, liste (Chrome headless, 320 / 390 / 768 / 1024 / 1025 / 1280 / 1440 / 1920 / 2560) : pas de debordement, aucun trait sur un texte, trace progressif au defilement, recalcul quand la hauteur change, mouvement reduit complet. Non verifie : Firefox, Safari, vrai telephone, apercu dans l'editeur Elementor.
- Mesure le 2026-12-22 (render-inspector, 1440 / 1024 / 390) : h1 de la page Services sans veuve, pilules de 56 px (pleine largeur l'une sous l'autre a 390), « Vitrine + rendez‑vous » sans coupure.
- Non verifie : balisage FAQPage dans le validateur de resultats enrichis de Google (graphe lu en local seulement) ; console JS (non exposee par l'outil), Firefox et Safari, editeur Elementor (SELECT2 des services, apercu des widgets, relance de la FAQ par `element_ready`), lecteur d'ecran reel, vrai appareil tactile, page d'un service protegee par mot de passe, texte libre et questions propres remplis (aucun contenu saisi).

## Journal

> Entrees en ajout, la plus recente en premier. Au-dela de 250 lignes, de 15 ko ou de 10 entrees, le
> journal ancien s'archive dans `archives/<fiche>-journal.md` (voir `09-memoire.md`).

### 2026-12-24 — evolution (textes de Projet sur mesure)

Contenu seul, aucun code : accroche, titre et deux formules, ligne de prix, inclus, 5 questions du service 115 (`update_field`). L'ancienne formule unique « Exemples de besoins » melangeait deux besoins. Sans difficulte.

### 2026-12-23 — evolution (liste de la page Services avec traits)

Liste refaite d'apres `Trait-Paralleles` et `Trait-Mobile` ; deux champs par service (texte du lien, ligne de prix) ; `Blocs::formules()` supprimee.
**Difficulte** : la maquette n'etait dessinee qu'a 1280 px ; plus large, la courbe remontait entre deux services. **Solution** : proportions en vw et angle de sortie calcule selon l'ecran.
**Difficulte** : le texte `screen-reader-text` d'un lien fausse une mesure par `Range` sur le lien entier (faux contacts trait / texte). **Solution** : mesurer le noeud de texte visible.
Revue (code-reviewer, wordpress-reviewer) : aucun bloquant. Corrige : traits entiers le temps d'une image a chaque recalcul (peints tout de suite), liste masquee ou retiree par l'editeur (dessin vide, ecouteurs retires), `sizes` d'une photo en paysage, aide du champ Remarques. Ecarte : arreter le dessin hors ecran (aucune saccade mesuree), rapatrier `Blocs` dans `Page` (sans gain immediat), differer le recalcul (10 a 14 ms sur ordinateur).

Entrees anterieures : [archives/services-pages-journal.md](archives/services-pages-journal.md).
