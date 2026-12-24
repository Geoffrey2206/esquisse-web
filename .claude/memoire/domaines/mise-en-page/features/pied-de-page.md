# Pied de page (template Footer, widgets Liste de liens, Bouton d'appel, Logo)

**Domaine** : mise-en-page · **Creee** : 2026-11-29 · **Derniere intervention** : 2026-12-24

> Une fonctionnalite n'a **qu'une seule fiche** sur toute la vie du projet. Une nouvelle
> intervention sur le meme sujet enrichit celle-ci : la tete est reecrite, le journal recoit
> une entree. On ne cree jamais de seconde fiche.

## Objectif metier

Le pied de page de la maquette `Accueil v5`, present sur toutes les pages : une carte teal arrondie avec l'appel « Parlons de votre projet » (bouton anime vers Contact, reseaux), les colonnes Navigation, Contact et Informations, et la mention de copyright. La cliente modifie textes, liens et couleurs dans Elementor (template « Footer ») et dans Apparence > Menus, sans code. Sur la page Contact, l'appel se masque par un reglage de page.

## Decisions en vigueur

- **Template « Footer » en widgets natifs** (conteneurs, grille, Titre, Texte, Icones sociales) : la composition reste editable. Trois widgets maison seulement, pour ce qu'Elementor gratuit ne produit pas (ADR 0001) :
  - **Liste de liens** (`esw-liste-liens`) : un menu WordPress en liste verticale (Nav Menu est Pro). Par defaut l'emplacement `menu-2` « Footer » d'Hello ; `aria-label` reglable (« Pied de page », « Informations legales »). Typographie, couleurs et ecart dans l'onglet Style. Le titre de colonne reste un widget Titre natif.
  - **Bouton d'appel** (`esw-bouton-appel`) : pilule creme, pastille orange flechee qui s'elargit au survol et au focus pendant que « Reponse sous 48h » remplace « Prendre contact ». Survol et focus en CSS. La pastille « fait signe » **une fois a chaque entree du bouton a l'ecran** (`bouton-appel.js`, IntersectionObserver a 60 %, classe `esw-bouton-appel--signe`), coupee au survol et sous `prefers-reduced-motion`. La maquette la faisait tourner sans fin : WCAG 2.2.2 / RGAA 13.8 interdisent un mouvement de plus de 5 s sans moyen de l'arreter, et lancee au chargement elle se serait jouee hors de l'ecran. Le second texte reste lu : nom du lien « Prendre contact — Reponse sous 48h ».
  - **Logo** (`esw-logo`) : par defaut `esquisse-web-compact-negatif.svg` du theme (logo v3). Le widget Image ecrirait l'URL absolue du fichier en base (casse a la mise en ligne) et la mediatheque refuse les SVG.
