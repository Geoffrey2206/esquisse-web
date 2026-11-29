# Domaine : general

Domaine fourre-tout assume. Tout ce qui n'a pas encore assez de matiere pour son propre domaine atterrit ici.

Quand un theme y atteint **trois fiches**, `/web-core:memo-sync` propose sa promotion en domaine a part entiere.

## Perimetre

Non specialise : charte graphique et socle du theme (styles globaux, durcissement). En-tete, pied de page et sections : domaine `mise-en-page`.

## Fichiers

- `bin/elementor-kit-charte.php` — pose la charte dans le kit Elementor (couleurs, typographies, styles du theme)
- `src/BrandFonts.php` — EB Garamond declaree a Elementor, prechargement
- `assets/css/fonts.css`, `assets/fonts/` — `@font-face` et woff2 de la charte
- `assets/css/variables.css` — reflet des globaux Elementor et jetons du theme (dont `--esw-color-voile`)
- `assets/css/global.css` — focus, selection, transitions des boutons, ancres
- `assets/images/logo-assets/` — logos et icones SVG de la charte (texte non vectorise, sauf `wordmark-*-vectorise.svg`)
- `src/Hardening.php` — durcissement : XML-RPC, version, erreurs de connexion, enumeration des auteurs, en-tetes de securite

## Points d'entree

- `esw_charte_appliquer()` (`bin/elementor-kit-charte.php`) — `node bin/wp-local.mjs eval-file bin/elementor-kit-charte.php --user=1`

## Fiches

- [Charte graphique](features/charte-graphique.md) — kit Elementor, jetons, police

## Pieges connus

- Un widget Elementor reprend un global par defaut (bouton = accent) tant que « couleurs et polices par defaut » ne sont pas desactivees : voir la fiche Charte graphique.
- Les SVG de la charte ecrivent le texte en `<text>` sans police embarquee : en `<img>`, police de repli. Utiliser les `-vectorise.svg`.
- `[type=button]:focus` d'Hello (0,2,0) repeint un bouton en rose : repeter `:focus` dans le selecteur du bouton.
- `reset.css` d'Hello gagne sur un `:focus-visible` seul (0,1,1 contre 0,1,0).
- Une mesure de rendu prise pendant une transition donne de faux ecarts de quelques px : attendre la fin (1,1 s pour le menu mobile).
- Captures Chrome headless sous 500 px de large : fausses (largeur de fenetre minimale). Mesurer par l'agent render-inspector (emulation de largeur).
