# Esquisse Web

> Lu **a la demande**, pas injecte a chaque session. A garder court : ce qui est vrai durablement, pas l'actualite du projet.

## Objectif

Site vitrine d'Esquisse Web, l'activite de developpement web de Geoffrey-Alexandre Contat : sites vitrines et boutiques en ligne WordPress / WooCommerce pour les TPE et les commercants, base dans le Vaucluse (Avignon, Orange). Action visee : la demande de diagnostic gratuit (reponse sous 48 h) et la prise de contact.

<A completer : ce qui doit rester modifiable dans Elementor sans code.>

## Sources de design

Sur claude.ai, lues avec les outils `claude-artifacts` (`list_files`, `read_file`), jamais copiees dans le depot.

| Source | Artefact | Role |
|---|---|---|
| Maquettes du site | « Esquisse web site », slug `3b943253-c95b-41dd-9bcb-66a8ecda4a4b` | Pages dans `project/*.dc.html`. **Accueil : `Accueil v5.dc.html`** (les variantes A, B, C et v2 a v4 ne font pas reference) |
| Charte | « Esquisse Web — Direction artistique », slug `2f12a20f-76b0-46b0-8500-8b2d36e9460a` | `project/tokens.json` (couleurs, styles de texte, espacements, rayons), `project/README.md` (regles), polices woff2 |

La maquette applique la charte (teal `#066057`, orange `#E1814C`, EB Garamond). Le design system « Organic » qu'elle reference (`project/_ds/`) n'y sert plus qu'aux classes `.btn` : il ne fait pas foi.

## Stack

Releve sur l'instance Local le 2026-11-29. Les versions des extensions changent : les relire avec `node bin/wp-local.mjs plugin list`, ne pas se fier a ce tableau.

| Element | Version |
|---|---|
| PHP | 8.2.29 en local · minimum declare 8.2 (`composer.json`, `style.css`) |
| Framework / CMS | WordPress 7.1.5 · Hello Elementor 3.5.2 + ce theme enfant · Elementor 4.4.2 (gratuit) |
| Base de donnees | MySQL 8.4.0 (Local) |
| Assets | `wp_enqueue_*` via `src/AssetsManager.php`, versionne par `filemtime` — pas d'outil de build |
| Analyse statique | PHPCS + WPCS 3 (`phpcs.xml`) · PHPStan non installe |

Extensions actives (extrait) : Simple Cloudflare Turnstile, UpdraftPlus, Matomo, WhatsApp Chat (QuadLayers). Must-use : `esw-sauvegarde-sans-outillage`.

## Environnements

| Environnement | URL | Notes |
|---|---|---|
| Local | http://esquisse-web.local | Local by Flywheel, WP-CLI via `bin/wp-local.mjs` |
| Recette | https://staging.esquisse-web.fr (protegee par mot de passe) | OVH |
| Production | https://esquisse-web.fr (cible annoncee par la charte, pas encore en ligne) | Hebergeur : OVH |

## Perimetre du site

Pages a integrer, chacune d'apres sa maquette dans « Esquisse web site » : Accueil (`Accueil v5`), Services, Realisations, Realisation (modele de page projet), Blog, Article (modele d'article), Contact. Pages legales du pied de page : Mentions legales, Politique de confidentialite, CGV.

## Glossaire metier

| Terme | Definition |
|---|---|
| <a renseigner> | |

## Decisions structurantes

Le detail va en ADR dans `decisions/`.

- Animations de la maquette en widgets Elementor maison : ADR 0001.
- Section avis sans aucun avis invente, masquee tant qu'aucun avis ne s'affiche, revenue d'elle-meme au premier avis saisi : ADR 0009 (remplace 0004, qui remplacait 0002).

## Contraintes

- Elementor **gratuit** : pas d'Elementor Pro (header et footer produits par le theme, `src/SiteHeader.php`, `src/SiteFooter.php`).
- Contraste : chaque couple texte / fond au moins 4,5:1 (3:1 pour un texte de 24 px, ou 18,66 px en gras). Ecart de la maquette corrige : texte creme sur pastille orange (2,68:1) passe en encre (5,61:1).
- Pages legales publiees (mentions legales, politique de confidentialite, CGV) ; pas de bandeau cookies tant qu'aucun traceur n'est charge (ADR 0008), mesure d'audience Matomo sans cookie (ADR 0010). Avant la mise en ligne : HTTPS, activation de Matomo.
- <A renseigner : hebergement, delais…>
