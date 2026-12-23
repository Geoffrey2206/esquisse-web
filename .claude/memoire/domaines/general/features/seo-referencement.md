# Referencement (SEO) — accueil et reglages du site

**Domaine** : general · **Creee** : 2026-12-14 · **Derniere intervention** : 2026-12-22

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
- **Page Services** (validee dans Notion le 2026-12-22, fiche « Services » statut Valide, section « Proposition ») : ne vise pas « creation site internet Avignon » (accueil) mais les noms des prestations. Titre « Site vitrine et boutique en ligne a Avignon | Esquisse Web » (520 px), meta « Site vitrine, boutique en ligne, outil sur mesure ou maintenance a Avignon et dans le Vaucluse : formules, delais, inclus et diagnostic gratuit. » (883 px), mot-cle « site vitrine boutique en ligne Avignon ». h1 « Votre site internet, *du premier croquis au suivi.* » (l'utilisateur refuse « pour vos besoins reels » et les h1 qui empilent les mots-cles : phrase naturelle, mots-cles dans titre, meta et chapo). Chapo = phrase-entite (qui, quoi, pour qui, ou) citable par une IA.
- **Prix : « Sur devis » partout, decision de l'utilisateur** (2026-12-22) ; les fourchettes du skill `esquisse-web-devis` sont internes, ne jamais les proposer pour le site.
- **FAQPage** : balisage commun `Support\BalisageFaq` (questions = celles que l'accordeon affiche, `Accordeon::valides()`), pose sur la page projet, la page d'un service (questions propres) et toute page Elementor portant le widget `esw-faq` (lu dans les donnees du document, pas dans le rendu). FAQ de la page Services : 8 questions (cout sans chiffre, delais, reprise d'un site existant WordPress ou Symfony, zone Vaucluse / distance).
- **Pages de service** : textes reecrits section par section, un service a la fois (ordre : Site vitrine, Boutique en ligne, Suivi et maintenance, Projet sur mesure), puis le Blog. **Site vitrine valide le 2026-12-22** : titre « Creation de site vitrine a Avignon (Vaucluse) | Esquisse Web » (539 px), meta « Creation de site vitrine a Avignon et dans le Vaucluse : page unique, 5 a 8 pages ou rendez-vous en ligne. Delais, inclus et diagnostic gratuit. » (874 px), mot-cle « creation site vitrine Avignon » ; h1 garde (titre des cartes), ville et mot-cle dans titre, meta et accroche ; 5 questions propres (balisage FAQPage). Ton : phrases completes, « je », pas de formule a virgule. **Boutique en ligne validee le 2026-12-22** : titre « Creation de boutique en ligne a Avignon | Esquisse Web » (500 px, « (Vaucluse) » ecarte a 601 px), meta « … paiement securise, livraison par zone, sans abonnement. Diagnostic gratuit. » (857 px), mot-cle « creation boutique en ligne Avignon ». Faits valides par l'utilisateur : livraison par zones simples comprise des la formule Boutique (la grille interne la classe en sur-mesure : il s'agit des zones de WooCommerce) ; **pas de nombre de produits** (il prepare les modeles et les premiers produits, le client ajoute la suite) ; Pro = filtres, compte client, export des commandes, bandeaux de promotion programmes et cibles (pages, groupes de produits : developpement sur mesure), alerte de stock bas ; paiement Stripe, PayPal ou solution de la banque ; il ne redige ni CGV ni mentions legales (le client fournit, il integre) mais previent des cookies et donnees selon les outils installes. Questions choisies d'apres une recherche (FAQ de prestataires, service-public) : prix sans chiffre, delai, WooCommerce ou Shopify, nombre de produits, obligations legales.
- **Pas de ville dans les textes visibles des services** (decision de l'utilisateur, 2026-12-22) : « a Avignon comme dans le Vaucluse » repete dans chaque accroche sonnait ecrit pour les mots-cles. La ville reste dans le titre SEO, la meta et le mot-cle ; le chapo de la page Services garde seul la zone. Accroches de Site vitrine (« quand on cherche votre metier pres de chez vous ») et Boutique en ligne corrigees, question 3 de Site vitrine (« comme « plombier pres de chez moi » »).
- **Suivi et maintenance** (valide le 2026-12-22, fiche Notion « Valide ») : titre « Maintenance de site WordPress a Avignon | Esquisse Web » (522 px), meta sans ville « Maintenance de votre site WordPress : mises a jour, sauvegardes, correctifs et petites retouches, sans engagement. Diagnostic gratuit. » (838 px), mot-cle « maintenance site WordPress Avignon » (requete peu disputee en local : annuaires, marche public). Faits : sauvegardes automatiques par UpdraftPlus dans toutes les formules, plus celle de l'hebergeur s'il le permet ; preavis de 30 jours (a mettre en FAQ, pas dans l'accroche). Formules validees le 2026-12-22 (titre « Choisissez le suivi *qui convient a votre site.* », une phrase « pour qui » par formule) ; **prix « Forfait mensuel »**, seule exception a « Sur devis » : les formules de maintenance ont un prix fixe, sans montant affiche. Inclus : mises a jour (WooCommerce compris), sauvegardes automatiques, correctif, devis avant intervention ; engagement et hebergement gere sortis de l'inclus vers la FAQ. 5 questions (recherche : FAQ de freelances, guides de contrat, guides d'hebergeurs) : pourquoi, prix sans chiffre, panne ou piratage, arreter, hebergement. **Piratage** : la reponse s'arrete a la remise en ligne depuis une sauvegarde saine ; l'utilisateur refuse toute mention de devis (hors CGV, traite au cas par cas avec le client) pour ne pas donner l'image d'une facturation a chaque pepin. Remise des acces en fin de contrat : non confirmee, non ecrite.
- **Une seule meta description par page** (`Seo\DescriptionUnique`) : Hello Elementor imprimait la sienne (extrait) en plus de celle de Yoast ; elle n'est plus imprimee que la ou Yoast n'en a pas (repli). Limite : si la sortie de Yoast etait coupee, plus de description.
- Non fait : donnees structurees `LocalBusiness` / `ProfessionalService` (Yoast gratuit ne les produit pas ; un service du theme via `wpseo_schema_graph` le pourrait) ; fiche Google Business Profile (premier levier local, hors site).

## Fichiers et fonctions

- `src/Elementor/Widgets/Hero.php` — h1 de l'accueil (`accroche()`), voir [[hero-accueil]].
- Le reste est **en base**, hors depot : meta `_yoast_wpseo_title`, `_yoast_wpseo_metadesc`, `_yoast_wpseo_focuskw` de la page 62 ; options `blogname`, `site_icon`, `wpseo_titles` (`website_name`, `company_*`) ; `post_excerpt` des services 113 / 114 / 115 ; textes Elementor de la page 62 (Services, Methode, Realisations, A propos) et du template Footer (6, appel).
- `src/Seo/DescriptionUnique.php` (`helloEnRepli()`) — filtre `hello_elementor_description_meta_tag`.
- `src/Support/BalisageFaq.php (`ajouter()`), `src/Elementor/FaqBalisee.php`, `src/Services/Questions.php`, `src/Realisations/Questions.php` — balisage FAQPage sur `wpseo_schema_webpage` ; questions par `Support\Accordeon::valides()`, reponses filtrees comme l'accordeon les rend.
- Page Services, en base : page 119 (textes Elementor, widget `esw-faq` a 8 questions), metas Yoast de la 119, champs des services 113-116 (`update_field`), alt du media 112.
- Source des textes : Notion, page « Contenus du site Esquisse Web — atelier de reecriture », base « Pages du site » (une fiche par page, section « Proposition », colonnes Titre SEO / Meta description).

## Points de vigilance

- **Tout ce contenu vit dans la base locale** : a reporter en preprod (export de la base ou des pages), ou a refaire. Les scripts d'ecriture (`Document::save()`, `--user=1`) etaient jetables.
- Le texte « Developpeur web » reste le libelle de metier (presentation, articles) ; ne pas le remettre en h1.
- Ecrire une meta Yoast par `update_post_meta()` suffit en local (titre et description servis aussitot) ; si Yoast ne la reprend pas ailleurs (indexables), passer par l'editeur.
- Les cartes services sont des extraits de fiches : les modifier change aussi les « autres services » des pages de service.
- **FAQPage, un seul par page** : trois filtres sur `wpseo_schema_webpage`, le premier qui pose `mainEntity` l'emporte. `Realisations\Questions` et `Services\Questions` a la priorite 10, `Elementor\FaqBalisee` a 20 (repli). `FaqBalisee` sort sans decoder si `"esw-faq"` n'est pas dans `_elementor_data` brut ; un widget dans un template ou en widget global n'est pas lu, un widget masque a une largeur reste balise.
- Le texte balise doit rester celui de la page : `name` = question aux entites decodees sans balise, reponse en texte seul echappee sur `< > &` seulement (apostrophes lisibles), avec balises par le meme `wp_kses` que l'accordeon.
- **A faire** : Projet sur mesure (sans ville dans ses textes visibles) ; puis la page Blog (titre et meta proposes le 2026-12-22, a revalider). La page Blog n'a **aucune** meta description. Rediger et publier pour de vrai l'article « WooCommerce ou Shopify » (post 134, contenu de maquette) : la question 3 de Boutique en ligne y renvoie sans lien, ajouter le lien une fois l'article ecrit.

## Tests

- 2026-12-22 : graphe Yoast servi (`curl` + lecture du JSON-LD) — `/services/` WebPage + FAQPage 8 questions, page projet 8 questions, accueil et page d'un service sans question propre : aucun `mainEntity`. PHPCS. Non verifie : validateur de resultats enrichis de Google (site local).
- 2026-12-14 : HTML servi de l'accueil (`curl`) — `<title>`, meta description, un seul h1, h2 / h3 attendus, schema `Organization` avec nom et logo, `<link rel="icon">` 32 / 192 / 180. Aucun test automatise.

## Journal

> Entrees en ajout, la plus recente en premier. Au-dela de 250 lignes, de 15 ko ou de 10 entrees, le
> journal ancien s'archive dans `archives/<fiche>-journal.md` (voir `09-memoire.md`).

### 2026-12-22 — evolution (pages de service, meta unique)

Site vitrine valide et reporte (Yoast, champs du service 113, 5 questions). Les pages servaient deux meta description (Hello + Yoast). **Solution** : `Seo\DescriptionUnique`, Hello en repli seulement ; revue WordPress : sortie avant Yoast hors contenu singulier, appel protege par `try`.

### 2026-12-22 — evolution (page Services)

Textes valides section par section dans Notion puis reportes (page 119 par `Document::save()`, services 113-116 par `update_field`, Yoast, alt du media 112). Balisage FAQPage generalise (`Support\BalisageFaq`, trois appelants). Livraison par zone tranchee : zones d'expedition WooCommerce dans la boutique standard (carte de l'accueil gardee), livraison locale par secteur au sur-mesure.
**Difficulte** : pas d'outil de mesure de pixels pour les titres et metas (ni Pillow ni fontTools). **Solution** : lecture directe de `cmap` / `hmtx` d'`arial.ttf` en Python (script jetable).
**Difficulte** (revue) : le balisage retirait les balises d'une reponse que la page affiche echappee, et la question entrait brute dans le JSON-LD. **Solution** : memes filtres que l'accordeon (`Accordeon::reponse()` pour `wp_kses`, echappement `< > &` sans les apostrophes), question decodee et sans balise ; `FaqBalisee` en priorite 20 et sortie anticipee sur la meta brute.

### 2026-12-14 — creation (accueil)

Etude des requetes locales, h1 de l'accueil, textes valides dans Notion reportes (hero, Services, Methode, Realisations, carte Projet sur mesure, A propos, appel du pied de page), titre et meta Yoast, nom du site, organisation et logo, favicon relie.

**Difficulte** : pas de volumes de recherche (outil web US, pas de Keyword Planner ni de Search Console) ; un titre de 70 caracteres et une meta de 165, coupes par Google ; un favicon importe mais jamais relie (`site_icon` a 0, personnalisateur non publie).
**Solution** : positionnement deduit de qui se classe sur chaque requete ; longueurs mesurees en pixels avec la chasse d'Arial (Pillow absent) ; `site_icon` pose a 185. A refaire avec les requetes reelles de la Search Console d'esquisse-web.fr si elles existent.