- **Menus** : « Pied de page » a l'emplacement Footer (Accueil, Realisations, Services, Contact, Blog) et « Informations legales » (Mentions legales, Politique de confidentialite, CGV), choisi dans le widget. Liens personnalises vers des pages pas encore creees, comme le menu du header.
- **Appel « Parlons de votre projet. »** (2026-12-14) : texte « Un premier echange, sans engagement. Je vous reponds personnellement, avec mon diagnostic et mes recommandations. », bouton « Diagnostic gratuit » (meme nom que le bouton de l'en-tete ; « Demander mon diagnostic gratuit » ne tient pas dans les 290 px du Bouton d'appel, sans texte court). **Colonne de texte de l'appel : largeur 50 % + taille flex « Agrandir »** (`_flex_size: grow`) : le texte remplit la place laissee par le groupe bouton + reseaux et passe sur deux lignes ; en largeur `auto`, un texte long poussait le groupe sous lui des 1440 px. Sous ~1100 px, le groupe passe dessous (deja le cas avant).
- **Menu et logo partages avec le widget Navigation** par les traits `MenuWordPress` et `LogoTheme` (refactorisation a comportement constant).
- **Reglage de page « Masquer l'appel a prendre contact »** (`esw_footer_sans_appel`, Reglages de la page > Pied de page), lu par `SiteFooter` qui pose `esw-footer--sans-appel` sur le `<footer>` ; `footer.css` masque `.esw-pied__appel` et annule le retrait haut de la grille. Meme schema que `esw_header_sur_hero`.
- **Annee du copyright par `[esw_annee]`** dans un widget Texte (les balises dynamiques sont Pro, le widget Texte execute les shortcodes).
- **Classes CSS posees dans le template, lues par `footer.css`** : `esw-pied` (carte), `esw-pied__appel`, `esw-pied__grille`, `esw-pied__contact`. Les renommer dans Elementor retire le decor, le masquage sur Contact ou le style des liens Contact, sans erreur.
- **Decor de la carte** : deux cercles en `::before` / `::after` de `.esw-pied`, couleurs derivees des jetons par `color-mix()`. Composant « Decor de conteneur » de la bibliotheque ecarte : il sert a un decor choisi par la cliente, ici le decor est fixe ; sa technique est reprise (classe doublee, `isolation`).
- **Mobile sous 768 px** (point de rupture Elementor, la maquette coupait a 760) : logo au-dessus de l'appel (second widget Logo, masque en desktop et tablette ; celui de la grille masque en mobile), bouton pleine largeur, grille en deux colonnes avec Contact en dernier (ordre personnalise), barre du bas en colonne avec filet.
- **Ecarts assumes a la maquette** : texte de survol du bouton en encre sur l'orange (5,61:1 ; en creme 2,7:1) ; en mobile, icones sociales sous le bouton et non dans une colonne « Reseaux » (une seule saisie des adresses) ; anneau de focus creme dans la carte (le teal du theme y etait invisible) ; adresse e-mail soulignee ; icone LinkedIn `fa-linkedin` (le « in » seul, `fa-linkedin-in`, est annonce « Linkedin-in »).
- Ecarte : un widget unique « Pied de page » a la maniere de Navigation — la structure est productible en natif, la cliente garde la main sur la composition.
- Ecarte : deux widgets Icones sociales (haut en desktop, colonne en mobile) — adresses a saisir deux fois.

## Fichiers et fonctions

- `src/SiteFooter.php` — `registerPageSetting()` (hook `elementor/documents/register_controls`, documents `PageBase`), `isSansAppel()` (garde `ElementorTemplate::isAvailable()`), `render()`, shortcodes `credit()` et `annee()`.
- `src/Elementor/Widgets/ListeLiens.php`, `BoutonAppel.php`, `Logo.php` — les trois widgets, enregistres dans `WidgetsManager::WIDGETS`.
- `src/Elementor/Widgets/MenuWordPress.php` — `optionsMenu()`, `menuWordPress()` (retire les id `menu-item-N`, un menu pouvant etre rendu deux fois).
- `src/Elementor/Widgets/LogoTheme.php` — `logo()` : image de la mediatheque avec srcset, ou fichier du theme avec dimensions.
- `assets/css/components/footer.css` — carte, cercles, focus creme, liens Contact, page sans appel, credit.
- `assets/css/components/bouton-appel.css`, `liste-liens.css`, `logo.css` — feuilles des widgets, chargees par `get_style_depends()`.
- `assets/js/components/bouton-appel.js` — signe de la pastille a l'entree a l'ecran, charge par `get_script_depends()`.
- `assets/images/logo-assets/esquisse-web-compact-negatif.svg` — logo du pied de page ; `esquisse-web-icone-mini-negatif.svg` — icone du credit.

## Points de vigilance

