# Pages legales (mentions legales, politique de confidentialite, CGV)

**Domaine** : mise-en-page · **Creee** : 2026-12-02 · **Derniere intervention** : 2026-12-02

> Une fonctionnalite n'a **qu'une seule fiche** sur toute la vie du projet. Une nouvelle
> intervention sur le meme sujet enrichit celle-ci : la tete est reecrite, le journal recoit
> une entree. On ne cree jamais de seconde fiche.

## Objectif metier

Les trois pages du menu « Informations legales » du pied de page : `/mentions-legales/` (page 148), `/politique-de-confidentialite/` (page 3, page de confidentialite de WordPress) et `/cgv/` (page 155). Obligations LCEN (editeur, hebergeur) et RGPD (information sur le formulaire de contact), CGV publiques des prestations. Pas de maquette : la maquette ne dessine que les liens du pied de page. La cliente modifie le texte dans Elementor, section par section, sans code.

## Decisions en vigueur

- **Pages Elementor simples** (choix de l'utilisateur, plutot que le gabarit d'article avec sommaire) : conteneur d'en-tete boxed 820 (padding de l'en-tete de la page Services), en-tete de section natif (`esw-entete-section esw-apparition` : surtitre « Informations legales », h1 avec `<em>`, chapeau avec la date de mise a jour) ; puis conteneur boxed 820 `esw-texte-legal`, ecart 48, **un widget Editeur de texte par section**, son `h2` saisi dans l'editeur, le widget nomme dans le navigateur (`_title`). `hide_title`, pied de page avec appel.
- **Mise en forme par la feuille, pas par les reglages** : `texte-legal.css` (marqueur `esw-texte-legal`, `AssetsManager::SECTIONS`) donne 19 / 18 px, interligne 1,7, h2 teal `clamp(26px, 2.6vw, 34px)`, listes, liens soulignes restes teal au survol (le sauge du kit fait 4,49:1 sur le creme), tableau, `mark`. Ne couvre que les Editeurs de texte : un autre widget pose dans ce conteneur garde le style brut du kit.
- **Repere a completer** : `<mark>[A completer : …]</mark>`, surligne sauge, visible en ligne. Un seul : l'hebergeur (mentions legales).
- **Contenus** :
  - Identite legale (EI Geoffrey-Alexandre Contat, etablissement de Bedarrides, RCS, SIRET, telephone, courriel, TVA art. 293 B) reprise des CGV de reference.
  - **CGV reprises mot pour mot** du document de reference « Conditions Generales de Vente — Esquisse Web », version du 11/11/2026, 16 articles (lien dans le skill `esquisse-web-devis`). Le site ne suit pas le document : toute nouvelle version se reporte a la main dans Elementor.
  - Politique redigee d'apres ce que le site fait : formulaire (champs, finalite, base legale 6.1.b ou 6.1.f, pas de stockage en base, echanges conserves 3 ans apres le dernier contact, factures 10 ans), Turnstile (6.1.f, Cloudflare, DPF), cookies, journaux de l'hebergeur (un an au plus), droits et CNIL, securite.
- **Pas de bandeau cookies** (ADR 0008) : aucun traceur, aucune ressource tierce chargee, aucun cookie pose pour un visiteur.
- **Menu « Informations legales »** : liens personnalises convertis en elements de page (suivent un changement d'adresse, `aria-current` dans le pied de page). Libelle « CGV » garde.
- **Note du formulaire CF7 72** : lien relatif `/politique-de-confidentialite/` (site a la racine du domaine, le lien survit aux migrations), style dans `contact-formulaire.css` (sauge pale souligne sur le teal, 4,66:1, focus creme).
- **Page 3 reutilisee** : brouillon de confidentialite par defaut de WordPress, publie sous son slug ; son texte suggere est remplace. `wp_page_for_privacy_policy` = 3 (lien sur `wp-login.php`, `rel="privacy-policy"`).
- Ecartes : gabarit d'article avec sommaire (choix de l'utilisateur) ; un widget Titre + un Editeur par section (deux fois plus de widgets) ; lien de la note CF7 par marqueur remplace par `get_privacy_policy_url()` (code pour un risque de renommage du slug, meme parti que `LienService::PAGE`).

## Fichiers et fonctions

- `assets/css/components/texte-legal.css` — typographie du texte legal, `mark`, tableau.
- `src/AssetsManager.php` — entree `esw-texte-legal` de `SECTIONS`.
- `assets/css/components/contact-formulaire.css` — lien de `.esw-form__note`.
- Contenu en base : pages 148, 3, 155 ; menu « Informations legales » ; gabarit CF7 72. Pose par script jetable (`Document::save()`, `--user=1`), hors depot : en preprod, les pages suivent l'export de la base, ou se recreent depuis ce texte.

## Points de vigilance

