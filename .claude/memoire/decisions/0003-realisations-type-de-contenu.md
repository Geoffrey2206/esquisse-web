# 0003 — Réalisations en type de contenu, champs en ACF déclarés dans le code

**Statut** : accepte · **Date** : 2026-11-29

> Un ADR **ne s'enrichit pas**. S'il est remis en cause, en ecrire un nouveau et passer
> celui-ci en `**Statut** : remplace par NNNN`.

## Contexte

La maquette montre les réalisations à trois endroits : le ruban de l'accueil, la page « Réalisations » (liste) et une page par projet. Chaque projet porte un nom, une description courte, une photo, un type (site vitrine, boutique, application web), un contexte (refonte, projet démo), deux ou trois points forts et ses technologies. Les autres sections de l'accueil (services, méthode) stockent leur contenu dans les réglages de leur widget.

## Options

1. **Répéteur du widget** : comme services et méthode, rapide, mais le contenu serait ressaisi pour la page Réalisations et les pages projet, et deux saisies finissent par diverger.
2. **Type de contenu, champs en boîte maison** : une seule saisie, mais nonce, droits et sauvegarde à écrire et maintenir pour quatre champs.
3. **Type de contenu, champs en ACF (gratuit)** : une seule saisie, l'interface de champs est celle d'une extension maintenue.

## Decision

Option 3, choisie par l'utilisateur (type de contenu) puis par l'installation d'ACF.

- Type `esw_realisation` (adresse `/realisations/{slug}/`, sans archive : la liste sera une page Elementor), taxonomies `esw_type_realisation` et `esw_technologie` (filtres futurs de la page Réalisations), le reste en champs.
- Le cœur porte ce qu'il sait porter : titre = nom, extrait = description, image mise en avant = photo, attribut « Ordre » = rang.
- Le groupe de champs ACF est **déclaré en PHP** (`acf_add_local_field_group`) : versionné, identique partout, rien à synchroniser en base.
- Le site **lit par `get_post_meta()`**, jamais `get_field()` : ACF ne sert qu'à l'édition. Désactivé, la saisie disparaît mais l'affichage reste.

## Consequences

- ACF devient une dépendance d'édition du site (à installer en préproduction et en production).
- Les widgets qui montrent des réalisations ne sont pas mis en cache (`is_dynamic_content()` laissé à vrai) : leur rendu suit le contenu, pas leurs réglages.
- Les pages projet existent dès maintenant (gabarit du thème parent) mais restent à concevoir ; la page Réalisations aussi.
- À rouvrir si ACF Pro est adopté (répéteur pour des galeries de projet) ou si les pages projet passent en Elementor (prise en charge du type de contenu dans les réglages d'Elementor).
