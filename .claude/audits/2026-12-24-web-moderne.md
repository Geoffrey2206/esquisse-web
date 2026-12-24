# Audit web moderne : accessibilité (2026-12-24)

Domaine `accessibility` seul (4 fiches sur 216). Code du thème relu, rendu mesuré dans Chrome sur 10 pages, à 1440 et 390 px, plus 320 et 720 px pour l'agrandissement. L'audit n'a rien corrigé ; suivi des corrections ci-dessous.

## Corrections (branche `fix/accessibilite-audit`)

- Écarts 1 et 2 : déjà corrigés sur `main` par la PR #36, mergée pendant l'audit. Anneaux vérifiés à 2 px.
- Écarts 3 à 9 et orange au survol : corrigés. L'écart 5 touchait aussi les téléphones de 390 px.
- Après correction : axe à 0 violation sur les 10 pages, à 1440 et 390 px.
- Non corrigés : logo du pied de page et icônes sociales en contraste élevé, texte « un champ » de l'annonce de Contact Form 7, débordement de 7 px des cartes de services à 320 px avec texte espacé.

## Écarts

| # | Où | Ce que vit le visiteur | Correction proposée | Critère, fiche |
|---|---|---|---|---|
| 1 | `assets/css/global.css:52`, galerie `assets/css/components/realisation.css:830` et `:958` | Page projet, au clavier : l'anneau de focus teal est invisible sur le fond teal (1:1 pour 3:1), sur les 2 flèches et les 6 vignettes. | `outline-color` crème sur `.esw-realisation__galerie :focus-visible` | 2.4.7, `accessibility` |
| 2 | Extension WhatsApp, `.qlwapp a` | Toutes les pages : aucun indicateur de focus (`outline: none`). | Règle de focus dans le thème, l'extension restant intacte | 2.4.7, `accessibility` |
| 3 | Formulaire de contact, `assets/js/components/contact-formulaire.js`, `contact-formulaire.css:379` | Envoi avec erreurs : le focus reste sur le bouton. Sur téléphone, les erreurs de nom, prénom et e-mail sont hors écran au-dessus et aucun message global n'est visible : rien ne semble se passer. L'annonce vocale dit « un champ » alors que 4 sont vides. | Sur `wpcf7invalid`, focus sur le premier champ en erreur ; message CF7 au pluriel neutre | recommandation de `accessible-error-announcement` |
| 4 | `assets/css/components/methode.css:254` | Accueil : numéros d'étape orange sur crème, 2,67:1 pour 4,5:1 (17 px gras). | `--esw-color-orange-texte` (4,9:1) | 1.4.3, `accessibility` |
| 5 | `assets/css/components/realisation.css:441` | Page projet à 320 px (zoom 400 %) : un titre d'étape recouvre le bouton + et la page défile sur le côté (360 px pour 320). | `overflow-wrap` et césure, titre plus petit sous 360 px | 1.4.10, `accessibility` |
| 6 | `assets/css/components/hero.css:55` | Accueil à 1440 px avec espacement de texte augmenté : l'accroche passe sous le menu, le bouton recouvre les deux petites phrases du bas. | Hauteur minimale au lieu d'une hauteur fixe | 1.4.12, `accessibility` |
| 7 | `assets/css/components/blog.css:132` | Blog : `h1` coupé de 14 px à 320 px, de 54 px à 390 px avec texte espacé. Débordement voisin du `h1` de Réalisations (392 px pour 390) et des étapes d'un projet (454 px) avec texte espacé. | Minimum du `clamp()` abaissé, `overflow-wrap` | 1.4.10 et 1.4.12, `accessibility` |
| 8 | `assets/css/components/faq.css:72`, `realisation.css:461` et `:656` | Contraste élevé de Windows : les + et × des accordéons et les chevrons avant / après disparaissent. L'état reste annoncé et les boutons fonctionnent. | Traits en bordure, ou règle `forced-colors` | `accessibility` |
| 9 | `assets/css/components/blog.css:52`, `realisation.css:1026` | Blog et articles : le « / » du fil d'Ariane est exposé aux lecteurs d'écran. Le guillemet du témoignage a le même code ; non rendu sur le projet publié. | `content: "/" / "";` après la valeur simple | `accessible-generated-content` |

## Dérives

- **Anneau de focus sur fond teal** : 4 composants passent l'anneau en crème, la galerie l'a oublié. Règle : tout bloc teal contenant un lien ou un bouton passe l'anneau en crème.
- **Orange en texte** : interdit sur fond clair par `variables.css`, présent dans `methode.css:254` et au survol dans `realisations-liste.css:381`. `contact-formulaire.css:509` l'emploie au survol et au focus sur teal (environ 2,6:1).
- **Contenu généré décoratif** : seul `navigation.css:353` le tait ; deux autres endroits l'oublient.

## Opportunités

- `CibleLien.php:32` ouvre un nouvel onglet sans l'annoncer, alors que le pied de page, le partage et la page projet l'annoncent. Aucun lien publié n'est concerné aujourd'hui par ce code.
- Bouton de la liste des services : son nom est la seule valeur choisie. Y associer la question le rendrait plus clair.

## Compromis assumés

- Tailles en px, comme Elementor (`global.css`). Le zoom fonctionne ; la taille de police réglée dans le navigateur ou le téléphone n'est pas suivie.
- Étapes inactives de la méthode estompées pendant le défilement (jusqu'à 1,26:1) : fiche `methode-accueil`. Chaque étape devient nette à son tour, et tout est à plat en mouvement réduit.
- Avis et réalisations en mouvement avec bouton de pause, animations maison : ADR 0001.

## Ce qui passe

Langue, titres de page, un `main` et un `h1` par page, aucun saut de titre, lien d'évitement, menu mobile au clavier, cibles de 24 px, étiquettes et `autocomplete` du formulaire, erreurs reliées aux champs (6,15:1).

## Couverture

- Domaine `accessibility` traité : 3 écarts, 1 sans objet. Les 212 fiches des 16 autres domaines ne sont pas auditées.
- Non vérifié : lecteur d'écran réel, téléphone réel, Firefox et Safari, parcours clavier de 6 pages sur 10, section Avis (non rendue), témoignage de projet.
- À juger à l'œil : relief du titre du hero sur la photo (3,43:1 pour 3:1, avec des points plus bas).
- Logo du pied de page et icônes sociales (Elementor) disparaissent aussi en contraste élevé.
- Le bouton WhatsApp a changé de couleurs pendant l'audit : 1,98:1 au début, conforme à la fin.
