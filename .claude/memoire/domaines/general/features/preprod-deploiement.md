# Preprod OVH et deploiement du theme

**Domaine** : general · **Creee** : 2026-12-25 · **Derniere intervention** : 2026-12-28

> Une fonctionnalite n'a **qu'une seule fiche** sur toute la vie du projet. Une nouvelle
> intervention sur le meme sujet enrichit celle-ci : la tete est reecrite, le journal recoit
> une entree. On ne cree jamais de seconde fiche.

## Objectif metier

Une copie du site sur `https://staging.esquisse-web.fr`, fermee par mot de passe et jamais indexee, pour juger le rendu (telephone compris) avant la mise en ligne. Le code du theme y arrive seul a chaque fusion sur `staging` ; `main` envoie vers la production.

## Decisions en vigueur

- **Deploiement par GitHub Actions** (`deploiement.yml`), en SFTP : `staging` vers la preprod, `main` vers la production, dossiers ecrits en dur. Theme seulement : textes, images et reglages vivent en base et se modifient sur la preprod.
- **Liste blanche** : `*.php` de la racine (gabarits), `style.css`, `assets/`, `src/`, `vendor/` reduit a l'autoloader.
- **Hote et utilisateur en secrets** de l'environnement `preprod` (depot public), cle dediee au workflow, environnement reserve a `staging`.
- **Une branche par modification, partie de `main`**, fusionnee dans `staging`, puis la meme dans `main` (methode : `05-git-versioning.md` du kit). `staging` n'exige pas de branche a jour, et GitHub ne supprime plus les branches fusionnees.
- **Production ouverte le 2026-12-27** : chaque fusion dans `main` part sur `esquisse-web.fr` (`PROD_ACTIVE` a `oui`, secrets `PROD_SFTP_HOTE`, `PROD_SFTP_UTILISATEUR`, `PROD_SSH_KEY`, cle limitee au SFTP). Ne plus jamais restaurer la preprod par-dessus : le contenu se modifie sur chaque site.
- **Controle final sur de vraies pages** : `wp-cron.php` repond 200 avant de charger WordPress, il ne prouve rien.
- **Protection** : `.htaccess` (mot de passe demande en HTTPS seulement, `noindex`), fichier de mots de passe hors de la racine web, `wp-cron.php` et `/.well-known/` exemptes. Mu-plugin `esw-preprod.php` sur le serveur : `blog_public` force a 0, mots de passe d'application coupes ; actif seulement si `WP_ENVIRONMENT_TYPE` vaut `staging`.
- **Coupes sur la preprod** : comptage Matomo, sauvegardes planifiees d'UpdraftPlus (meme Google Drive que le local).
- **Cache des pages : WP Super Cache**, methode Essentiel, coupe pour les utilisateurs connectes et les adresses a parametres, vide a chaque publication, en-tetes HTTP gardes (ceux de `Hardening` viennent de PHP). Le deploiement vide le dossier du domaine apres l'envoi. **Politique de confidentialite jamais en cache** (`src/Confidentialite.php`) : la case de refus de Matomo change selon le visiteur (« Ne pas me suivre », refus deja donne).
- **Cache du navigateur** dans le `.htaccess` : CSS et JS versionnes et polices un an, CSS et JS sans version un jour, images six mois.
- **WP-CLI sur la preprod : `node bin/wp.mjs`**, par SSH, reglages dans `.wp-staging.json` (hors Git). Refuse tout site qui ne se declare pas `staging` a la bonne adresse. Lecture seule par defaut, session MySQL comprise ; `--ecrire` copie d'abord la base dans `~/esw-sauvegardes/` et se demande avant. Mode d'emploi : `mise-en-ligne-wordpress.md` du kit.
- Ecarte : bouton Git d'OVH — il relie le depot a la racine d'un site, or le depot n'est que le theme.

## Fichiers et fonctions

- `.github/workflows/deploiement.yml` — paquet, envoi, controle des pages.
- `bin/wp.mjs` — WP-CLI, preprod ou local.
- Hors depot : `preprod-ovh/` a la racine du site Local (`.htaccess`, outil de creation du mot de passe).

## Points de vigilance

- `mirror --delete` : tout fichier pose a la main dans le theme de la preprod disparait au deploiement suivant.
- Changer le mot de passe de la preprod oblige a refaire le secret `PREPROD_HTTP_AUTH`, sinon le controle final echoue (l'envoi, lui, a eu lieu).
- Une image remplacee sous le meme nom reste six mois chez un visiteur deja venu : changer le nom du fichier.
- `lftp` : `glob --not-exist` renvoie toujours une erreur ; la presence du cache se lit dans la liste du dossier.
- Apres un changement de `render()` d'un widget, vider le cache d'Elementor sur la preprod (Elementor › Outils), puis celui des pages.
- **Vidage du cache : renommer le dossier, puis le supprimer**. Le 2026-12-27, la suppression sur place, pendant une visite, a laisse une fiche `meta-wp-cache-*` sans sa page : accueil blanc (200, 0 octet) une minute en production. Remede : supprimer la fiche orpheline.
- Le serveur coupe parfois la premiere connexion SSH et limite les processus : reessayer, deux envois en parallele au plus.
- **Reste apres la mise en ligne** : en-tete HSTS, a poser quand le site aura tourne quelques jours sans souci.

## Tests

- 2026-12-25 : douze pages generees sur le serveur sans erreur ni fichier manquant ; 401 sans mot de passe ; formulaire, Turnstile, courriel et WhatsApp verifies par l'utilisateur.

## Journal

> Entrees en ajout, la plus recente en premier. Au-dela de 250 lignes, de 15 ko ou de 10 entrees, le
> journal ancien s'archive dans `archives/<fiche>-journal.md` (voir `09-memoire.md`).

### 2026-12-27 — evolution

Branche `staging` creee pour la preprod, `main` reservee a la production. Sur la preprod : Contact Form 7 6.2.7, Angie et Widgets for Google Reviews desactives (aucun contenu ne les utilisait) ; huit pages rendues sans erreur ensuite. Controle de securite des changements depuis le 2026-12-26 : rien a corriger. Ecarte : faire partir le travail de `staging` et la copier dans `main`, qui aurait emporte des essais non valides.

### 2026-12-26 — evolution

Mesure Lighthouse de la preprod (mediane de trois passages) : 95 a 99 en ordinateur, 95 a 98 en mobile, sauf Realisations a 82. Serveur entre 1,2 et 1,4 s sans cache. Ajoutes : cache des pages et son vidage au deploiement, durees de cache du navigateur, image de tete de Realisations en WebP (piece jointe 310, 559 Ko a 50 Ko en mobile), en base sur la preprod seulement.

**Reste** : remesurer avec le cache, controler les en-tetes et le formulaire sur une page servie par le cache.

### 2026-12-25 — creation

Preprod installee (fichiers, base, adresses remplacees par WP-CLI) et workflow de deploiement ecrit.

**Difficulte** : le gabarit du kit n'envoyait que `functions.php` a la racine, et controlait `wp-cron.php`.
**Solution** : tous les `.php` de la racine, controle d'une page par gabarit.
