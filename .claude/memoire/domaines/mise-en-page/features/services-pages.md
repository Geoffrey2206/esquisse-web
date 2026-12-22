# Pages Services (type de contenu, page Services, page d'un service)

**Domaine** : mise-en-page · **Creee** : 2026-11-30 · **Derniere intervention** : 2026-12-22

> Une fonctionnalite n'a **qu'une seule fiche** sur toute la vie du projet. Une nouvelle
> intervention sur le meme sujet enrichit celle-ci : la tete est reecrite, le journal recoit
> une entree. On ne cree jamais de seconde fiche.

## Objectif metier

Presenter les prestations d'Esquisse Web au-dela des cartes de l'accueil (fiche [Services de l'accueil](services-accueil.md)).
- **Page Services** (`/services/`, page Elementor 119, maquette « Services ») : en-tete (surtitre, titre, texte, raccourcis vers chaque service, photo), un article par service (photo ronde dans son anneau, mot-cle, nom, accroche, formules, remarques, ce qui est inclus, appel au diagnostic, lien vers la page du service), « Ce qui est compris » (engagements numerotes), questions frequentes.
- **Page d'un service** (`/services/{slug}/`) : **sans maquette**, dans la charte. En-tete (mot-cle, nom, accroche, bouton vers l'appel, photo dans son anneau), formules et inclus, texte libre, projets du type lie, questions propres, appel, autres services.
- La cliente saisit chaque service une fois (menu **Services**) ; il sert a l'accueil, a la page Services et a sa page.

## Decisions en vigueur

- **Type de contenu `esw_service`** (ADR 0005) : adresse `services`, `has_archive` false (la page Elementor garde `/services/`), `supports` titre, editeur, extrait, image, attributs, revisions. Titre = nom, extrait = texte de la carte de l'accueil, image mise en avant = photo, « Ordre » = rang (`TypeService::services()` : `menu_order` puis titre, ou les identifiants donnes, dans leur ordre ; publies, sans mot de passe, `PLAFOND` 20). Regles regenerees une fois par `VERSION_REECRITURE` (1).
- **Champs ACF declares en PHP** (`Services\Champs`), tous prefixes `esw_service_` : les cles ACF derivent des noms et doivent rester distinctes de celles des realisations. Six onglets : carte de l'accueil (mot-cle, mention, photo mobile, cadrage x / y / taille), presentation (accroche), formules (4 groupes nom / prix / texte / delai + remarques une par ligne), inclus (intitule, vide = « Inclus », liste une par ligne), questions (5 groupes question / reponse), realisations (champ taxonomie : type de projet lie, `save_terms` 0). Lus par `get_post_meta()` dans `Service::depuis()`.
- **Briques ACF partagees** : trait `Support\ChampsAcf` (onglet, message, texte, zoneTexte, titreTexte, groupe), extrait de `Realisations\Champs` **sans changer ses cles** (verifie : `field_esw_etape_1_texte` toujours la).
- **Page Services en Elementor** (mise en page de la page Realisations, 99) : en-tete en widgets natifs (marqueur `esw-entete-section`) + widget **Raccourcis des services** (`esw-services-raccourcis`, une pastille par service vers son ancre, masques sous 768 px) + image ; widget **Liste des services** (`esw-services-liste`) ; carte sauge en conteneur natif avec widget **Engagements** (`esw-engagements`, repeteur titre / texte, numero dans un anneau de 56 px dont l'arc tourne de 72° d'un item au suivant, defilement horizontal focusable) ; deux colonnes avec widget **Questions frequentes** (`esw-faq`, repeteur question / reponse).
- **Article de la liste** : identifiant = slug du service (`#site-vitrine`, cible des raccourcis, `scroll-margin-top` header + 32) ; alternance photo gauche / droite par `nth-child(even)` ; arc de depart -30 / 60 / 150 / 240deg, +60deg au survol ou au focus dans l'article, photo x1,06. Appel et lien en reglages du widget (« Demander mon diagnostic gratuit » vers `/contact/`, « Le service en detail », nom du service ajoute en texte masque). Formule : `h3` sous le `h2` du service. **Appel et lien en deux pilules de 56 px** (choix de l'utilisateur, 2026-12-22, option B de l'artefact « Page Services — liens sous chaque service ») : appel teal plein texte creme (survol orange + encre), lien vers le service en contour teal 1,5 px (survol fond sauge, blanc sur mobile) ; ecartes : lien discret, bouton signature a pastille. Sous 768 px : article en carte sauge, photo 16/10 sans anneau, formules blanches, les deux pilules pleine largeur l'une sous l'autre.
- **Blocs communs** liste / page du service : `Services\Blocs` (formules, remarques, inclus), classes du composant passees en parametre (`{bloc}__formule`).
- **h1 de la page Services** (reglage du widget titre de la page 119, en base) a `clamp(40px, 4.4vw, 60px)` / 1,04 comme Realisations, `&nbsp;` avant « suivi. » (veuve aux trois largeurs a 70 px) ; nom de formule « Vitrine + rendez‑vous » avec trait d'union insecable U+2011 (coupait « rendez- / vous »).
- **FAQ partagee** : `Support\Accordeon::rendre( questions, prefixe, balise )` pour le widget et la page du service (handles `esw-faq`) ; `<button aria-expanded aria-controls>` dans un titre, panneau `role="region"` nomme par sa question jusqu'a 6 reponses (au-dela, plus de region : trop de reperes). Rendu ouvert par le serveur ; `faq.js` ferme tout puis n'ouvre qu'une reponse a la fois ; ferme = `grid-template-rows: 0fr` + `visibility: hidden`. Cercle sauge pale, rempli de teal ouvert, signe + / −. Relance dans l'editeur par `frontend/element_ready/esw-faq.default`. L'accordeon natif (`<details>`, icones de police) est ecarte : ni le cercle qui se remplit, ni le meme balisage que la page du service.
- **Page d'un service** : `single-esw_service.php` → `Services\Page::rendre()` ; mot de passe verifie dans le gabarit. Sections rendues seulement si elles ont du contenu. Projets du type lie : `Groupes::projets( type, 1 )` (favori + 1) en rangees `Liste::rangee( …, 'h3' )` et lien vers l'archive du type. Appel = template Elementor **« Service — appel »** (117, copie de « Realisation — appel »), enroule avec `id="appel"` (`ElementorTemplate::wrapped()` accepte un identifiant) ; le bouton de l'en-tete n'est rendu que si l'appel l'est. Autres services : cartes de l'accueil (`Cartes::rendre()`). Assets par `Services\Gabarits` : feuilles Liste et FAQ seulement si la page a un type lie ou des questions.
- **Libelles des sections de la page d'un service dans le code** (traduisibles, non editables) : « Formules / Selon votre besoin, pas plus. », « Realisations / Des projets de ce type. », « Questions frequentes / Avant de se lancer. », « Services / Les autres services. », « Tous les services », « Demander mon diagnostic gratuit ».
- Titre du service lu brut (`wptexturize( post_title )`) : ni « Protege : » ni « Prive : » dans le h1. Photo de tete de la page d'un service en `loading="eager"` + `fetchpriority="high"`.
- Ecarte : archive du type (`archive-esw_service.php`, rien d'editable) ; FAQ et engagements en champs du service (communs a tous) ; accordeon natif d'Elementor ; une page Elementor par service (rien de commun, illisible par l'accueil).

## Fichiers et fonctions

- `src/Services/TypeService.php` — `enregistrer()`, `services( ids )`, `choix()` (options du widget de l'accueil), `lienPage()`, `regenererReecriture()`.
- `src/Services/Champs.php` — groupe `group_esw_service` ; `src/Support/ChampsAcf.php` — briques partagees.
- `src/Services/Service.php` — lecture d'un service (`depuis()`).
- `src/Services/Cartes.php` — cartes de l'accueil ; `src/Services/Blocs.php` — formules, remarques, inclus.
- `src/Services/Page.php`, `single-esw_service.php`, `assets/css/components/service.css` — page d'un service ; `src/Services/Gabarits.php` — ses assets.
- `src/Elementor/Widgets/ServicesListe.php`, `ServicesRaccourcis.php`, `assets/css/components/services-liste.css` — liste et raccourcis.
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
- Contenu local pose par script jetable (`Document::save()`, `--user=1`), a refaire en preprod : services 113 a 116 (textes de la maquette, photos 15 / 21 / 7 / 20, photo mobile 18, types lies 6 / 8 / 10, aucune question propre, texte libre vide), page Services 119, template 117, photo d'en-tete 112 (« Croquis de maquette de site sur un carnet »), reglage `services` du widget de l'accueil.
- Les questions propres et le texte libre des services sont **vides** : aucun contenu invente ; les sections correspondantes ne s'affichent pas tant que la cliente ne les remplit pas.
- **Suite prevue** : feuille d'anneau commune (`.esw-anneau`, `__trait`, `__arc`) emise par `Support\Anneau` ; aujourd'hui la geometrie de l'anneau est repetee dans `services.css`, `services-liste.css` et `service.css` (seuls `inset` de la photo et rotation different), et Engagements dessine son propre anneau 56 × 56.
- Les ancres de la page Services sont les slugs nus (`#site-vitrine`) : un service nomme comme un identifiant de la page entrerait en collision (identifiants Elementor haches, risque faible).
- Le lien « Posez-la-moi directement » de la FAQ et l'appel de la liste pointent vers `/contact/` (page 125) ; les liens d'appel de la liste et du template « Service — appel » recoivent `?service=<slug>` (`Formulaires\LienService`), qui coche le service dans le formulaire (fiche [Page Contact](page-contact.md)).

## Tests

- Pas de test automatise. PHPCS, `node --check` sur `faq.js`. Pages `/`, `/services/`, `/services/{slug}/` 200 sans erreur PHP ; ecran d'edition d'un service (groupe « Details du service », valeurs relues par ACF) et liste d'admin, par requetes authentifiees ; cles ACF des realisations inchangees.
- Mesure le 2026-11-30 en Chrome headless (agent render-inspector), 1440 × 900 et 390 × 844 tactile, apres defilement complet. **Page Services** : h1 70 px ; 4 pastilles ; articles alternes (visuel 440 × 440 a x148 / x852), photo inset 8 %, h2 52, formules en 3 colonnes fond rgb(244, 246, 239), inclus en 2 colonnes ; survol : arc -30 → 30deg, image 1 → 1,06 ; engagements 5 sur une ligne sans debordement (1016 / 1016, item 181) ; FAQ : 5 fermees au chargement, une seule ouverte, signe rempli teal ; raccourci → cible a 170 px du haut (sous le header de 69). A 390 : `scrollWidth` 390, pastilles masquees, article en carte sauge rayon 28, visuel 326 × 204 (1,6), anneau masque, formules blanches, appel teal pleine largeur, engagements defilants (item 170). **Page d'un service** : en-tete en deux colonnes, h1 70, visuel 460 × 460 ; formules 3 colonnes, inclus 4 ; 2 rangees de projets alternees, anneaux traces ; `#appel` atteint a 170 px du haut ; 3 autres services ; ecarts de 140 px entre sections ; a 390 : `scrollWidth` 390, h1 40, cercle des autres services centre sur x = 0. **Accueil** : 4 cartes dans l'ordre vitrine, boutique, suivi, sur mesure, photos chargees, photo mobile servie a 390. Aucune requete en echec.
- Mesure le 2026-12-22 (render-inspector, 1440 / 1024 / 390 tactile) : h1 60 / 45 / 40 px, 3 / 2 / 3 lignes, « suivi. » jamais seul ; pilules a 1440 sur une ligne, 56 px, ecart 16, appel #066057 texte creme (survol #E1814C + encre), lien contour teal (survol #F4F6EF, blanc a 390) ; a 390 pleine largeur (310) l'une sous l'autre, l'appel passe sur 2 lignes (81 px contre 56, accepte). Bordure rendue 1 px a DPR 1 (arrondi de Chrome, CSS a 1,5). « Vitrine + / rendez‑vous » sur 2 lignes a 1440 sans coupure du mot, 1 ligne a 1024 et 390, glyphe U+2011 servi par EB Garamond.
- Non verifie : balisage FAQPage dans le validateur de resultats enrichis de Google (graphe lu en local seulement) ; console JS (non exposee par l'outil), Firefox et Safari, editeur Elementor (SELECT2 des services, apercu des widgets, relance de la FAQ par `element_ready`), lecteur d'ecran reel, vrai appareil tactile, page d'un service protegee par mot de passe, texte libre et questions propres remplis (aucun contenu saisi).

## Journal

> Entrees en ajout, la plus recente en premier. Au-dela de 250 lignes, de 15 ko ou de 10 entrees, le
> journal ancien s'archive dans `archives/<fiche>-journal.md` (voir `09-memoire.md`).

### 2026-12-22 — evolution (textes, pilules, FAQPage)

Textes de la page Services et des quatre services valides dans Notion et reportes (fiche [Referencement](../../general/features/seo-referencement.md)) ; FAQ de la page a 8 questions. Appel et lien de chaque article en deux pilules (option B de l'artefact, choisie par l'utilisateur) ; h1 ramene a 60 px. Balisage FAQPage commun (`Support\BalisageFaq`) : page projet, page d'un service, page Elementor portant `esw-faq`.
**Difficulte** : « suivi. » seul en derniere ligne du h1 et « rendez- / vous » coupe dans le nom de formule. **Solution** : `&nbsp;` avant « suivi. » et trait d'union insecable U+2011, verifies a trois largeurs (glyphe servi par EB Garamond, pas de police de repli).
**Difficulte** : le graphe Yoast se construit dans le `<head>`, avant le rendu du widget FAQ, souvent servi du cache d'Elementor. **Solution** : lire les questions dans les donnees du document (questions par defaut du widget si le repeteur n'a jamais ete touche), apres un test de presence sur la meta brute.

Revue (code-reviewer, wordpress-reviewer) : aucun bloquant. Corrige : texte balise aligne sur le texte affiche (meme filtre de reponse, question decodee sans balise, ce qui ferme aussi le risque d'un `</script>` dans le JSON-LD) ; `FaqBalisee` en priorite 20 (repli explicite) et sortie avant decodage si `"esw-faq"` est absent de `_elementor_data` ; `post_password_required( $id )`. Ecarte : jeton pour la hauteur de 56 px des pilules (une seule valeur, deja presente dans le fichier) ; transient du resultat (le test sur la meta en cache suffit) ; lecture des templates et widgets globaux (pas d'usage prevu, limite ecrite dans la docblock). A 390, l'appel passe sur deux lignes (81 px contre 56 pour le lien) : accepte.

### 2026-11-30 — creation

Type de contenu et champs, quatre services de la maquette, page Services (119) en Elementor avec quatre widgets maison, page d'un service, template d'appel, widget de l'accueil rebranche (fiche Services de l'accueil).

**Difficulte** : aucune maquette pour la page d'un service, et trois lecteurs pour une seule saisie (accueil, liste, page) aux mises en page differentes.
**Solution** : un objet `Service` lu une fois ; des rendus partages par composant (`Cartes`, `Blocs`, `Support\Accordeon`, `Support\Anneau`) ; la page d'un service compose ces blocs plutot qu'une mise en page nouvelle.

**Difficulte** (mesure) : a 390, la photo de chaque article de la liste avait 0 px de haut ; a 1440, les engagements debordaient de 46 px de la carte (memes valeurs que la maquette).
**Solution** : `flex-wrap: nowrap` et `width: 100%` sur l'article et son visuel (l'`aspect-ratio` ne donne pas de hauteur dans un flex en colonne a plusieurs lignes) ; colonnes d'engagements a 170 px minimum.

Revue (code-reviewer, wordpress-reviewer) : aucun bloquant. Corrige : `role="region"` limite a 6 reponses ; `Support\Faq` renomme `Support\Accordeon` (alias evite) ; parametre de balise mort de `Cartes::rendre()` retire ; `PLAFOND` prive ; `Groupes::projets()` borne a `AUTRES` et variable non reutilisee ; texte libre teste sur le contenu brut (image seule) ; titre sans prefixe « Protege : » ; assets ignores sur une page protegee, feuilles Liste seulement si le type lie existe ; `choix()` sans compte ni caches inutiles ; photo de tete `eager` + `fetchpriority` ; marges du texte libre en px. Ecarte : rendu ferme cote serveur de la FAQ (listes sous la ligne de flottaison, meme modele que l'accordeon de la page projet) ; style de focus de la zone defilante (deja couvert par `[tabindex]:focus-visible` de `global.css`) ; ancres prefixees (adresses lisibles) ; helper de section dans `Page` (confort). Reporte : feuille d'anneau commune (voir Points de vigilance).
