# Page 404 (page introuvable)

**Domaine** : mise-en-page · **Creee** : 2026-12-24 · **Derniere intervention** : 2026-12-24

> Une fonctionnalite n'a **qu'une seule fiche** sur toute la vie du projet. Une nouvelle
> intervention sur le meme sujet enrichit celle-ci : la tete est reecrite, le journal recoit
> une entree. On ne cree jamais de seconde fiche.

## Objectif metier

Une adresse inexistante affichait la 404 nue d'Hello, sans lien pour repartir. Piste C « Le fil de l'esquisse », retenue parmi trois : la carte sombre de l'accueil et un seul trait orange qui dessine « 404 ». Maquette : https://claude.ai/artifact/MZ7Ahb2XEF9wZrncXwuVLT (`project/Fil.dc.html`). Textes, photo, bouton et liens se modifient dans Elementor.

## Decisions en vigueur

- `404.php` rend le template Elementor « Page 404 » (ID 236 en local) dans un `<main>` ; il contient le seul widget « Page introuvable (404) ».
- Le lien se fait par le **titre** du template, comme Header et Footer. Template absent : titre, lien vers l'accueil, en-tete ordinaire.
- En-tete transparent par le filtre `esw_header_sur_hero` (nouveau, pendant de `esw_footer_sans_appel`) : une 404 n'a pas de reglages de page. Seulement si le template contient le widget : sur une page claire, l'en-tete creme serait illisible.
- Titre efface dans Elementor : le titre d'origine revient (h1 de la page).
- Bouton sans second texte : `bouton-appel.css` garde alors le premier au survol, en encre sur l'orange.
- Trace = un `<path>` fixe, anime une fois en CSS (3,2 s, sous les 5 s de WCAG 2.2.2). Aucun script. Sans animation, le dessin est complet.
- Largeur du dessin `min( largeur de carte, 132svh )` : le bouton reste visible sur un portable a ecran bas. Le chemin se prolonge hors cadre pour atteindre les bords.
- Photo a 6 % d'opacite sur le voile : au-dela, le texte de l'ecran photographie se lit derriere le trait.

## Fichiers et fonctions

- `404.php`, `src/Introuvable.php` — `rendre()` (template ou repli), `headerSurHero()`, `enqueueStyles()`
- `src/Elementor/Widgets/PageIntrouvable.php` — controles, `TRACE`, `titre()`, `photo()`, `liens()`
- `assets/css/components/page-introuvable.css`
- `src/SiteHeader.php` — filtre `esw_header_sur_hero`

## Points de vigilance

- **A refaire en preprod** (en base, hors depot) : le template « Page 404 » (conteneur pleine largeur sans rembourrage, widget, photo « bureau ») et le titre Yoast des 404, « Page introuvable %%sep%% %%sitename%% » (il etait en anglais).
- Les textes affiches sont les `default` du widget tant qu'ils ne sont pas saisis dans Elementor.
- Modifier `TRACE` : garder les poignees alignees aux raccords, et le depart de l'animation (`stroke-dashoffset: 82`) depend de la longueur hors cadre.

## Tests

- 2026-12-24, Chrome headless, 2560 × 1080, 1440 × 900, 1366 × 650, 390 × 844, 360 × 640 : aucun debordement, bouton dans l'ecran partout. Trait en cours de dessin a 0,9 s et complet a 5 s. Statut HTTP 404, un seul h1, `noindex`. Repli teste template en brouillon. En-tetes de l'accueil et de Contact inchanges. PHPCS propre.
- Survol du bouton mesure sur la 404 (texte visible) et sur le pied de page (second texte inchange).
- A 1366 × 650, les trois liens passent sous la ligne de flottaison : laisse, le menu mene aux memes pages.
- Non verifie : Firefox, Safari, edition dans Elementor, lecteur d'ecran, vrai telephone.

## Journal

### 2026-12-24 — Creation

Premiere version livree d'apres la piste C.

- **Difficulte** : a 1366 × 650, le dessin en pleine largeur poussait le bouton sous l'ecran. Reduit en `svh`, le trait n'atteignait plus les bords de la carte, et des segments ajoutes au bout faisaient un coude visible.
- **Solution** : premier et dernier segments redessines d'un seul arc, loin hors du cadre, coupes par la carte.
- **Trouve en revue** : le bouton perdait son texte au survol, la pilule d'appel supposant toujours un second texte. Corrige dans la feuille partagee, pas dans le widget.
