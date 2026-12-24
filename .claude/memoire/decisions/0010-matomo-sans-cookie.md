# 0010 — Mesure d'audience par Matomo auto-hébergé, sans cookie ni bandeau

**Statut** : accepte · **Date** : 2026-12-24

> Un ADR **ne s'enrichit pas**. S'il est remis en cause, en ecrire un nouveau et passer
> celui-ci en `**Statut** : remplace par NNNN`.

## Contexte

Le site a besoin de chiffres de fréquentation. L'ADR 0008 rouvre la question du bandeau à chaque outil de mesure, sauf configuration exemptée de consentement.

## Options

1. **Google Analytics** : consentement obligatoire, donc un bandeau, et des visites non comptées en cas de refus.
2. **Matomo installé sur le site** (extension WordPress), sans cookie, adresse IP raccourcie : pas de bandeau, données gardées sur l'hébergement.

## Decision

Option 2. Cookies de suivi coupés, IP masquée de deux octets, détail des visites purgé à 750 jours, aucun croisement avec d'autres données. La politique de confidentialité décrit la mesure et porte la case de refus de Matomo. L'ADR 0008 reste en vigueur : toujours pas de bandeau.

## Consequences

- Le comptage reste **désactivé** jusqu'à la mise en ligne ; l'activer ensuite, puis vérifier qu'un visiteur ayant décoché la case n'est plus compté.
- Remettre des cookies, garder l'IP entière ou ajouter un suivi publicitaire fait perdre l'exemption : consentement et bandeau.
- Le refus pose un cookie `mtm_consent_removed`, seul cookie lié à la mesure.
- Les statistiques sont en base, donc dans les sauvegardes : la politique le dit.
