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
- `assets/images/logo-assets/` — logos et icones SVG de la charte
- `src/SiteHeader.php` — rend le template Elementor « Header » sur `wp_body_open`, enroule dans `<header class="esw-header">`, lien d'evitement
- `src/SiteFooter.php` — meme principe pour le template « Footer »
- `src/Support/ElementorTemplate.php` — recherche d'un template par titre, rendu enroule, feuilles mises en file des le `<head>`
- `assets/css/components/header.css` — collage du header (l'effet Sticky est reserve a Pro)

## Points d'entree

- `esw_charte_appliquer()` (`bin/elementor-kit-charte.php`) — `node bin/wp-local.mjs eval-file bin/elementor-kit-charte.php --user=1`

## Fiches

- [Charte graphique](features/charte-graphique.md) — kit Elementor, jetons, police

## Pieges connus

- Un widget Elementor reprend un global par defaut (bouton = accent) tant que « couleurs et polices par defaut » ne sont pas desactivees : voir la fiche Charte graphique.
- Le header est lie au template par son **titre** (`Header`) : le renommer dans Elementor retire le header, sans erreur.
- `reset.css` d'Hello gagne sur un `:focus-visible` seul (0,1,1 contre 0,1,0).
