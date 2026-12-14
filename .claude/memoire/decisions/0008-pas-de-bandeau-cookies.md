# 0008 — Pas de bandeau cookies tant qu'aucun traceur n'est chargé

**Statut** : accepte · **Date** : 2026-12-02

> Un ADR **ne s'enrichit pas**. S'il est remis en cause, en ecrire un nouveau et passer
> celui-ci en `**Statut** : remplace par NNNN`.

## Contexte

La mise en place des pages légales posait la question d'un bandeau de consentement. La CNIL n'exige un consentement que pour les traceurs non exemptés (mesure d'audience non exemptée, publicité, réseaux sociaux, contenus tiers embarqués). Constat le 2026-12-02 sur huit pages publiques :
- aucun cookie posé pour un visiteur ;
- aucune ressource tierce chargée : polices hébergées sur le site, Google Fonts coupé dans Elementor, partage en simples liens, pas de vidéo ni de carte ;
- aucun stockage local dans les scripts du thème ;
- aucun formulaire de commentaire rendu ;
- Contact Form 7 sans Flamingo.

Turnstile, prévu sur le formulaire, relève de l'exemption « sécurité ».

## Options

1. **Bandeau de consentement** (extension type Complianz, CookieYes) : prêt pour un futur traceur, mais un bandeau sans rien à consentir, une extension et un script de plus sur chaque page.
2. **Pas de bandeau**, la politique de confidentialité expliquant pourquoi, et la décision rouverte à chaque ajout d'un tiers.

## Decision

Option 2. La section « Cookies et mesure d'audience » de la politique dit qu'aucun traceur n'est déposé et qu'aucun bandeau n'est donc affiché.

## Consequences

- Tout ajout d'un tiers rouvre la décision : mesure d'audience (sauf configuration exemptée, par exemple Matomo sans consentement), vidéo YouTube, carte Google, widget d'avis (Trustindex charge `cdn.trustindex.io`), pixel, police distante. Il faut alors un consentement avant chargement, ou une alternative sans tiers (lien plutôt qu'intégration), et mettre la politique à jour.
- Après le branchement de Turnstile, revérifier cookies, stockage local et requêtes tierces sur `/contact/`.
- L'extension `wp-reviews-plugin-for-google` est active : la cliente peut poser son widget sans code et rendre la politique fausse.
