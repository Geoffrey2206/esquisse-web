# 0009 — Section avis masquee tant qu'aucun avis ne s'affiche

**Statut** : accepte · **Date** : 2026-12-14

> Un ADR **ne s'enrichit pas**. S'il est remis en cause, en ecrire un nouveau et passer
> celui-ci en `**Statut** : remplace par NNNN`.

Remplace l'ADR 0004, dont il reprend tout sauf l'affichage de la section vide.

## Contexte

L'ADR 0004 gardait la section avis visible sans avis, avec « Avis a venir. », pour en verifier la mise en page avant les premiers avis. La mise en page a ete mesuree depuis sur une page de test. La fiche Google n'a toujours aucun avis : un en-tete « Ce que mes clients en disent. » suivi d'un texte d'attente annonce sur l'accueil quelque chose qui n'existe pas. L'utilisateur veut que la section disparaisse tant qu'aucun avis ne s'affiche, et revienne d'elle-meme au premier avis saisi.

## Options

1. **Garder le texte d'attente (ADR 0004)** — rendu verifiable en ligne, mais une section vide sur l'accueil.
2. **Masquer la section, cote serveur** (filtre `elementor/frontend/container/should_render`) — rien dans le HTML, mais Elementor met la page entiere en cache (`_elementor_element_cache`, 24 h) : le filtre resterait fige, la section ne reviendrait pas au premier avis sans purge.
3. **Masquer la section par un marqueur du widget et `:has()`** — le widget Avis est dynamique, rendu a chaque vue : son marqueur suit les avis saisis sans purge. Meme methode que les realisations sans projet.

## Decision

Option 3. Sans avis valide (citation, nom et note), le widget ne rend sur le site qu'un marqueur `esw-avis-absents` (`hidden`), et `.e-con.e-parent:has( .esw-avis-absents )` masque tout le conteneur de premier niveau, en-tete compris. Note et liens ne sont pas rendus non plus. Dans l'editeur, une consigne remplace les avis : la section reste editable. Le reglage « Texte sans avis » est retire.

Reste en vigueur de l'ADR 0002 : aucun avis, nom, note ou compteur de demonstration, ni en base ni dans le code, y compris en valeur par defaut d'un widget. La note moyenne et le nombre d'avis sont recopies de la fiche Google, jamais calcules sur les seuls avis choisis pour l'accueil. Les liens vers la fiche ne s'affichent qu'avec leur adresse.

## Consequences

- La section vide reste dans le HTML (masquee en CSS) : sans `:has()` (navigateurs anterieurs a 2023), elle s'afficherait avec son seul en-tete.
- Aucun lien du site ne pointe vers `#avis` : a verifier avant d'en ajouter un (une ancre vers une section masquee ne mene nulle part).
- Les mesures de rendu avec avis se font toujours sur une page de test temporaire, aux textes marques « test », supprimee apres la mesure.
