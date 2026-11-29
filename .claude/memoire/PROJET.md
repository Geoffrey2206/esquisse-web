# Esquisse Web

> Lu **a la demande**, pas injecte a chaque session. A garder court : ce qui est vrai durablement, pas l'actualite du projet.

## Objectif

Site vitrine d'Esquisse Web (en-tete de `style.css`).

<A completer : cible du site, ce qu'il doit declencher (prise de contact, demande de devis…), ce qui doit rester modifiable dans Elementor sans code.>

## Stack

Releve sur l'instance Local le 2026-11-29. Les versions des extensions changent : les relire avec `node bin/wp-local.mjs plugin list`, ne pas se fier a ce tableau.

| Element | Version |
|---|---|
| PHP | 8.2.29 en local · minimum declare 8.2 (`composer.json`, `style.css`) |
| Framework / CMS | WordPress 7.1.5 · Hello Elementor 3.5.2 + ce theme enfant · Elementor 4.4.2 (gratuit) |
| Base de donnees | MySQL 8.4.0 (Local) |
| Assets | `wp_enqueue_*` via `src/AssetsManager.php`, versionne par `filemtime` — pas d'outil de build |
| Analyse statique | PHPCS + WPCS 3 (`phpcs.xml`) · PHPStan non installe |

Extensions actives : Simple Cloudflare Turnstile, UpdraftPlus. Must-use : `esw-sauvegarde-sans-outillage`.

## Environnements

| Environnement | URL | Notes |
|---|---|---|
| Local | http://esquisse-web.local | Local by Flywheel, WP-CLI via `bin/wp-local.mjs` |
| Recette | <a renseigner> | |
| Production | <a renseigner — https://esquisse-web.fr est le site de l'identite, a confirmer comme cible de ce depot> | Hebergeur : <a renseigner> |

## Glossaire metier

| Terme | Definition |
|---|---|
| <a renseigner> | |

## Decisions structurantes

Le detail va en ADR dans `decisions/`.

- <Aucune consignee pour l'instant>

## Contraintes

- Elementor **gratuit** : pas d'Elementor Pro (header et footer produits par le theme, `src/SiteHeader.php`, `src/SiteFooter.php`).
- <A renseigner : hebergement, delais, obligations (RGPD, mentions legales)…>
