# Preprod OVH et deploiement du theme

**Domaine** : general · **Creee** : 2026-12-25 · **Derniere intervention** : 2026-12-25

> Une fonctionnalite n'a **qu'une seule fiche** sur toute la vie du projet. Une nouvelle
> intervention sur le meme sujet enrichit celle-ci : la tete est reecrite, le journal recoit
> une entree. On ne cree jamais de seconde fiche.

## Objectif metier

Une copie du site sur `https://staging.esquisse-web.fr`, fermee par mot de passe et jamais indexee, pour juger le rendu (telephone compris) avant la mise en ligne. Le code du theme y arrive seul a chaque fusion sur `main`.

## Decisions en vigueur

- **Deploiement par GitHub Actions** (`deploiement.yml`), en SFTP, dossier de la preprod ecrit en dur. Theme seulement : textes, images et reglages vivent en base et se modifient sur la preprod.
- **Liste blanche** : `*.php` de la racine (gabarits), `style.css`, `assets/`, `src/`, `vendor/` reduit a l'autoloader.
- **Hote et utilisateur en secrets** de l'environnement `preprod` (depot public), cle dediee au workflow, environnement reserve a `main`.
- **Controle final sur de vraies pages** : `wp-cron.php` repond 200 avant de charger WordPress, il ne prouve rien.
- **Protection** : `.htaccess` (mot de passe demande en HTTPS seulement, `noindex`), fichier de mots de passe hors de la racine web, `wp-cron.php` et `/.well-known/` exemptes. Mu-plugin `esw-preprod.php` sur le serveur : `blog_public` force a 0, mots de passe d'application coupes ; actif seulement si `WP_ENVIRONMENT_TYPE` vaut `staging`.
- **Coupes sur la preprod** : comptage Matomo, sauvegardes planifiees d'UpdraftPlus (meme Google Drive que le local).
- Ecarte : bouton Git d'OVH — il relie le depot a la racine d'un site, or le depot n'est que le theme.

## Fichiers et fonctions

- `.github/workflows/deploiement.yml` — paquet, envoi, controle des pages.
- Hors depot : `preprod-ovh/` a la racine du site Local (`.htaccess`, outil de creation du mot de passe).

## Points de vigilance

- `mirror --delete` : tout fichier pose a la main dans le theme de la preprod disparait au deploiement suivant.
- Changer le mot de passe de la preprod oblige a refaire le secret `PREPROD_HTTP_AUTH`, sinon le controle final echoue (l'envoi, lui, a eu lieu).
- Apres un changement de `render()` d'un widget, vider le cache d'Elementor sur la preprod (Elementor › Outils).
- Le serveur coupe parfois la premiere connexion SSH et limite les processus : reessayer, deux envois en parallele au plus.
- **A la mise en ligne** : retirer la protection et le `noindex`, `WP_ENVIRONMENT_TYPE` a `production`, relancer les sauvegardes, activer Matomo, declarer le domaine dans Turnstile. Reste `admin_email`, encore fictif.

## Tests

- 2026-12-25 : douze pages generees sur le serveur sans erreur ni fichier manquant ; 401 sans mot de passe ; formulaire, Turnstile, courriel et WhatsApp verifies par l'utilisateur.

## Journal

> Entrees en ajout, la plus recente en premier. Au-dela de 250 lignes, de 15 ko ou de 10 entrees, le
> journal ancien s'archive dans `archives/<fiche>-journal.md` (voir `09-memoire.md`).

### 2026-12-25 — creation

Preprod installee (fichiers, base, adresses remplacees par WP-CLI) et workflow de deploiement ecrit.

**Difficulte** : le gabarit du kit n'envoyait que `functions.php` a la racine, et controlait `wp-cron.php`.
**Solution** : tous les `.php` de la racine, controle d'une page par gabarit.
