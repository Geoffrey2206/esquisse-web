# Domaine : general

Domaine fourre-tout assume. Tout ce qui n'a pas encore assez de matiere pour son propre domaine atterrit ici.

Quand un theme y atteint **trois fiches**, `/web-core:memo-sync` propose sa promotion en domaine a part entiere.

## Perimetre

Non specialise.

## Fichiers

- `bin/elementor-kit-charte.php` — pose la charte dans le kit Elementor (couleurs, typographies, styles du theme)
- `src/BrandFonts.php` — EB Garamond declaree a Elementor, prechargement
- `assets/css/fonts.css`, `assets/fonts/` — `@font-face` et woff2 de la charte
- `assets/css/variables.css` — reflet des globaux Elementor et jetons du theme
- `assets/css/global.css` — focus, selection, transitions des boutons, ancres
- `assets/images/logo-assets/` — logos et icones SVG de la charte (texte non vectorise, sauf `wordmark-*-vectorise.svg`)
- `src/SiteHeader.php` — rend le template Elementor « Header » sur `wp_body_open`, enroule dans `<header class="esw-header">`, lien d'evitement
- `src/SiteFooter.php` — meme principe pour le template « Footer » ; reglage de page « Masquer l'appel » (`esw_footer_sans_appel`), shortcodes `[esw_credit]` et `[esw_annee]`
- `src/Support/ElementorTemplate.php` — recherche d'un template par titre, rendu enroule, feuilles mises en file des le `<head>`
- `assets/css/components/header.css` — etats du header : collage (Sticky reserve a Pro), transparent sur le hero, barre fixe
- `src/Elementor/WidgetsManager.php` — categorie et enregistrement des widgets maison, `wp_register_*` de leurs assets
- `src/Elementor/Widgets/Navigation.php` — widget « Navigation du site » : logo, menu WordPress, bouton, menu mobile `<dialog>`
- `src/Elementor/Widgets/CibleLien.php` — trait `target` / `rel` d'un controle URL
- `src/Elementor/Widgets/MenuWordPress.php`, `LogoTheme.php` — traits partages : menu WordPress en liste, balise du logo (mediatheque ou SVG du theme)
- `src/Elementor/Widgets/ListeLiens.php`, `BoutonAppel.php`, `Logo.php` — widgets du pied de page : liens d'un menu, bouton a pastille animee, logo
- `assets/css/components/footer.css` — carte teal du pied de page (classes `esw-pied*` posees dans le template), cercles, focus creme, page sans appel
- `assets/css/components/bouton-appel.css`, `liste-liens.css`, `logo.css` — feuilles des widgets du pied de page
- `assets/js/components/bouton-appel.js` — signe de la pastille du bouton d'appel a l'entree a l'ecran
- `assets/css/components/navigation.css`, `assets/js/components/navigation.js` — affichage du widget, menu mobile, barre fixe au defilement
- `src/Elementor/Widgets/Hero.php` — widget « Hero de l'accueil » : photo et photo mobile, accroche, titre en mots, texte, bouton
- `src/Elementor/Widgets/PiluleAppel.php` — trait : balisage du bouton d'appel, partage par Bouton d'appel et Hero
- `assets/css/components/hero.css`, `assets/js/components/hero.js` — intro animee (`--esw-hero-t`), mise en page ; geometrie du cadre trace

## Points d'entree

- `esw_charte_appliquer()` (`bin/elementor-kit-charte.php`) — `node bin/wp-local.mjs eval-file bin/elementor-kit-charte.php --user=1`

## Fiches

- [Charte graphique](features/charte-graphique.md) — kit Elementor, jetons, police
- [En-tete et menu mobile](features/en-tete-navigation.md) — widget Navigation, menu `<dialog>`, header transparent sur le hero, wordmarks vectorises
- [Pied de page](features/pied-de-page.md) — template Footer natif, widgets Liste de liens, Bouton d'appel et Logo, reglage « Masquer l'appel », logo complet vectorise
- [Hero de l'accueil](features/hero-accueil.md) — widget Hero, intro animee en une propriete `@property`, cadre trace, page Accueil, priorite de la photo

## Pieges connus

- Un widget Elementor reprend un global par defaut (bouton = accent) tant que « couleurs et polices par defaut » ne sont pas desactivees : voir la fiche Charte graphique.
- Le header est lie au template par son **titre** (`Header`) : le renommer dans Elementor retire le header, sans erreur.
- Les SVG de la charte ecrivent le texte en `<text>` sans police embarquee : en `<img>`, police de repli. Utiliser les `-vectorise.svg`.
- `[type=button]:focus` d'Hello (0,2,0) repeint un bouton en rose : repeter `:focus` dans le selecteur du bouton.
- Une mesure de rendu prise pendant une transition donne de faux ecarts de quelques px : attendre la fin (1,1 s pour le menu mobile).
- `reset.css` d'Hello gagne sur un `:focus-visible` seul (0,1,1 contre 0,1,0).
- Le pied de page depend des classes `esw-pied`, `esw-pied__appel`, `esw-pied__grille`, `esw-pied__contact` posees dans le template : les renommer retire decor, masquage ou style, sans erreur.
- Cles a utiliser en ecrivant un template par programme : typographie de Liste de liens `typographie_*`, bordure des Icones sociales `image_border_*`, lignes de grille en `custom` `auto` (le defaut `repeat(2, 1fr)` cree une rangee vide).
- Captures Chrome headless sous 500 px de large : fausses (largeur de fenetre minimale). Mesurer par l'agent render-inspector (emulation de largeur).
- L'optimiseur d'images d'Elementor donne `fetchpriority=high` au premier `<img>` de plus de 50 000 px² (meme masque) et le double s'il est deja pose : `fetchpriority="auto"` sur ce qui ne doit pas l'avoir, rien sur l'image visee.
- Une animation coupee par `animation: none` sous condition (`:has()`, `:focus-within`) **repart de zero** quand la condition tombe : passer par une classe a sens unique.
- Un widget mis en cache (`is_dynamic_content()` a `false`) garde ses dependances d'alors : apres ajout d'un `get_script_depends()`, purger `_elementor_element_cache` du template ou de la page.
