# Journal archive — Pages Realisations

Fiche : [../realisations-pages.md](../realisations-pages.md). Entrees anciennes et details remplaces par une version condensee dans la fiche.

## Journal

### 2026-11-30 — creation

Page Realisations, archive, page projet, champs ACF en 9 onglets, puis refonte demandee par l'utilisateur dans la meme branche : groupes par type en carrousels, favori par type, sous-menus par type, archives par type a la place de l'archive de tous les projets, filtres retires, captures a hauteur fixe.

**Difficulte** : (1) collisions de classes (`esw-projets__etiquette` du libelle de filtre et des points forts) et en-tete d'archive en `calc(50% - 28px)` sous les anneaux ; (2) anneaux debordant de la page (5 px a 1440, 26 px a 1024) ; (3) garder les anneaux fixes pendant que le contenu glisse, sans calculer leur position ; (4) la nouvelle adresse `/realisations/categorie/{type}/` captee par la regle des fichiers joints des projets ; (5) favori unique par groupe.
**Revue** (code-reviewer, wordpress-reviewer, security-auditor) : corrige le compteur (projets sans type), les projets a mot de passe, le champ mort `Realisation::$type_slug`, le balayage de la galerie sans test d'axe, des fleches au nom identique dans les trois carrousels, des couleurs recopiees (`color-mix` sur l'accent). Ecarte : `rel=noreferrer` sur le lien du site client (la politique par defaut n'envoie que l'origine, utile au client), prefixe de `est-inverse` (convention `est-*` des etats dans tout le theme), cache de `types()` (`get_terms` deja en cache de requete), course de deux clics dans `favori.js` (desactiver le bouton perdrait le focus), decoupage de `Page.php` (482 lignes), teinte `#e8ecdd` de la legende (pas de jeton equivalent).
**Solution** : (1) libelle renomme `__libelle`, filtres au-dessus des anneaux ; (2) `overflow-x: clip` sur `main` de l'archive et `.elementor > .e-con:has(.esw-projets)` ; (3) un decor aux memes classes que les diapositives, dans la meme case de grille ; (4) taxonomie enregistree avant le type de contenu ; (5) favori stocke sur le terme, pas sur le projet.

## Tests du 2026-11-30 (texte complet)

- Pas de test automatise. Mesure le 2026-11-30 en Chrome headless (agent render-inspector), a 1440 × 900 et 390 × 844 tactile, avec trois projets temporaires (supprimes) pour la diapositive « Voir plus » : ecart decor / diapositive active 0 px (3 groupes, 2 largeurs) ; capture gauche / droite / gauche ; image 360 / 220, `cover`, `50% 0%` ; cinq clics : 02…05 puis 01, zone d'etat juste, anneaux immobiles ; a 150 ms, entree depuis −48 px (groupe normal), +48 px (inverse) ; tabulation : lien de la diapositive active puis fleches seulement ; 390 : decor rgb(244, 246, 239), diapositive transparente, anneaux 0,7, balayage 120 px → 02 ; mouvement reduit : `transition: none` ; pas de debordement horizontal. Archive : 5 rangees alternees, h1 70 / 40 px, intro 20 / 18 px.
- Admin, par requetes authentifiees : sous-menus dans l'ordre des rangs et surlignes, liste filtree triee par « Ordre », etoiles `aria-pressed` justes ; AJAX : bascule, retrait sans effet sur un non-favori, nonce invalide 403, sans session 400 ; champ « Rang » sur l'ecran du type.
- Mot de passe (projet 98 protege le temps du test) : bandeau 05, groupe a 1 projet sans fleches, formulaire sur la page projet, archive 01 ; retabli.
- Adresses : `/realisations/`, `/realisations/categorie/{type}/` 200, `/tous-les-projets/` 404.
- 2026-12-14, Chrome headless 1440 et 390 tactile : comparaison fonctionnelle (poignee a 50 %, ancien a gauche, nouveau a droite, ordinateur et telephone), empilee en mobile, pas de debordement horizontal ; h1 de la page 99 sur 3 lignes a 390, 1024 et 1440 ; compteur et « 1 projet » absents ; FAQ en accordeon ; JSON-LD `[WebPage, FAQPage]`, 8 questions, lien de la question 6 conserve ; footer `esw-footer--sans-appel` sur la page projet ; archives `noindex, follow`, absentes du sitemap ; titres Yoast. Non verifie : poignee au clavier et au lecteur d'ecran reel, glisser au doigt sur un vrai appareil.
- Non verifie : erreurs console (non exposees par l'outil), Firefox et Safari, lecteur d'ecran reel, editeur Elementor (apercu a plat), ecran d'edition ACF du projet dans Gutenberg, vrai appareil tactile.

## Carrousel : decisions detaillees (2026-11-30)

- **Carrousel maison**, pas Swiper (`elementor-carrousel` de la bibliotheque) : meme principe que `avis.js` (diapositives superposees, `est-actif` / `est-sortant`, fleches, balayage > 40 px horizontal), sans defilement automatique. Les anneaux restent fixes pendant que le contenu glisse : hors de portee d'un fondu Swiper sans le detourner.
- **Decor de meme geometrie** : les anneaux ne sont pas dans les diapositives mais dans `Liste::decor()`, une rangee vide aux **memes classes** (`esw-projets__projet`, capture fantome de meme hauteur) superposee dans la meme case de grille. La plus haute diapositive fixe la hauteur, toutes s'y etirent : le visuel tombe au meme endroit (ecart mesure 0 px). En mobile, la carte sauge est celle du decor, les diapositives sont transparentes.
- **Transition** : `--esw-sens` (1, -1 sur `est-inverse`) ; entree depuis le cote de la capture (`translate` ∓48 px), sortie vers celui du texte, fondu ; masquage par `visibility` (retire de la tabulation et de l'arbre d'accessibilite). Mouvement reduit : bascule immediate.
- **Accessibilite** : `section` `aria-roledescription="carrousel"` titree par le `h2` du type ; diapositives `role="group"` « k sur n » ; projets en `h3` ; position « 01 / 05 » `aria-hidden` ; zone d'etat polie « 2 sur 5 : Nom » (modele traduit en `data-esw-modele`). Navigation rendue `hidden`, retiree par le script : sans JS ou dans l'editeur, diapositives les unes sous les autres, sans decor.
- **Captures a hauteur fixe** : 360 px, 220 px sous 760 px, `object-fit: cover`, `object-position: top` (pages entieres capturees).
