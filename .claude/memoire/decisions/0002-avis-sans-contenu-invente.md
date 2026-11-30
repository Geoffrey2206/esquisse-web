# 0002 — Section avis construite, sans aucun avis invente

**Statut** : remplace par 0004 · **Date** : 2026-11-29

> Un ADR **ne s'enrichit pas**. S'il est remis en cause, en ecrire un nouveau et passer
> celui-ci en `**Statut** : remplace par NNNN`.

## Contexte

La maquette d'accueil montre cinq avis signes « Prenom N. » et une note « 4,9 sur 12 avis Google » : ce sont des contenus de demonstration, aucun n'est reel. Publier de faux avis est une pratique commerciale trompeuse, et la charte impose l'exactitude absolue. L'utilisateur va creer une fiche Google Business Profile pour recueillir de vrais avis.

## Options

1. **Ne pas construire la section** — rien a cacher, mais tout est a refaire a l'arrivee des avis.
2. **Construire la section, masquee tant qu'elle est vide** — prete le jour ou les avis existent.
3. **Publier les avis de la maquette** — exclu.

## Decision

Option 2. La section existe, sans aucun avis par defaut ; elle ne s'affiche pas tant qu'aucun avis reel n'est saisi. Ni la note moyenne ni le nombre d'avis ne sont ecrits en dur : ils sont saisis ou calcules a partir des avis reels.

## Consequences

- Jamais de citation, de nom, de note ou de compteur de demonstration en base ni dans le code, y compris en valeur par defaut d'un widget.
- Les liens « Lire tous les avis » et « Laisser un avis » attendent l'URL de la fiche Google Business.
- A rouvrir quand la fiche existe : saisie manuelle des avis ou recuperation automatique (API Google Places, avec sa cle et ses conditions d'affichage).