- **Avant la mise en ligne** :
  - **Hebergeur** a renseigner (nom, adresse, telephone ; LCEN art. 6-III) dans les mentions legales, et a nommer comme destinataire dans la politique avec le pays des serveurs. Chercher `<mark` dans `_elementor_data` : aucun repere ne doit partir en ligne.
  - **Turnstile** : la politique le declare, il n'est pas branche (aucune cle). Le brancher (cles, integration CF7, « Tester », envoi REST sans jeton refuse) **ou** retirer le paragraphe. Apres branchement, revoir cookies, stockage local et requetes tierces sur `/contact/`, et completer la section « Cookies » si besoin.
  - **HTTPS** : `home` et `siteurl` en `https://`, `FORCE_SSL_ADMIN` ; la politique affirme le HTTPS.
  - **`admin_email`** = `contact@esquisse-web.fr` : destinataire des demandes (`[_site_admin_email]`).
- **Duree de 3 ans** : rien ne l'applique, les demandes ne vivent que dans la boite de reception. Purge annuelle des echanges de plus de 3 ans a faire a la main.
- **Tout tiers ajoute rouvre la decision du bandeau** (ADR 0008) : mesure d'audience, video YouTube, carte Google, widget d'avis. Le widget Elementor de `wp-reviews-plugin-for-google` (Trustindex, actif mais inutilise) charge un script de `cdn.trustindex.io` des qu'il est pose : la cliente peut le faire seule. Le desactiver s'il ne sert pas.
- Le lien relatif de la note CF7 et des mentions legales casse si le slug `politique-de-confidentialite` change (le menu, lui, suit).
- Les dates « Derniere mise a jour : 2 decembre 2026 » sont du texte, a changer a la main.
- Le script emoji de WordPress (`print_emoji_detection_script`) reste actif : requete possible vers `s.w.org` si le navigateur ne sait pas afficher un emoji. La politique ne dit « aucun tiers » que pour les polices ; a retirer si on veut l'affirmer partout.
- Pas de limitation des tentatives de connexion : la politique ne promet plus que « identifiant et mot de passe ».

## Tests

- Pas de test automatise. PHPCS. Pages `/mentions-legales/`, `/politique-de-confidentialite/`, `/cgv/`, `/contact/` en 200 ; feuille chargee sur les trois pages seulement ; pas de titre Hello en double.
- Mesure le 2026-12-02 en Chrome headless (agent render-inspector) a 1440 et 390 : `scrollWidth` egal a la fenetre ; h1 non recouvert par le header ; texte 19 / 18 px, h2 34 / 26 px teal (la feuille gagne sur le kit) ; tableau des CGV 820 / 350 sans debordement ; `mark` fond `#C9D1A5`.
- Audit RGPD (agent security-auditor) : aucun `Set-Cookie` sur huit pages publiques, aucun hote tiers charge, aucun widget Trustindex pose, Google Fonts coupe dans Elementor, pas de Flamingo.
- Non verifie : editeur Elementor (edition d'une section, pose d'un `mark` depuis la barre d'outils), rendu imprime, lecteur d'ecran.

## Journal

> Entrees en ajout, la plus recente en premier. Au-dela de 250 lignes, de 15 ko ou de 10 entrees, le
> journal ancien s'archive dans `archives/<fiche>-journal.md` (voir `09-memoire.md`).

### 2026-12-02 — creation

Trois pages legales en Elementor, feuille `texte-legal.css` par marqueur, menu « Informations legales » converti en elements de page, lien vers la politique sous le formulaire de contact. Pas de bandeau cookies (ADR 0008).

**Difficulte** : pas de maquette ni d'informations legales dans le projet ; la politique, ecrite d'abord en promettant plus que le site ne fait (Turnstile actif, administration « protegee », journaux « duree legale »), a ete corrigee par l'audit.
**Solution** : identite legale et CGV reprises du document de reference du skill devis, un seul repere visible (hebergeur) ; chaque phrase de la politique confrontee a la configuration (cookies, hotes tiers, CF7, options Turnstile), bases legales par traitement, durees chiffrees.

Revue (code, WordPress, audit RGPD) : survol des liens garde en teal, marge haute d'un intertitre en tete annulee, cellules coupables, focus de la note aligne ; politique precisee (champs obligatoires, 6.1.f, factures 10 ans, journaux un an, administration par identifiant et mot de passe). Verifie : la conversion du menu n'a perdu ni classe ni cible. Ecartes : site en sous-dossier (racine du domaine), lien CF7 par filtre (voir decisions), doublon `> :last-child` (les deux selecteurs couvrent les DOM avec et sans `.elementor-widget-container`), feuille d'impression (pas demande). Restent avant la mise en ligne : hebergeur, Turnstile, HTTPS, `admin_email`.
