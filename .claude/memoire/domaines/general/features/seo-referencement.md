# Referencement (SEO) — accueil et reglages du site

**Domaine** : general · **Creee** : 2026-12-14 · **Derniere intervention** : 2026-12-14

> Une fonctionnalite n'a **qu'une seule fiche** sur toute la vie du projet. Une nouvelle
> intervention sur le meme sujet enrichit celle-ci : la tete est reecrite, le journal recoit
> une entree. On ne cree jamais de seconde fiche.

## Objectif metier

Etre trouve par les artisans, commercants et entreprises qui cherchent un prestataire pour creer leur site, a Avignon, Orange et dans le Vaucluse (et a distance). Les textes se redigent et se valident dans Notion, puis se reportent sur le site. Premiere page traitee : l'accueil ; les pages Services, Realisations, Blog, Contact et les services suivront.

## Decisions en vigueur

- **Requete visee : « creation (de) site internet + ville »**, pas « developpeur web + ville ». Etude du 2026-12-14 (recherches web, sans volumes : moteur US, pas de Keyword Planner) : « developpeur web Avignon » remonte des offres d'emploi (France Travail) et des freelances techniques ; « creation site internet Avignon » est la requete des clients, la plus disputee (agences et acteurs nationaux avec une page par ville) ; « … Orange » disputee par des acteurs moins solides ; « … artisan Vaucluse » une niche accessible ; Carpentras / Cavaillon dominees par des annuaires (Aladom) — ouverture pour de vraies pages ville plus tard.
- **Accueil** : h1 = accroche du hero « Creation de sites internet a Avignon et dans le Vaucluse » (fiche [[hero-accueil]]) ; metier et cible dans la ligne de presentation dessous. Mot-cle principal Yoast : « creation site internet Avignon ».
- **Titre et meta description mesures en pixels, pas en caracteres** (Arial 20 px, ~580 px ; Arial 14 px, ~920 px) : titre « Creation de site internet a Avignon (Vaucluse) | Esquisse Web » (~552 px), meta « Site vitrine, boutique en ligne ou outil web pour artisans, commercants et entreprises d'Avignon et du Vaucluse. Diagnostic gratuit sous 48h. » (141 car., ~866 px). Ecarte : « … a Avignon et dans le Vaucluse | Esquisse Web » (~631 px, coupe) ; meta de 165 car. (coupee).
- **Nom du site « Esquisse Web »** (Reglages › General, etait « esquisse-web », visible dans tous les titres) ; Yoast : `website_name`, organisation « Esquisse Web », logo = media 32 (`logo-complet-couleur.png`) → schema `Organization` avec nom et logo. Favicon = media 185 (`cropped-favicon-256`), option `site_icon`.
- **Cartes services** (extraits des fiches `esw_service`, aussi affiches dans « autres services ») : Site vitrine parle de Google **et des reponses des IA** (demande du client) ; Boutique en ligne porte « livraison par zone ». H2 Services « Choisissez ce dont vous avez besoin. » garde : le mot-cle est porte par h1, titre et h3.
- **Pas de copie de page par ville** : une page ville n'a de sens qu'avec un contenu propre (projets, contexte) ; les copies a nom de ville seul sont du spam pour Google.
- **A propos** : seuls les faits deja presents dans la maquette (batiment et logistique, agence, Vaucluse entre Avignon et Orange) ; commune (Bedarrides, publique dans les mentions legales) non affichee.
- Non fait : donnees structurees `LocalBusiness` / `ProfessionalService` (Yoast gratuit ne les produit pas ; un service du theme via `wpseo_schema_graph` le pourrait) ; fiche Google Business Profile (premier levier local, hors site).

## Fichiers et fonctions

- `src/Elementor/Widgets/Hero.php` — h1 de l'accueil (`accroche()`), voir [[hero-accueil]].
- Le reste est **en base**, hors depot : meta `_yoast_wpseo_title`, `_yoast_wpseo_metadesc`, `_yoast_wpseo_focuskw` de la page 62 ; options `blogname`, `site_icon`, `wpseo_titles` (`website_name`, `company_*`) ; `post_excerpt` des services 113 / 114 / 115 ; textes Elementor de la page 62 (Services, Methode, Realisations, A propos) et du template Footer (6, appel).
- Source des textes : Notion, page « Contenus du site Esquisse Web — atelier de reecriture », base « Pages du site » (une fiche par page, section « Proposition », colonnes Titre SEO / Meta description).

## Points de vigilance

- **Tout ce contenu vit dans la base locale** : a reporter en preprod (export de la base ou des pages), ou a refaire. Les scripts d'ecriture (`Document::save()`, `--user=1`) etaient jetables.
- Le texte « Developpeur web » reste le libelle de metier (presentation, articles) ; ne pas le remettre en h1.
- Ecrire une meta Yoast par `update_post_meta()` suffit en local (titre et description servis aussitot) ; si Yoast ne la reprend pas ailleurs (indexables), passer par l'editeur.
- Les cartes services sont des extraits de fiches : les modifier change aussi les « autres services » des pages de service.

## Tests

- 2026-12-14 : HTML servi de l'accueil (`curl`) — `<title>`, meta description, un seul h1, h2 / h3 attendus, schema `Organization` avec nom et logo, `<link rel="icon">` 32 / 192 / 180. Aucun test automatise.

## Journal

> Entrees en ajout, la plus recente en premier. Au-dela de 250 lignes, de 15 ko ou de 10 entrees, le
> journal ancien s'archive dans `archives/<fiche>-journal.md` (voir `09-memoire.md`).

### 2026-12-14 — creation (accueil)

Etude des requetes locales, h1 de l'accueil, textes valides dans Notion reportes (hero, Services, Methode, Realisations, carte Projet sur mesure, A propos, appel du pied de page), titre et meta Yoast, nom du site, organisation et logo, favicon relie.

**Difficulte** : pas de volumes de recherche (outil web US, pas de Keyword Planner ni de Search Console) ; un titre de 70 caracteres et une meta de 165, coupes par Google ; un favicon importe mais jamais relie (`site_icon` a 0, personnalisateur non publie).
**Solution** : positionnement deduit de qui se classe sur chaque requete ; longueurs mesurees en pixels avec la chasse d'Arial (Pillow absent) ; `site_icon` pose a 185. A refaire avec les requetes reelles de la Search Console d'esquisse-web.fr si elles existent.
