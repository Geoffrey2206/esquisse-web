# 0006 — Formulaires en Contact Form 7, habillés par le thème

**Statut** : accepte · **Date** : 2026-11-30

> Un ADR **ne s'enrichit pas**. S'il est remis en cause, en ecrire un nouveau et passer
> celui-ci en `**Statut** : remplace par NNNN`.

## Contexte

La maquette « Contact » dessine un formulaire de demande de diagnostic dans un grand cercle teal : champs en pilules, liste des services à choix multiple, bouton d'envoi en pilule d'appel, remerciement personnalisé (« Merci {prénom} ») à la place du formulaire. Elementor gratuit n'a pas de widget formulaire (encart Pro). Contact Form 7 et Simple Cloudflare Turnstile sont installés depuis l'init.

## Options

1. **Formulaire codé dans le thème** (`admin-post` ou REST, `wp_mail`) : balisage libre, mais validation, courriels, messages, anti-spam et RGPD à écrire et à maintenir ; la cliente ne modifie rien sans code.
2. **Contact Form 7, habillé par le thème** : CF7 garde champs, validation, courriels et messages (éditables dans l'admin) ; le thème fournit le balisage manuel (sans autop), les balises qui manquent, l'habillage et le remerciement.
3. **Une extension de formulaires plus complète** (WPForms, Fluent Forms) : constructeur visuel, mais une dépendance de plus, un balisage imposé difficile à plier à la maquette.

## Decision

Option 2.

- Le gabarit CF7 est écrit à la main dans la classe racine `esw-form` (`Formulaires\BalisageManuel` coupe l'autop) : libellés et champs restent éditables dans CF7.
- Ce que CF7 ne sait pas faire passe par ses filtres, dans `src/Formulaires/` : cases remplies par les services publiés et cochées d'après l'adresse (`ChoixServices`, `wpcf7_form_tag`), bouton d'envoi en pilule (`BoutonEnvoi`, balise `[esw_envoi]`), pot de miel (`AntiSpam`).
- L'habillage (cercle, anneaux, remerciement) est un widget Elementor maison qui rend le formulaire choisi.
- Turnstile reste le complément anti-spam, à brancher quand les clés existent.

## Consequences

- Un formulaire ne se crée pas dans Elementor : la cliente choisit un formulaire CF7 dans le widget et modifie ses champs dans le menu Contact. Un nom de champ change (`prenom`) casse le prénom du remerciement, sans erreur.
- CF7 charge son script et sa feuille sur toutes les pages (comportement par défaut, non restreint tant qu'aucune lenteur n'est mesurée).
- Les messages de CF7 sont réglés par formulaire ; quelques messages internes restent ceux de l'extension (valeur hors liste, en anglais).
- À rouvrir si la cliente veut construire ses formulaires elle-même dans Elementor (Elementor Pro) ou si un second formulaire complexe apparaît.
