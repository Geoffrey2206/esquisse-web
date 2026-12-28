# Esquisse Web — thème enfant

Site vitrine d'Esquisse Web. <À compléter : ce qui doit rester modifiable dans Elementor sans toucher au code.>

**Stack** : WordPress 6.x · PHP 8.2+ · Hello Elementor + ce thème enfant · Elementor (version : `node bin/wp.mjs plugin list`, jamais écrite ici)
**Préfixe global** : `esw_` / `ESW_` · **Namespace** : `EsquisseWeb\Theme\` → `src/`
**Auteur** : Geoffrey Contat — Esquisse Web

## Méthode

- **La mémoire avant le code** : router par `.claude/memoire/INDEX.md` (injecté au démarrage), puis l'index du domaine, puis la fiche. Un index faux se corrige, il ne se contourne pas.
- **Une fonctionnalité = une session.** Fiche consignée → `/clear`. Ne pas reprendre une session au-delà d'environ 200 k de contexte : chaque appel relit tout.
- **Branches** : le travail part de `main`. PR vers `staging` (préprod), vérification par l'utilisateur, puis la même branche en PR vers `main` (production). Jamais partir de `staging` ni la fusionner dans `main`.

## Périmètre

La racine du projet est ce thème : c'est le seul code sur mesure et le dépôt Git. Le site est autour, hors dépôt :

| Chemin | Contenu |
|---|---|
| `../../../` | racine WordPress — `wp-config.php` |
| `../hello-elementor/` | thème parent |
| `../../plugins/` | extensions |

Cœur, thème parent et extensions : **lecture seule**, ce sont des dépendances réinstallables. Le contenu des pages vit en base (`_elementor_data`), pas dans le dépôt.

## Règles non négociables

- **Préfixe `esw_`** sur tout ce qui vit dans l'espace global : fonctions, hooks, options, transients, métadonnées, constantes, identifiants de scripts et de styles, classes CSS du thème. Les classes PHP passent par le namespace.
- **Assainir en entrée, échapper en sortie**, selon le contexte : `esc_html`, `esc_attr`, `esc_url`, `esc_js`, `wp_kses_post`.
- **`$wpdb->prepare()` systématiquement**, y compris pour un entier. `WP_Query` plutôt qu'une requête brute. Jamais `posts_per_page => -1`.
- **`current_user_can()` en tête de chaque callback admin, AJAX et REST.** Un nonce protège du CSRF, pas des droits.
- **`functions.php` ne fait que démarrer `Theme`.** Le métier vit dans `src/`, un service `Contracts\Hookable` par responsabilité, ajouté à `Theme::boot()`, `declare( strict_types=1 )` en tête.
- **`wp_enqueue_*` versionné et conditionnel**, jamais de `<link>` ni de `<script>` en dur. Jetons dans `assets/css/variables.css`, un fichier par page ou par composant, en **px** comme Elementor.
- **Ne pas coder en dur ce que la cliente doit pouvoir éditer dans Elementor.** Un widget sur mesure pour une *structure* qu'Elementor gratuit ne sait pas produire ; un réglage injecté pour une *apparence* qu'il ne sait pas régler.
- **Écrire dans `_elementor_data` par programme** oblige à purger `_elementor_element_cache` et `_elementor_css` et à remonter `post_modified` — sinon l'ancien rendu reste servi. Préférer `Document::save()` (avec `--user=<ID admin>`).
- **Ne pas écrire de code qui existe déjà** : `/web-core:component-find` d'abord.
- **`modern-web-guidance` : seulement pour un nouveau composant d'interface ou un doute de compatibilité navigateurs**, une ou deux fiches au plus. Jamais pour une retouche de style, de texte ou un correctif ciblé, même si sa description se dit obligatoire. Les conventions du projet priment sur ses exemples. Seule exception à cette limite : l'audit `/web-core:web-audit`, lancé sur demande.
- **Aucune mention d'assistance IA** — commits, PR, commentaires, documentation.

## Sorties volumineuses

Tout ce qui entre dans le contexte est relu à chaque appel.

- `git diff --stat` avant le diff complet ; `grep -n` ou `head` plutôt que `cat`. Jamais de `grep` sans `--include` dans un thème parent ou une extension : leurs CSS et JS minifiés tiennent sur une ligne de plusieurs dizaines de k.
- `wp eval` qui renvoie un JSON filtré, jamais un `_elementor_data` brut.
- Une fiche mémoire se lit jusqu'à `## Journal` ; le journal seulement s'il le faut.
- Captures recadrées sur la zone utile, 800 px de large au plus, jamais relues deux fois.

## Commandes projet

WP-CLI passe par `bin/wp.mjs` : la préprod par SSH dès que `.wp-staging.json` existe (ignoré par Git), le site Local sinon ou avec `--sur=local`. Lecture seule par défaut ; `--ecrire` copie d'abord la base, **et se demande avant**. La production n'est pas accessible.

```bash
composer install                              # après un clone
composer lint                                 # PHPCS ; composer lint-fix pour corriger
node bin/wp.mjs plugin list --update=available
node bin/wp.mjs --ecrire cache flush            # préprod ; en local : --sur=local cache flush
node bin/wp.mjs db export - > ../sauvegarde.sql # hors du thème, jamais commitée
node bin/wp.mjs eval-file bin/elementor-dump.php <page> [classe=… widget=… cles=…]   # jamais le _elementor_data brut
```

Docs du kit : sécurité en 26 points `03-securite-deploiement.md` et mise en production `12-deploiement.md` (plugin `web-core`) ; côté `stack-wordpress`, `wordpress-conventions.md`, **`elementor-gratuit.md` avant toute écriture dans Elementor**, `mise-en-ligne-wordpress.md` pour la préprod.
