# 0007 — Articles écrits dans Elementor, encadrés par le gabarit du thème

**Statut** : accepte · **Date** : 2026-12-02

> Un ADR **ne s'enrichit pas**. S'il est remis en cause, en ecrire un nouveau et passer
> celui-ci en `**Statut** : remplace par NNNN`.

## Contexte

Les maquettes « Blog » et « Article » dessinent une liste d'articles (à la une, filtres par thème, recherche, grille, pages) et une page d'article : en-tête (thème, titre, chapô, auteur, temps de lecture, image), sommaire collant qui suit la lecture, partage, corps typographié (titres, listes, encadré « À retenir », image légendée, citation), appel, questions fréquentes, « Écrit par », articles liés. Elementor gratuit n'a ni Theme Builder ni widget de liste d'articles (`posts`, `loop-grid` sont des encarts Pro). Les articles sont des `post` WordPress.

## Options

1. **Articles dans Gutenberg**, gabarit du thème : l'éditeur de blocs donne un HTML régulier (sommaire et styles fiables, motif « À retenir »), mais la cliente change d'outil entre pages et articles.
2. **Articles dans Elementor**, gabarit du thème autour du corps : un seul outil pour la cliente ; le thème rend tout ce qui n'est pas le corps et habille les widgets natifs.
3. **Article entier dans Elementor** (Elementor Canvas, chaque page montée à la main) : liberté totale, mais en-tête, sommaire, partage et articles liés à refaire à chaque article, sans Theme Builder pour les factoriser.

## Decision

Option 2, choisie par l'utilisateur.

- Gabarits du thème : `home.php`, `category.php`, `search.php` (listes, `Blog\Archive`) et `single.php` (`Blog\Page`). Seules parties éditables dans Elementor hors corps : les templates « Blog — en-tête » et « Article — appel », trouvés par leur titre.
- Le corps passe par le filtre `the_content` (l'éditeur d'Elementor l'exige). Le sommaire se lit sur le HTML rendu : chaque `<h2>` reçoit un `id` (`Blog\Sommaire`), quel que soit le widget qui l'a rendu.
- `article.css` donne au corps la typographie de la maquette (texte, titres, listes, citation, image et légende) : un article ordinaire n'a rien à régler ; un réglage posé sur un widget passe devant.
- Ce que les widgets natifs ne savent pas rendre d'un geste devient un widget maison (« Encadré « À retenir » ») ; les questions fréquentes reprennent le widget FAQ existant.
- Filtres et recherche côté serveur (adresses par thème, recherche qui recharge) plutôt que le filtre instantané de la maquette, qui ne porterait que sur la page affichée.

## Consequences

- Les questions fréquentes sont dans le corps : elles précèdent l'appel, que la maquette place avant elles.
- Le temps de lecture et l'extrait de repli se comptent sur la copie texte qu'Elementor écrit dans `post_content` à chaque enregistrement : un article jamais enregistré par Elementor (créé par script sans `Document::save()`) a un temps de lecture faux.
- Les images rendues par le thème échappent à l'optimiseur d'images d'Elementor, qui double par ailleurs les attributs déjà posés : les gabarits vident son tampon et lui font voir la photo de tête la première (`Support\ImagePrioritaire`).
- Adresses `/blog/{article}/` : la base des catégories s'écrit `blog/categorie` en entier (une base personnalisée ne reçoit pas le préfixe de la structure). Un article nommé « categorie » ou « page » serait inaccessible.
- À rouvrir si la cliente passe à Elementor Pro (Theme Builder, Loop Grid) ou préfère écrire dans Gutenberg.
