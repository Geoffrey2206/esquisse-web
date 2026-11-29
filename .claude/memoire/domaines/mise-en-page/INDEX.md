# Domaine : mise-en-page

En-tete, pied de page et sections de l'accueil : ce que le visiteur voit autour et en tete des pages. Tout passe par des widgets Elementor maison (ADR 0001) ou des templates Elementor rendus par le theme ; le contenu reste editable dans Elementor.

## Perimetre

Templates « Header » et « Footer », widgets maison et leurs traits partages, hero et futures sections de l'accueil (methode, realisations, portrait, avis). La charte (kit, jetons, police) reste dans `general`.

## Fichiers

- `src/SiteHeader.php` — rend le template « Header » sur `wp_body_open` dans `<header class="esw-header">`, lien d'evitement
- `src/SiteFooter.php` — rend le template « Footer » ; reglage « Masquer l'appel », shortcodes `[esw_credit]`, `[esw_annee]`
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
- `assets/css/components/liste-liens.css`, `logo.css` — feuilles des widgets Liste de liens et Logo
- `assets/css/components/hero.css`, `assets/js/components/hero.js` — intro animee (`--esw-hero-t`), geometrie du cadre trace

## Points d'entree

- Aucun script : les templates et la page Accueil se modifient dans Elementor.

## Fiches

- [En-tete et menu mobile](features/en-tete-navigation.md) — widget Navigation, menu `<dialog>`, header transparent sur le hero, wordmarks vectorises
- [Pied de page](features/pied-de-page.md) — template Footer natif, widgets Liste de liens, Bouton d'appel et Logo, reglage « Masquer l'appel »
- [Hero de l'accueil](features/hero-accueil.md) — widget Hero, intro animee en une propriete `@property`, cadre trace, page Accueil, priorite de la photo

## Pieges connus

- Header et footer sont lies a leur template par son **titre** (`Header`, `Footer`) : le renommer dans Elementor les retire, sans erreur.
- Le pied de page depend des classes `esw-pied`, `esw-pied__appel`, `esw-pied__grille`, `esw-pied__contact` posees dans le template : les renommer retire decor, masquage ou style, sans erreur.
- Cles a utiliser en ecrivant un template par programme : typographie de Liste de liens `typographie_*`, bordure des Icones sociales `image_border_*`, lignes de grille en `custom` `auto` (le defaut `repeat(2, 1fr)` cree une rangee vide).
- Un widget mis en cache (`is_dynamic_content()` a `false`) garde ses dependances d'alors : apres ajout d'un `get_script_depends()`, purger `_elementor_element_cache` du template ou de la page.
- L'optimiseur d'images d'Elementor donne `fetchpriority=high` au premier `<img>` de plus de 50 000 px² (meme masque) et le double s'il est deja pose : `fetchpriority="auto"` sur ce qui ne doit pas l'avoir, rien sur l'image visee.
- Une animation coupee par `animation: none` sous condition (`:has()`, `:focus-within`) **repart de zero** quand la condition tombe : passer par une classe a sens unique.
- Le projet n'a pas d'analyse JS : `node --check` sur chaque script modifie (une IIFE mal fermee a deja ete livree).
