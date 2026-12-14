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
- `src/SiteFooter.php` — meme principe pour le template « Footer »
- `src/Support/ElementorTemplate.php` — recherche d'un template par titre, rendu enroule, feuilles mises en file des le `<head>`
- `assets/css/components/header.css` — etats du header : collage (Sticky reserve a Pro), transparent sur le hero, barre fixe
- `src/Elementor/WidgetsManager.php` — categorie et enregistrement des widgets maison, `wp_register_*` de leurs assets
- `src/Elementor/Widgets/Navigation.php` — widget « Navigation du site » : logo, menu WordPress, bouton, menu mobile `<dialog>`
- `src/Elementor/Widgets/CibleLien.php` — trait `target` / `rel` d'un controle URL
- `assets/css/components/navigation.css`, `assets/js/components/navigation.js` — affichage du widget, menu mobile, barre fixe au defilement

## Points d'entree

- `esw_charte_appliquer()` (`bin/elementor-kit-charte.php`) — `node bin/wp-local.mjs eval-file bin/elementor-kit-charte.php --user=1`

## Fiches

- [Charte graphique](features/charte-graphique.md) — kit Elementor, jetons, police
- [En-tete et menu mobile](features/en-tete-navigation.md) — widget Navigation, menu `<dialog>`, header transparent sur le hero, wordmarks vectorises

## Pieges connus

- Un widget Elementor reprend un global par defaut (bouton = accent) tant que « couleurs et polices par defaut » ne sont pas desactivees : voir la fiche Charte graphique.
- Le header est lie au template par son **titre** (`Header`) : le renommer dans Elementor retire le header, sans erreur.
- Les SVG de la charte ecrivent le texte en `<text>` sans police embarquee : en `<img>`, police de repli. Utiliser les `-vectorise.svg`.
- `[type=button]:focus` d'Hello (0,2,0) repeint un bouton en rose : repeter `:focus` dans le selecteur du bouton.
- Une mesure de rendu prise pendant une transition donne de faux ecarts de quelques px : attendre la fin (1,1 s pour le menu mobile).
- `reset.css` d'Hello gagne sur un `:focus-visible` seul (0,1,1 contre 0,1,0).
