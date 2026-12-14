# 0004 — Section avis visible sans avis, avec un texte d'attente

**Statut** : remplace par 0009 · **Date** : 2026-11-30

> Un ADR **ne s'enrichit pas**. S'il est remis en cause, en ecrire un nouveau et passer
> celui-ci en `**Statut** : remplace par NNNN`.

Remplace l'ADR 0002, dont il reprend tout sauf le masquage de la section vide.

## Contexte

L'ADR 0002 voulait une section avis construite mais masquee tant qu'aucun avis reel n'est saisi. La fiche Google Business Profile existe sans encore aucun avis. L'utilisateur veut voir la section en place sur l'accueil pour en corriger le rendu sans attendre les premiers avis. La regle de fond ne change pas : publier de faux avis est une pratique commerciale trompeuse.

## Options

1. **Masquer la section vide (ADR 0002)** — rien d'incomplet en ligne, mais la mise en page ne se verifie qu'a l'arrivee du premier avis, sur le site public.
2. **Afficher la section avec un texte d'attente** — la section est verifiable tout de suite ; elle annonce des avis qui n'existent pas encore, sans en inventer.
3. **Afficher des avis de demonstration** — exclu.

## Decision

Option 2, a la demande de l'utilisateur. Sans avis valide, l'en-tete (« Avis Google », titre) et le texte « Avis a venir. » s'affichent, sans guillemet decoratif, sans note et sans carrousel. Le texte est un reglage du widget.

Reste en vigueur de l'ADR 0002 : aucun avis, nom, note ou compteur de demonstration, ni en base ni dans le code, y compris en valeur par defaut d'un widget. La note moyenne et le nombre d'avis sont recopies de la fiche Google, jamais calcules sur les seuls avis choisis pour l'accueil (une moyenne d'avis selectionnes tromperait). Les liens vers la fiche ne s'affichent qu'avec leur adresse.

## Consequences

- Les mesures de rendu avec avis se font sur une page de test temporaire, aux textes marques « test », supprimee apres la mesure : jamais sur l'accueil.
- A rouvrir si l'attente dure : retirer la section, ou passer a une recuperation automatique (API Google Places, cle et conditions d'affichage).
