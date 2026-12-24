# Charte graphique (kit Elementor, jetons, police)

**Domaine** : general · **Creee** : 2026-11-29 · **Derniere intervention** : 2026-11-29

> Une fonctionnalite n'a **qu'une seule fiche** sur toute la vie du projet. Une nouvelle
> intervention sur le meme sujet enrichit celle-ci : la tete est reecrite, le journal recoit
> une entree. On ne cree jamais de seconde fiche.

## Objectif metier

Que tout le site parle la charte Esquisse Web (teal, orange en ponctuation, EB Garamond) sans que chaque page la porte : un titre, un texte ou un bouton pose dans Elementor sort directement aux couleurs et typographies de la marque, et un changement de couleur se fait a un seul endroit.

## Decisions en vigueur

- **Le kit Elementor fait autorite** sur couleurs et typographies. Il est pose par `bin/elementor-kit-charte.php`, rejouable, pour retrouver la meme charte en preprod et en prod. Au rejeu, un global de la charte (couleur ou typographie) est remis exactement a ses valeurs, retouches comprises ; un global ajoute a la main est garde. Les reglages de theme (titres, boutons…) : les cles posees par le script sont ecrasees, les autres restent.
- **Couleurs systeme** : primary = teal profond `#066057`, secondary = vert sauge `#318067`, text = encre `#22231F`, accent = orange terre `#E1814C`. **Personnalisees**, avec des identifiants lisibles : `creme`, `fondsauge`, `blanc`, `saugepale`, `gris`, `filet`, `menthe`, `rouge` (`--e-global-color-<id>`).
- **Pas d'italique dans les titres** (2026-12-24, demande de Geoffrey, effet « trop IA ») : tout le titre en romain gras, d'une seule couleur ; `<em>` retires des titres Elementor. Les asterisques du titre des formules ne servent plus qu'au trait orange, ceux du hero qu'a la teinte. Gardent l'italique : promesse du logo, citations, chiffres des formules, legendes. Le gras est plus large : verifier qu'aucun mot ne reste seul en derniere ligne.
- **Typographies** : systeme Titres / Promesse (italique) / Texte (18 px, 17 px en mobile, 1.5) / Boutons (700, 17 px) ; personnalisees Titre hero, Titre de section (`clamp()` en unite `custom`), Titre de carte, Surtitre, Legende. Tailles relevees sur `Accueil v5`.
- **Styles du theme dans le kit** : h1 → Titre hero, h2 → Titre de section, h3 → Titre de carte, titres en teal ; liens teal, vert sauge au survol ; boutons teal / creme, survol orange / encre (5,6:1), pilule 999 px, 12 × 22 px ; contenu 1240 px.
- **« Couleurs et polices par defaut » d'Elementor desactivees** (`elementor_disable_color_schemes`, `elementor_disable_typography_schemes`, posees par le script) : sinon chaque widget reprend un global par defaut qui passe devant le style du kit.
- **EB Garamond hebergee par le theme** (woff2 de la charte, latin, 400 / 400 italique / 700) et declaree a Elementor dans un groupe propre, `esw` : Elementor ne la demande jamais a Google.
- Ecarte : chargement local des Google Fonts par Elementor — il ecrit l'URL absolue du domaine dans `uploads/elementor/google-fonts/`, qui casse a la mise en ligne.
- Ecarte : design system « Organic » reference par la maquette — il n'y sert plus qu'aux classes `.btn` ; la charte qui fait foi est « Direction artistique ».

- **Logo v3** (2026-12-24, remplace toute la v2, les deux ne se melangent pas) : la page 9 de sa charte dit quel fichier va sur quel support. Compact de 140 a 319 px (en-tete, pied de page), courant des 320 px, principal des 480 px, icone mini de 24 a 39 px. Mediatheque : medias 24 a 34, 184, 185 et 238 remplaces **sous le meme identifiant**, logos et avatars en WebP, favicons en PNG. SVG dans le theme, la mediatheque les refuse.

## Fichiers et fonctions

