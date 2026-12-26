# Domaine : mise-en-page

En-tete, pied de page et sections de l'accueil : ce que le visiteur voit autour et en tete des pages. Tout passe par des widgets Elementor maison (ADR 0001) ou des templates Elementor rendus par le theme ; le contenu reste editable dans Elementor.

## Perimetre

Templates « Header » et « Footer », widgets maison et leurs traits partages, hero, services et sections de l'accueil (methode, realisations, avis, a propos), en-tete de section et apparition au defilement partages ; pages Realisations, Services, Contact et Blog, pages legales, et les types de contenu qui les nourrissent. La charte (kit, jetons, police) reste dans `general`.

## Fichiers

- `src/SiteHeader.php` — rend le template « Header » sur `wp_body_open` dans `<header class="esw-header">`, lien d'evitement
- `src/SiteFooter.php` — rend le template « Footer » ; reglage « Masquer l'appel », shortcodes `[esw_credit]`, `[esw_annee]` ; filtre `esw_footer_sans_appel` (page rendue par le theme qui porte son propre appel)
- `src/Support/ElementorTemplate.php` — template par titre, rendu enroule, feuilles mises en file des le `<head>`
- `src/Elementor/WidgetsManager.php` — categorie et enregistrement des widgets maison, `wp_register_*` de leurs assets
- `src/Elementor/Widgets/Navigation.php` — widget « Navigation du site » : logo, menu WordPress, bouton, menu mobile `<dialog>`
- `src/Elementor/Widgets/ListeLiens.php`, `BoutonAppel.php`, `Logo.php` — widgets du pied de page
- `src/Elementor/Widgets/Hero.php` — widget « Hero de l'accueil » : photos, accroche, titre en mots, texte, bouton
- `src/Elementor/Widgets/CibleLien.php` — trait : `target` / `rel` d'un controle URL
- `src/Elementor/Widgets/MenuWordPress.php`, `LogoTheme.php` — traits : menu en liste, balise du logo (`fetchpriority="auto"`)
- `src/Elementor/Widgets/PiluleAppel.php` — trait : balisage du bouton d'appel, partage par Bouton d'appel et Hero
- `assets/css/components/header.css` — etats du header : collage, transparent sur le hero, barre fixe
- `assets/css/components/navigation.css`, `assets/js/components/navigation.js` — barre, menu mobile, barre fixe au defilement
- `assets/css/components/footer.css` — carte teal du pied de page (classes `esw-pied*` du template), focus creme
- `assets/css/components/bouton-appel.css`, `assets/js/components/bouton-appel.js` — pilule d'appel, mesures `--esw-appel-*`, signe
- `assets/css/components/whatsapp.css` — bouton flottant de l'extension « Social Chat » (`wp-whatsapp-chat`), charge seulement si elle est active : cible de 48 px, survol, anneau de focus (l'extension le supprime), icone seule en mobile et sur Contact. Numero, texte et couleurs : options `qlwapp_*` en base, a reporter en preprod
- `assets/css/components/liste-liens.css`, `logo.css` — feuilles des widgets Liste de liens et Logo
- `assets/css/components/hero.css`, `assets/js/components/hero.js` — intro animee (`--esw-hero-t`), geometrie du cadre trace
- `src/Elementor/Widgets/Services.php`, `assets/css/components/services.css` — widget « Services de l'accueil » : cartes a photo ronde, arc au survol, cadrage mobile par carte
- `assets/css/components/entete-section.css` — en-tete de section en widgets natifs (marqueur `esw-entete-section`) : trait du surtitre `esw-surtitre`, `<em>` du titre
- `assets/js/components/apparition.js` — apparition au defilement de toute classe `esw-apparition` (`data-esw-delai`)
- `src/Elementor/Widgets/Methode.php`, `assets/css/components/methode.css`, `assets/js/components/methode.js` — widget « Methode de l'accueil » : etapes en `<ol>`, scene collante, roue qui tourne par etape ; le script ne pose que `--esw-methode-pos` et `est-active`
- `src/Realisations/TypeRealisation.php`, `Champs.php`, `Realisation.php` — type de contenu `esw_realisation` et taxonomies, groupe ACF declare en PHP, lecture d'un projet par `get_post_meta()` (ADR 0003)
- `src/Elementor/Widgets/Realisations.php`, `assets/css/components/realisations.css`, `assets/js/components/realisations.js` — widget « Realisations de l'accueil » : ruban en boucle (WAAPI, copies `aria-hidden`), pastille ouverte en carte par `--esw-realisations-o`, pause ; 1 ou 2 projets en cartes fixes, 0 : section masquee
- `src/Elementor/Widgets/Avis.php`, `assets/css/components/avis.css`, `assets/js/components/avis.js` — widget « Avis de l'accueil » : note Google saisie, carrousel de citations (pause, fleches, balayage), liens vers la fiche ; efface en `display: contents` dans la grille du conteneur `esw-avis` ; sans avis valide, marqueur `esw-avis-absents` : section masquee (ADR 0009)
- `src/Elementor/Widgets/APropos.php`, `assets/css/components/apropos.css`, `assets/js/components/apropos.js` — widget « A propos de l'accueil » : portrait revele au defilement (scene collante, `--esw-apropos-p` / `-t`), plein ecran sur mobile, disque centre sur le point visible
- `src/Realisations/Favori.php`, `MenusParType.php`, `assets/js/admin/favori.js` — admin : colonne « Favori » (meta de terme `esw_favori`, AJAX), un sous-menu par type de projet
- `src/Realisations/Liste.php`, `Groupes.php`, `src/Elementor/Widgets/RealisationsGroupes.php` — page Realisations : compteur, un carrousel par type en damier (decor fixe des anneaux), rangees partagees avec l'archive
- `assets/css/components/realisations-liste.css`, `assets/js/components/realisations-liste.js` — rangees, groupes, carrousel, trace des anneaux
- `taxonomy-esw_type_realisation.php` — archive d'un type `/realisations/categorie/{type}/`, en-tete depuis le terme
- `single-esw_realisation.php`, `src/Realisations/Page.php`, `Fiche.php`, `assets/css/components/realisation.css`, `assets/js/components/realisation.js` — page projet
- `src/Realisations/Visionneuse.php`, `assets/css/components/visionneuse.css`, `assets/js/components/visionneuse.js` — capture de la galerie en plein ecran, agrandie d'un appui
- `src/Realisations/AvantApres.php` — avant / apres a poignee de la page projet (curseur range + pointeur) ; `src/Realisations/Questions.php` — FAQ du projet et balisage FAQPage (filtre Yoast `wpseo_schema_webpage`)
- `src/Realisations/Gabarits.php` — assets des gabarits archive et page projet (pas de Theme Builder)
- `src/AssetsManager.php` — marqueurs de section (`SECTIONS`, `SCRIPTS`) : feuille ou script charge si la classe est dans la page ; lit aussi les templates d'appel des pages projet et service
- `src/Services/TypeService.php`, `Champs.php`, `Service.php` — type de contenu `esw_service`, groupe ACF declare en PHP (prefixe `esw_service_`), lecture d'un service (ADR 0005)
- `src/Services/Cartes.php`, `Blocs.php` — cartes de l'accueil (aussi « autres services »), remarques / inclus de la page d'un service
- `src/Elementor/Widgets/ServicesListe.php`, `ServicesRaccourcis.php`, `assets/css/components/services-liste.css`, `assets/js/components/services-liste.js` — page Services : un article par service, traits traces entre les photos au defilement, pastilles vers les ancres
- `src/Elementor/Widgets/Engagements.php`, `assets/css/components/engagements.css` — engagements numerotes en anneaux, defilement horizontal
- `src/Elementor/Widgets/Faq.php`, `src/Support/Accordeon.php`, `assets/css/components/faq.css`, `assets/js/components/faq.js` — questions frequentes en accordeon (widget et page d'un service) ; `$balises` ouvre les reponses a un lien (FAQ des projets seulement)
- `single-esw_service.php`, `src/Services/Page.php`, `Gabarits.php`, `assets/css/components/service.css` — page d'un service (sans maquette), ses assets
- `assets/js/components/service.js` — animation de la section Formules d'un service (`.est-anime`, `.est-joue` par partie)
- `src/Support/ChampsAcf.php`, `Anneau.php`, `Fleche.php` — briques des groupes ACF, SVG de l'anneau de la charte, SVG des fleches (jamais de « → » en texte)
- `src/Support/BalisageFaq.php`, `src/Elementor/FaqBalisee.php`, `src/Services/Questions.php` — balisage FAQPage (filtre Yoast `wpseo_schema_webpage`) : questions affichees par `Accordeon::valides()`, widget `esw-faq` d'une page Elementor (donnees du document), questions propres d'un service ; la page projet passe par le meme helper
- `src/Elementor/Widgets/ContactFormulaire.php`, `assets/css/components/contact-formulaire.css`, `assets/js/components/contact-formulaire.js` — widget « Formulaire de contact » : formulaire CF7 dans le cercle (carte sous 1025), anneaux traces, liste des services deroulante, remerciement apres `wpcf7mailsent` (ADR 0006)
- `src/Formulaires/ChoixServices.php`, `LienService.php`, `BoutonEnvoi.php` — cases CF7 `data:esw_services` remplies et cochees par `?service=`, liens d'appel vers Contact, balise `[esw_envoi]` en pilule
- `src/Formulaires/BalisageManuel.php`, `AntiSpam.php`, `assets/css/components/anti-spam.css` — bibliotheque : autop coupe sur `esw-form`, pot de miel
- `src/Support/Pilule.php` — interieur de la pilule d'appel (lien des widgets, bouton d'envoi)
- `src/Formulaires/MailHtml.php`, `src/Formulaires/gabarits-mail/` — courriel de notification en HTML, active par `esw_mail: cercle` dans le formulaire
- `assets/css/components/contact.css` — section Contact (marqueur `esw-contact`) : coupe au bord, colonne devant les anneaux, photo, pastille
- `home.php`, `category.php`, `search.php`, `src/Blog/Archive.php`, `Requetes.php` — listes du blog : en-tete (template « Blog — en-tete »), « A la une », themes et recherche cote serveur, grille, pages ; `pre_get_posts` (9 par page, « A la une » hors grille)
- `single.php`, `src/Blog/Page.php`, `Sommaire.php` — page d'un article : corps Elementor encadre par le theme, ancres et sommaire des `h2`, partage, appel (template « Article — appel »), « Ecrit par », articles lies (ADR 0007)
- `src/Blog/Article.php`, `Themes.php`, `Cartes.php`, `FilAriane.php`, `Champs.php`, `Gabarits.php` — lecture d'un article (temps de lecture), categories par rang, cartes, fil d'Ariane, ACF (rang du theme, photo de l'auteur), assets
- `assets/css/components/blog.css`, `article.css`, `assets/js/components/article.js` — listes et cartes ; page d'un article, progression, sommaire actif et replie
- `assets/js/components/blog.js` — barre du blog : loupe qui deplie le champ, fermeture du menu des themes
- `src/Elementor/Widgets/Encadre.php`, `assets/css/components/encadre.css` — widget « Encadre « A retenir » » des articles
- `src/Support/ImagePrioritaire.php` — vide le tampon de l'optimiseur d'images d'Elementor, photo de tete prioritaire sans attribut double
- `assets/css/components/texte-legal.css` — texte des pages legales (marqueur `esw-texte-legal`) : typographie de lecture, `h2` saisis dans l'editeur, tableau, repere `mark` « A completer »
- `404.php`, `src/Introuvable.php`, `src/Elementor/Widgets/PageIntrouvable.php`, `assets/css/components/page-introuvable.css` — page 404 : template « Page 404 », trait orange, repli sans template ; filtre `esw_header_sur_hero`

## Points d'entree

- Aucun script : les templates et la page Accueil se modifient dans Elementor.
- Projets du ruban : menu **Realisations** du tableau de bord (attribut « Ordre » = rang) ; le widget n'en regle que le nombre.
- Services : menu **Services** du tableau de bord (textes, formules, inclus, questions, photo et cadrage mobile ; « Ordre » = rang sur la page Services) ; cartes de l'accueil : selection et ordre dans le widget « Services de l'accueil ».
- Page Realisations : favori par type (colonne « Favori », sous-menus par type), ordre des groupes (champ « Rang » du type), textes des archives (nom et description du type).
- A propos : widget « A propos de l'accueil » de la section `#apropos` (textes, citation, photo, point visible = hauteur du visage).
- Avis : widget « Avis de l'accueil » de la section `#avis` (repeteur, note Google, adresses de la fiche) ; la section n'apparait sur le site qu'avec un avis complet (citation, nom, note).
- Contact : champs, courriels et messages dans le menu **Contact** (formulaire 72) ; habillage et remerciement dans le widget « Formulaire de contact » de la page Contact (125).
- Blog : articles ecrits dans Elementor (corps seul) ; theme, extrait (chapo), image et « Mettre en avant » (= « A la une ») dans l'ecran d'edition WordPress ; rang des pastilles dans Articles > Categories ; photo et biographie de l'auteur dans le Profil ; en-tete de la page Blog et appel sous les articles dans les templates « Blog — en-tete » (144) et « Article — appel » (146).
- Pages legales : un widget Editeur de texte par section dans le conteneur `esw-texte-legal` des pages 148 (mentions legales), 3 (confidentialite) et 155 (CGV) ; les CGV se reportent a la main depuis le document de reference (skill `esquisse-web-devis`).
- **Pas de surtitre par defaut** (2026-12-24, regle du kit `16-ux-ui.md`, choix de l'utilisateur) : ceux qui repetaient le menu ou le titre sont retires. Gardes parce qu'ils disent quelque chose : « Avis Google » (source), « Questions frequentes » au-dessus de « Avant de se lancer. », « Formules » et mot-cle des pages de service, reperes de la page projet, « Client » / type d'un projet, « Ecrit par », « A retenir ». Le h1 de l'accueil a l'air d'un surtitre : ne pas le retirer.
- Nouvelle section de l'accueil : en-tete = conteneur `esw-entete-section` (titre), bloc a faire apparaitre = classe `esw-apparition`.

## Fiches

- [En-tete et menu mobile](features/en-tete-navigation.md) — widget Navigation, menu `<dialog>`, header transparent sur le hero, logo compact v3
- [Pied de page](features/pied-de-page.md) — template Footer natif, widgets Liste de liens, Bouton d'appel et Logo, reglage « Masquer l'appel »
- [Hero de l'accueil](features/hero-accueil.md) — widget Hero, accroche en h1 (SEO), ligne de presentation et mention sous le bouton, intro animee en une propriete `@property`, cadre trace, page Accueil, priorite de la photo
- [Services de l'accueil](features/services-accueil.md) — widget Services, en-tete de section par marqueur, apparition au defilement partagee, cadrage mobile par carte
- [Methode de l'accueil](features/methode-accueil.md) — widget Methode, scene collante, roue et titres pilotes par une seule propriete CSS, geometrie en `cqw`
- [Realisations de l'accueil](features/realisations-accueil.md) — type de contenu et champs ACF, widget Realisations, ruban en boucle, focus clavier ramene dans la fenetre, bouton pause ; photos rondes floues (`sizes`, `PhotoRognee`)
- [Pages Realisations](features/realisations-pages.md) — page par type en carrousels (favori, decor fixe), archives par type, page projet (avant / apres, FAQ balisee), compteur masque sous 3, sous-menus et colonne « Favori »
- [Pages Services](features/services-pages.md) — type de contenu `esw_service`, page Services en widgets (liste, raccourcis, engagements, FAQ), page d'un service sans maquette, template « Service — appel »
- [Page Contact](features/page-contact.md) — formulaire CF7 dans un cercle, services coches depuis les liens d'appel, bouton en pilule, remerciement au prenom, pot de miel
- [Pages Blog](features/blog-pages.md) — page Blog, archives par theme, recherche, page d'un article ecrit dans Elementor (sommaire, progression, partage), widget Encadre, priorite des images face a l'optimiseur d'Elementor
- [Pages legales](features/pages-legales.md) — mentions legales, politique de confidentialite, CGV en Elementor, feuille par marqueur, pas de bandeau cookies (ADR 0008, 0010), case de refus Matomo, reste a faire avant mise en ligne (HTTPS, activation de Matomo)
- [Avis de l'accueil](features/avis-accueil.md) — widget Avis en `display: contents` dans la grille du conteneur, note Google saisie, carrousel, section masquee sans avis (ADR 0009)
- [A propos de l'accueil](features/apropos-accueil.md) — widget A propos, portrait revele au defilement, scene collante, plein ecran voile sur mobile, disque centre sur le visage
- [Responsive mobile](features/responsive-mobile.md) — air en haut des pages (`--esw-haut-page`), pied de page en 2 x 2, bouton sans survol au doigt, galerie en defilement natif, barre du blog
- [Page 404](features/page-404.md) — template « Page 404 », widget Page introuvable, « 404 » en un seul trait, en-tete transparent par filtre

## Pieges connus

- Header et footer sont lies a leur template par son **titre** (`Header`, `Footer`) : le renommer dans Elementor les retire, sans erreur.
- Le pied de page depend des classes `esw-pied`, `esw-pied__appel`, `esw-pied__grille`, `esw-pied__contact` posees dans le template : les renommer retire decor, masquage ou style, sans erreur.
- Cles a utiliser en ecrivant un template par programme : typographie de Liste de liens `typographie_*`, bordure des Icones sociales `image_border_*`, lignes de grille en `custom` `auto` (le defaut `repeat(2, 1fr)` cree une rangee vide).
- Un widget mis en cache (`is_dynamic_content()` a `false`) garde ses dependances d'alors : apres ajout d'un `get_script_depends()`, purger `_elementor_element_cache` du template ou de la page.
- L'optimiseur d'images d'Elementor donne `fetchpriority=high` au premier `<img>` de plus de 50 000 px² (meme masque) et le double s'il est deja pose : `fetchpriority="auto"` sur ce qui ne doit pas l'avoir, rien sur l'image visee.
- Une animation coupee par `animation: none` sous condition (`:has()`, `:focus-within`) **repart de zero** quand la condition tombe : passer par une classe a sens unique.
- Elementor met la **page entiere** en cache (`_elementor_element_cache`, 24 h) ; seuls les widgets dynamiques sont rendus a chaque vue : un filtre `elementor/frontend/container/should_render` y reste fige. Masquer une section selon le contenu = marqueur rendu par un widget dynamique + `:has()`.
- Un widget mis en cache rend aussi l'ancien HTML apres une modification de son `render()` : purger `_elementor_element_cache` de la page avant de mesurer.
- `esw-apparition` laisse hors ecran a `opacity: 0` ce qui n'a pas defile : une mesure headless sans defilement reel lit des elements invisibles.
- WordPress ne pose pas `loading="lazy"` sur les premieres images du contenu, meme sous un hero plein ecran : le forcer dans un widget sous la ligne de flottaison.
- Elementor impose `.elementor img { height: auto; max-width: 100% }` et le kit `.elementor-kit-N h1…h6` (typographie, couleur) : une classe seule perd contre eux, il en faut deux (photo `object-fit` ecrasee, titre a la taille du kit).
- Le kit pose `.elementor-kit-N a:hover { color: secondary }` (0,2,1) : dans une carte entiere en `<a>`, tout texte qui herite sa couleur du lien passe en sauge au survol (illisible sur le teal des realisations). Poser la couleur sur les enfants du lien, jamais sur le lien seul.
- `position: sticky` casse sous un ancetre en `overflow: hidden / auto`, `transform`, `filter` ou `contain` : garder le conteneur Elementor de la section sans debordement masque (`clip` est sans effet).
- Un element `opacity: 0` decale (`translate`) reste dans le debordement : sous 768 px, la marge d'une section ne contient plus 24 px de decalage. Couper au bord de la section (`overflow-x: clip`), pas du composant.
- Adresses sous `/realisations/` : la taxonomie `esw_type_realisation` doit etre enregistree **avant** le type de contenu, sinon la regle des fichiers joints des projets capte `/realisations/categorie/{type}/`. Tester avec `MSYS_NO_PATHCONV=1 node bin/wp-local.mjs rewrite list --match=/…/` (Git Bash convertit le chemin).
- Capture headless d'un element hors fenetre (`mesure-rendu.mjs --section` ou `--pleine-page`) : des images absolues (comparaison avant / apres) sortent vides alors qu'elles sont chargees. Amener l'element dans la fenetre (`scrollTo`) et capturer la fenetre. `--pleine-page` laisse aussi `esw-apparition` a `opacity: 0` hors du defilement.
- Capturer un ancien site sur la Wayback Machine : mode `if_` (`/web/<horodatage>if_/<url>`), page archivee sans la barre ; chargement souvent > 30 s, au-dela du delai de `mesure-rendu.mjs`.
- Conteneur Elementor en ligne avec retour a la ligne (`wrap`) : un enfant en largeur `auto` prend la largeur de son texte, et un texte allonge pousse le voisin a la ligne. Base en % + taille flex « Agrandir » (appel du pied de page).
- Les textes du hero ne sont pas en base : ce sont les `default` du widget. Changer un defaut change l'accueil.
- `elementor_library` n'a pas de corbeille : `wp post delete` exige `--force`, suppression definitive.
- Un enfant a `aspect-ratio` dans un flex **en colonne et `flex-wrap: wrap`** n'a pas de hauteur (largeur etiree non definie hors conteneur d'une ligne) : mesure 326 × 0. `flex-wrap: nowrap` et `width: 100%` explicite.
- Cles ACF derivees des noms : un champ d'un nouveau type de contenu garde son prefixe (`esw_service_`), sinon il partage la cle d'un champ de realisation.
- Le projet n'a pas d'analyse JS : `node --check` sur chaque script modifie (une IIFE mal fermee a deja ete livree).
- Un widget dans un conteneur **boxed** est enfant de `.e-con-inner`, pas de `.e-con` : viser `:is( .e-con, .e-con-inner ) > .elementor-widget…`, sinon la regle ne s'applique pas, sans erreur.
- PHPCS ne detecte pas une classe introuvable (`use` manquant) : apres une modification PHP, verifier les pages en HTTP. Python sous Windows reecrit en CRLF (`newline=''` pour l'eviter), et un `sed` ancre sur `$` echoue alors en silence.
- L'optimiseur d'images d'Elementor met le haut de page en tampon jusqu'au premier `the_content` : une image rendue par un gabarit du theme apres ce point lui echappe, et un `ob_start()` du theme par-dessus son tampon l'empeche de le vider. Dans un gabarit, passer par `Support\ImagePrioritaire` (`vider()`, puis `rendre()` pour la photo de tete).
- Base de categories personnalisee : WordPress l'enregistre `with_front` a false, le prefixe de la structure (`/blog/`) ne s'y ajoute pas — l'ecrire en entier (`blog/categorie`). Apres un changement de structure, flusher dans un autre processus (`node bin/wp-local.mjs rewrite flush`).
- `aspect-ratio` + `min-height` sur un bloc reporte la hauteur minimale sur la largeur (debordement en mobile), meme avec `min-width: 0` : passer a une hauteur fixe sous le seuil.
- `scroll-margin-top` d'une cible s'ajoute au `scroll-padding-top` du document (hauteur du header, `global.css`) : n'y mettre que l'air voulu.
- Pas de bandeau cookies tant qu'aucun tiers n'est charge (ADR 0008) : une mesure d'audience, une video, une carte ou le widget Trustindex (extension active, posable sans code) rend la politique de confidentialite fausse, sans erreur.