- **Telephone professionnel** (2026-12-24) : 06 98 56 64 02, lien `tel:+33698566402`, sous l'e-mail dans le template Footer (6). Aussi sur la page Contact (125), dans les mentions legales (148), les CGV (155) et `src/Seo/Organisation.php` : cinq endroits a changer ensemble. Pas dans le menu mobile, dont le widget n'a qu'un reglage d'e-mail.
- **Icones sociales** : adresses saisies le 2026-12-24 dans le template Footer (6), LinkedIn `in/geoffrey-alexandre-contat-2abbb7244` (profil personnel) et Instagram `esquisseweb`. Elles vivent en base : a reporter a la mise en ligne. Instagram declare dans Yoast (`sameAs`) le 2026-12-24 ; LinkedIn a rattacher au fondateur quand le schema sera complete.
- **Reglage « Masquer l'appel »** active sur la page Contact (125) le 2026-11-30 : `esw-footer--sans-appel` pose, appel masque a 1440, 1100, 800 et 390 (fiche [Page Contact](page-contact.md)).
- `.elementor-widget-esw-bouton-appel { flex: 1 1 100% }` en mobile dans `bouton-appel.css` : sans largeur propre (textes en position absolue), le widget retombe a 0 px dans un conteneur en ligne. La largeur reglee dans le widget en desktop est heritee en mobile par Elementor : la laisser vide pour garder la pleine largeur.
- Cles des controles a utiliser en ecrivant le template : typographie de Liste de liens = groupe `typographie_*` (pas `typography_*`) ; bordure des Icones sociales = `image_border_*` (nom historique d'Elementor) ; lignes de grille en unite `custom` `auto`, sinon `repeat(2, 1fr)` par defaut cree une seconde rangee vide de meme hauteur.
- **Cache d'element d'Elementor** : Bouton d'appel et Logo sont mis en cache (`is_dynamic_content()` a `false`), dependances comprises. Un `get_script_depends()` ou `get_style_depends()` ajoute apres coup n'est pas charge tant que `_elementor_element_cache` du template n'est pas purge (constate avec `bouton-appel.js`). Meme cache : l'URL absolue du logo par defaut et du lien par defaut reste celle de l'ancien domaine apres une mise en ligne, jusqu'a la purge (`wp elementor flush-css` et purge du cache d'element a la mise en ligne).
- **Cache d'element incomplet apres une purge** (2026-12-24) : Elementor n'y note que les fichiers absents de la file ; reconstruit par des visites simultanees apres une purge ou une mise a jour, celui du Footer omettait `esw-bouton-appel` (bouton nu, 26 px au lieu de 60, sur toutes les pages sauf Accueil et Contact, pendant 24 h). `ElementorTemplate::render()` met donc lui-meme en file feuilles et scripts des widgets du template. Pour rejouer : supprimer `_elementor_element_cache` et `_elementor_page_assets`, demander `/`, `/contact/` et quatre autres pages en meme temps.
- Les feuilles du template et des widgets sont imprimees en pied de page (rendu sur `wp_footer`) : sans effet visible, le pied de page est hors de l'ecran d'arrivee.

## Tests

- Pas de test automatise. Verifie le 2026-11-29 en Chrome headless (agent render-inspector, emulation de largeur) a 390, 800 et 1440 px sur l'accueil : aucun debordement, carte 1300 px / 768 / 366, rayons 48 / 32, grille 4 colonnes de 265 px puis 2, bouton 290 x 60 puis pleine largeur, icones 60 x 60 et noms « Linkedin » / « Instagram », liens 17 px, barre du bas 15 px puis 14 px sauge pale, logo charge. Survol du bouton : pastille 278 x 48, texte 5,61:1. Focus : anneau creme 2 px, decale de 3 px. Lien e-mail creme souligne. `aria-current` sur la page en cours. Aucune requete en echec. Signe du bouton : classe posee a l'arrivee a l'ecran, une animation `esw-appel-signe` d'une iteration, puis plus rien (transform `none` a 4,8 s) ; aucune animation sous `prefers-reduced-motion`.
- Non verifie : rejeu du signe a la sortie puis au retour du bouton a l'ecran (l'accueil est trop court pour que le bouton sorte de l'ecran) ; navigation au vrai clavier (focus simule), edition du template dans l'editeur Elementor, reglage « Masquer l'appel », Firefox et Safari, lecteur d'ecran reel.

## Journal

> Entrees en ajout, la plus recente en premier. Au-dela de 250 lignes, de 15 ko ou de 10 entrees, le
> journal ancien s'archive dans `archives/<fiche>-journal.md` (voir `09-memoire.md`).

### 2026-12-24 — correctif : bouton d'appel sans style apres une purge

Vu apres la mise a jour d'Elementor en 4.4.4 (hors de cause : rendu identique avec 4.4.2).

**Difficulte** : pas reproductible par des visites successives, seulement par des visites simultanees apres une purge.
**Solution** : `ElementorTemplate::enqueueElements()`, appelee au rendu. Sans : 6 essais sur 6 en panne ; avec : 0 sur 6. 22 mesures de pages (1440 et 390) sans ecart.

### 2026-12-24 — evolution : logo v3

Logo compact negatif a la place du logo complet, texte alternatif « Esquisse Web » (la promesse n'est plus dans l'image), icone mini negative dans le credit. Sans accroc.

### 2026-12-14 — evolution (contenu de l'appel)

Texte et bouton de l'appel revus avec le SEO de l'accueil (fiche [[seo-referencement]]), en base (template 6, `Document::save()`), cache d'elements de toutes les pages purge.

**Difficulte** : le texte allonge faisait passer le bouton et les reseaux sous le texte a 1440.
**Solution** : colonne de texte en 50 % + « Agrandir » dans Elementor, sans code. Mesure (render-inspector) : 2 lignes et groupe a droite a 1440 et 1280 ; dessous a 1024, 800, 390 ; pas de debordement.

### 2026-11-29 — creation

Template « Footer » rempli en widgets natifs, widgets Liste de liens, Bouton d'appel et Logo, traits extraits de Navigation, reglage de page et shortcode dans `SiteFooter`, menus « Pied de page » et « Informations legales » en local, logo complet vectorise.

**Difficulte** : le logo de la maquette (anneau, monogramme, wordmark) n'existait qu'en SVG a texte non vectorise ; HarfBuzz rendait des carres (il ne lit pas le woff2). A la premiere mesure : texte et bouton de l'appel empiles en desktop (conteneurs imbriques a 100 % par defaut), bouton invisible en mobile (0 px), typographie des listes ignoree (mauvais prefixe de cles), icones a 57 px, anneau de focus teal sur teal. Les captures a 390 px de Chrome headless etaient fausses (fenetre de 500 px minimum).
**Solution** : monogramme vectorise apres decompression du woff2, compose avec l'anneau d'origine et le wordmark deja vectorise ; largeur `auto` (unite custom) sur les deux blocs de l'appel ; `flex: 1 1 100%` du widget bouton en mobile ; cles `typographie_*` ; rembourrage 18,5 px ; anneau creme dans `.esw-pied`. Mesures confiees a render-inspector (emulation de largeur) plutot qu'aux captures.

Revue (code-reviewer, wordpress-reviewer) : aucun bloquant. Corrige : animation sans fin du bouton remplacee par un signe a chaque entree a l'ecran (WCAG 2.2.2) ; ombre du bouton derivee du jeton encre par `color-mix()` ; `sizes` du logo calque sur la largeur reglee ; lignes vides doublees dans Navigation. Ecarte : jeton pour la taille du texte du bouton (valeur propre au composant, relevee sur la maquette, comme pour le header) ; scinder `SiteFooter` (rendu, deux shortcodes, un reglage : a revoir si un second reglage arrive) ; acces au document Elementor par `ElementorTemplate` (SiteHeader fait de meme, a traiter ensemble) ; `wp_get_nav_menus()` dans `register_controls()` (cache des termes). Note pour la mise en ligne : purge du cache d'element (URL absolues des widgets en cache).
**Difficulte** : `bouton-appel.js` ne s'executait pas (IIFE fermee `}() );` sur une fonction flechee, erreur de syntaxe), puis n'etait pas charge du tout (cache d'element du template anterieur a `get_script_depends()`). Le projet n'a pas d'analyse JS : seule la mesure l'a revele.
**Solution** : `} )();`, verifie par `node --check` ; purge de `_elementor_element_cache` du template.