- `bin/elementor-kit-charte.php` — applique la charte au kit actif (`--user=<ID admin>` obligatoire) ; `esw_charte_fusion()` fusionne par `_id`.
- `src/BrandFonts.php` — groupe de polices `esw`, declaration d'EB Garamond (`elementor/fonts/additional_fonts`), prechargement 400 et 700 (`wp_preload_resources`).
- `assets/css/fonts.css` — `@font-face`, mis en file par `AssetsManager::enqueueGlobalStyles()` avant `variables.css`.
- `assets/fonts/` — les trois woff2 et `OFL.txt` (licence obligatoire avec les fichiers).
- `assets/css/variables.css` — reflet des globaux Elementor (sur `body`) et jetons propres au theme (sur `:root`). Un jeton propre n'y entre qu'avec le premier composant qui le lit : gouttiere, rayons de bloc, ombres et courbe de la maquette sont a ajouter avec leurs composants.
- `assets/css/global.css` — anneau de focus, selection, transitions des boutons, ancres.
- `assets/images/logo-assets/` — seulement les SVG du logo v3 que le site affiche (compact couleur, compact negatif, icone mini negative). Originaux et charte PDF : `D:/Esquisse web/assets/Esquisse_Web_Logo_v3`.

## Points de vigilance

- **Reflet sur `body`, pas sur `:root`** : Elementor definit `--e-global-*` sur la classe du kit, posee sur `body`. Sur `:root`, le `var()` vaudrait toujours son repli.
- **`update_settings()` fusionne par position et cle par cle** (`array_replace_recursive`) : passer une liste qui prolonge l'existante, sinon un global ajoute a la main est ecrase ; et vider (`''`) les cles d'un global de la charte absentes du script, sinon une retouche survit (`esw_charte_fusion()`). Une cle de reglage de theme retiree du script reste en base : l'effacer dans Elementor.
- **woff2 sans version dans l'URL** (elle doit egaler celle du prechargement) : un fichier revise change de nom, dans `fonts.css` et `BrandFonts::PRELOAD`.
- **Focus** : `reset.css` d'Hello cible `a:focus-visible`, `button:focus-visible`… (0,1,1). Un `:focus-visible` seul perd ; `global.css` reprend ses selecteurs.
- **Elements cliquables** (controle du 2026-12-24, 17 adresses, 1440 et 390 px) : appui commun dans `global.css` (`:active`, opacite 0,8) ; zone tactile de 44 a 48 px au doigt, par `min-height` ou rembourrage a marge negative (fil d'Ariane, auteur) ; sur un fond teal, l'anneau de focus se passe en creme dans la feuille du composant (galerie d'un projet).
- **`.elementor-button` a `transition: all`** : l'anneau de focus s'animait de 0 a 2 px. `global.css` limite la transition, avec deux classes, car `frontend.min.css` est charge apres.
- **Graisse 500** : non servie. La maquette l'emploie pour le mot en italique du hero et la note des avis ; elle retombe sur la 400.
- Les templates Header et Footer sont vides au 2026-11-29 : sans contenu Elementor sur une page, `post-4.css` (le kit) n'est pas charge.

## Tests

- Pas de test automatise. Verifie le 2026-11-29 par mesure du rendu (agent render-inspector) a 1440 et 390 px sur une page de test temporaire, supprimee depuis : fond, texte, h1 a h3, lien et survol, bouton et survol, polices chargees, zero requete Google, anneau de focus — tout conforme.

## Journal

### 2026-12-24 — evolution : logo v3

Logo v2 retire du theme et de la mediatheque, v3 pose partout : en-tete, pied de page, credit, favicon, logo de l'organisation (Yoast), image de partage. Medias remplaces par script sous le meme identifiant, templates Header et Footer reenregistres par `Document::save()`, caches d'element purges.

**Difficulte** : l'image de partage composee dans Chrome headless avait une bande blanche en bas, la zone visible etant plus basse que `--window-size`.
**Solution** : capture plus haute que necessaire, puis rognage a 1200 x 630.

**A refaire en preprod** : la mediatheque, Yoast et `site_icon` sont en base, hors depot.

### 2026-11-29 — creation

Charte posee dans le kit Elementor, EB Garamond hebergee par le theme, jetons et regles globales. Revue (code-reviewer, wordpress-reviewer) : aucun bloquant ; fusion du kit rendue stricte pour les globaux de la charte (verifie : une taille tablette parasite est videe au rejeu, une couleur ajoutee a la main est gardee), jetons sans lecteur retires de `variables.css`, `BrandFonts::FAMILY` prive.

**Difficulte** : trois ecarts au premier rendu. Bouton orange au repos (global par defaut des widgets), anneau de focus noir (reset d'Hello plus specifique), anneau de focus invisible juste apres la mise au point (`transition: all` d'Elementor).
**Solution** : options « couleurs et polices par defaut » desactivees par le script du kit ; selecteurs de focus alignes sur ceux d'Hello ; transition des boutons limitee aux proprietes animees par la maquette.
