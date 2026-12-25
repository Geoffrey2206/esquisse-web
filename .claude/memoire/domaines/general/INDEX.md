# Domaine : general

Domaine fourre-tout assume. Tout ce qui n'a pas encore assez de matiere pour son propre domaine atterrit ici.

Quand un theme y atteint **trois fiches**, `/web-core:memo-sync` propose sa promotion en domaine a part entiere.

## Perimetre

Non specialise : charte graphique et socle du theme (styles globaux, durcissement), referencement (SEO : requetes visees, Yoast, nom du site, favicon). En-tete, pied de page et sections : domaine `mise-en-page`.

## Fichiers

- `bin/elementor-kit-charte.php` — pose la charte dans le kit Elementor (couleurs, typographies, styles du theme)
- `src/BrandFonts.php` — EB Garamond declaree a Elementor, prechargement
- `assets/css/fonts.css`, `assets/fonts/` — `@font-face` et woff2 de la charte
- `assets/css/variables.css` — reflet des globaux Elementor et jetons du theme (dont `--esw-color-voile`)
- `assets/css/global.css` — focus, selection, transitions des boutons, ancres
- `assets/images/logo-assets/` — logo v3 : compact couleur et negatif, icone mini negative (SVG vectorises)
- `src/Seo/DescriptionUnique.php` — une seule meta description : celle de Hello seulement si Yoast n'en sert pas
- `src/Hardening.php — durcissement : XML-RPC, version, erreurs de connexion, enumeration des auteurs, en-tetes de securite

## Points d'entree

- SEO d'une page : textes rediges et valides dans Notion (« Contenus du site Esquisse Web — atelier de reecriture », base « Pages du site »), puis reportes ; titre et meta dans l'encart Yoast de la page (ou `_yoast_wpseo_title` / `_yoast_wpseo_metadesc`).

- `esw_charte_appliquer()` (`bin/elementor-kit-charte.php`) — `node bin/wp-local.mjs eval-file bin/elementor-kit-charte.php --user=2`

## Fiches

- [Charte graphique](features/charte-graphique.md) — kit Elementor, jetons, police
- [Referencement (SEO)](features/seo-referencement.md) — requetes « creation site internet + ville », h1 et textes de l'accueil, titre et meta mesures en pixels, textes des pages Realisations, Services, Blog et Contact, nom du site, organisation Yoast, favicon

- [Preprod et deploiement](features/preprod-deploiement.md) — staging OVH protege, envoi du theme par GitHub Actions, reste a faire a la mise en ligne

## Pieges connus

- **Comptes** : le compte `admin` (ID 1) est supprime depuis le 2026-12-24. Le seul administrateur est l'ID **2** : `--user=2` partout ou une ancienne fiche ecrit `--user=1`. Son `user_nicename` differe expres de son identifiant : ne pas les realigner.
- **Commentaires** : fermes sur tous les articles et par defaut (`default_comment_status`).
- Titre et meta description : Google coupe en **pixels** (~580 px en Arial 20, ~920 px en Arial 14), pas en caracteres. Mesurer avant de valider (`System.Drawing` en PowerShell, sans dependance).
- Favicon importe dans le personnalisateur mais non publie : `site_icon` reste a 0, aucun `<link rel="icon">` servi, sans erreur.
- Contenu SEO (Yoast, textes Elementor, extraits des services) en base : il ne suit pas le depot, a reporter en preprod.

- Un widget Elementor reprend un global par defaut (bouton = accent) tant que « couleurs et polices par defaut » ne sont pas desactivees : voir la fiche Charte graphique.
- Les SVG de la charte ecrivent le texte en `<text>` sans police embarquee : en `<img>`, police de repli. Utiliser les `-vectorise.svg`.
- `[type=button]:focus` d'Hello (0,2,0) repeint un bouton en rose : repeter `:focus` dans le selecteur du bouton.
- `reset.css` d'Hello gagne sur un `:focus-visible` seul (0,1,1 contre 0,1,0).
- Une mesure de rendu prise pendant une transition donne de faux ecarts de quelques px : attendre la fin (1,1 s pour le menu mobile).
- Captures Chrome headless sous 500 px de large : fausses (largeur de fenetre minimale). Mesurer par l'agent render-inspector (emulation de largeur).
