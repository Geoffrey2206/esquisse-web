# 0001 — Animations de la maquette en widgets Elementor maison

**Statut** : accepte · **Date** : 2026-11-29

> Un ADR **ne s'enrichit pas**. S'il est remis en cause, en ecrire un nouveau et passer
> celui-ci en `**Statut** : remplace par NNNN`.

## Contexte

La maquette d'accueil (`Accueil v5`) repose sur des animations pilotees par le defilement : contour du bouton du hero trace avec un compteur, roue de la methode en position collante, carrousel des realisations, portrait revele, carrousel d'avis. Elementor gratuit ne sait produire aucune de ces structures (pas de Motion Effects ni de widgets Pro). Le contenu doit pourtant rester modifiable dans Elementor.

## Options

1. **Widgets de base Elementor, animations simplifiees** — aucun code a maintenir, mais l'identite de la maquette est perdue.
2. **HTML et JS ecrits en dur dans le theme** — fidele a la maquette, mais textes et images ne sont plus editables dans Elementor.
3. **Widgets Elementor maison** — l'animation vit dans le theme ; textes, images et liens sont des controles du widget.

## Decision

Option 3, validee par l'utilisateur. Elle est la seule qui tienne a la fois la fidelite a la maquette et la regle du projet : ne pas coder en dur ce qui doit rester editable. Un widget n'est cree que quand Elementor gratuit ne sait pas produire la structure ; le reste reste en widgets de base.

## Consequences

- Chaque widget est un service du theme (`src/`), avec son CSS et son JS charges seulement sur les pages qui l'utilisent.
- Les animations respectent `prefers-reduced-motion` : etat final affiche sans mouvement.
- Le contenu reste lisible et indexable sans JS : le JS anime, il ne produit pas le texte.
- Cout accepte : du code a maintenir a chaque version majeure d'Elementor (API des widgets).
- A rouvrir si Elementor Pro est un jour adopte, ou si un widget n'a plus de controle editable utile.
