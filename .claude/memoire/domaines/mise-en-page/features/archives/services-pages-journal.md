# Journal archive — Pages Services

Entrees anciennes de la fiche [Pages Services](../services-pages.md), la plus recente en premier.

### 2026-12-23 — evolution (liste de la page Services avec traits)

Liste refaite d'apres `Trait-Paralleles` et `Trait-Mobile` ; deux champs par service (texte du lien, ligne de prix) ; `Blocs::formules()` supprimee.
**Difficulte** : la maquette n'etait dessinee qu'a 1280 px ; plus large, la courbe remontait entre deux services. **Solution** : proportions en vw et angle de sortie calcule selon l'ecran.
**Difficulte** : le texte `screen-reader-text` d'un lien fausse une mesure par `Range` sur le lien entier (faux contacts trait / texte). **Solution** : mesurer le noeud de texte visible.
Revue (code-reviewer, wordpress-reviewer) : aucun bloquant. Corrige : traits entiers le temps d'une image a chaque recalcul (peints tout de suite), liste masquee ou retiree par l'editeur (dessin vide, ecouteurs retires), `sizes` d'une photo en paysage, aide du champ Remarques. Ecarte : arreter le dessin hors ecran (aucune saccade mesuree), rapatrier `Blocs` dans `Page` (sans gain immediat), differer le recalcul (10 a 14 ms sur ordinateur).

### 2026-12-23 — evolution (textes de Suivi et maintenance, maquette de la liste)

Textes de Suivi et maintenance valides et poses en base (fiche [Referencement](../../../general/features/seo-referencement.md)) ; ville retiree des textes visibles de Site vitrine et Boutique en ligne. Maquette de la nouvelle liste de la page Services validee, ordinateur et mobile. Aucun code change.
**Difficulte** : avec les nouveaux textes, les cartes de formules de la liste sont trop hautes et chaque bloc trop charge. **Solution** : le detail des formules, les remarques et l'inclus quitteront la liste (deja sur la page du service).
**Difficulte** : premiers traits juges grossiers, puis brouillons (croisements). **Solution** : une courbe directrice en arcs de cercle et quatre paralleles, donc aucun croisement.

### 2026-12-22 — evolution (page d'un service : textes du Site vitrine, formules animees)

Textes du Site vitrine valides section par section et reportes (titre et meta Yoast, accroche, formules, inclus, 5 questions ; fiche [Referencement](../../../general/features/seo-referencement.md)). Champ « Titre de la section » des formules par service ; titres de section en une chaine a asteriques ; titres de fin de page changes. Section Formules refaite (piste D) et animee. Rangees de projets sans pastilles (fiche [Pages Realisations](../realisations-pages.md)) ; lien vers l'archive du type seulement s'il montre plus.
**Difficulte** : le titre des formules choisi pour le Site vitrine etait ecrit dans le code, donc commun aux 4 services. **Solution** : champ par service, defaut l'ancien titre.
**Difficulte** : l'animation, declenchee a l'entree du haut de la section, jouait sous l'ecran : invisible, surtout en mobile. **Solution** : declenchement par partie, durees allongees, decalage par lot (`--esw-ordre`) ; mesure au defilement progressif.
**Difficulte** : le trait sous un `em` qui se coupe sur deux lignes ne se positionne pas. **Solution** : `em` en inline-block et trait au-dessus de 760 px seulement (mesure : pas de debordement a 390).

Revue (code-reviewer, wordpress-reviewer) : aucun bloquant. Corrige : `focusin` mort (rien de focalisable dans la section), 4 formules trop etroites entre 900 et 1199 px (deux sur deux), classe `__formules-bloc` orpheline, `vector-effect` qui peut faire ignorer `pathLength` hors Chrome, barres pleines quand tous les delais sont egaux, `DescriptionUnique` qui interrogeait Yoast hors contenu singulier. Ecartes : survol sans clic (voulu par la piste D), `bool` strict sur le filtre de Hello (defensif), test de `wpseo_head` (limite notee).

### 2026-12-22 — evolution (textes, pilules, FAQPage)

Textes de la page Services et des quatre services valides dans Notion et reportes (fiche [Referencement](../../general/features/seo-referencement.md)) ; FAQ de la page a 8 questions. Appel et lien de chaque article en deux pilules (option B de l'artefact, choisie par l'utilisateur) ; h1 ramene a 60 px. Balisage FAQPage commun (`Support\BalisageFaq`) : page projet, page d'un service, page Elementor portant `esw-faq`.
**Difficulte** : « suivi. » seul en derniere ligne du h1 et « rendez- / vous » coupe dans le nom de formule. **Solution** : `&nbsp;` avant « suivi. » et trait d'union insecable U+2011, verifies a trois largeurs (glyphe servi par EB Garamond, pas de police de repli).
**Difficulte** : le graphe Yoast se construit dans le `<head>`, avant le rendu du widget FAQ, souvent servi du cache d'Elementor. **Solution** : lire les questions dans les donnees du document (questions par defaut du widget si le repeteur n'a jamais ete touche), apres un test de presence sur la meta brute.

Revue (code-reviewer, wordpress-reviewer) : aucun bloquant. Corrige : texte balise aligne sur le texte affiche (meme filtre de reponse, question decodee sans balise, ce qui ferme aussi le risque d'un `</script>` dans le JSON-LD) ; `FaqBalisee` en priorite 20 (repli explicite) et sortie avant decodage si `"esw-faq"` est absent de `_elementor_data` ; `post_password_required( $id )`. Ecarte : jeton pour la hauteur de 56 px des pilules (une seule valeur, deja presente dans le fichier) ; transient du resultat (le test sur la meta en cache suffit) ; lecture des templates et widgets globaux (pas d'usage prevu, limite ecrite dans la docblock). A 390, l'appel passe sur deux lignes (81 px contre 56 pour le lien) : accepte.

### 2026-11-30 — creation

Type de contenu et champs, quatre services de la maquette, page Services (119) en Elementor avec quatre widgets maison, page d'un service, template d'appel, widget de l'accueil rebranche (fiche Services de l'accueil).

**Difficulte** : aucune maquette pour la page d'un service, et trois lecteurs pour une seule saisie (accueil, liste, page) aux mises en page differentes.
**Solution** : un objet `Service` lu une fois ; des rendus partages par composant (`Cartes`, `Blocs`, `Support\Accordeon`, `Support\Anneau`) ; la page d'un service compose ces blocs plutot qu'une mise en page nouvelle.

**Difficulte** (mesure) : a 390, la photo de chaque article de la liste avait 0 px de haut ; a 1440, les engagements debordaient de 46 px de la carte (memes valeurs que la maquette).
**Solution** : `flex-wrap: nowrap` et `width: 100%` sur l'article et son visuel (l'`aspect-ratio` ne donne pas de hauteur dans un flex en colonne a plusieurs lignes) ; colonnes d'engagements a 170 px minimum.

Revue (code-reviewer, wordpress-reviewer) : aucun bloquant. Corrige : `role="region"` limite a 6 reponses ; `Support\Faq` renomme `Support\Accordeon` (alias evite) ; parametre de balise mort de `Cartes::rendre()` retire ; `PLAFOND` prive ; `Groupes::projets()` borne a `AUTRES` et variable non reutilisee ; texte libre teste sur le contenu brut (image seule) ; titre sans prefixe « Protege : » ; assets ignores sur une page protegee, feuilles Liste seulement si le type lie existe ; `choix()` sans compte ni caches inutiles ; photo de tete `eager` + `fetchpriority` ; marges du texte libre en px. Ecarte : rendu ferme cote serveur de la FAQ (listes sous la ligne de flottaison, meme modele que l'accordeon de la page projet) ; style de focus de la zone defilante (deja couvert par `[tabindex]:focus-visible` de `global.css`) ; ancres prefixees (adresses lisibles) ; helper de section dans `Page` (confort). Reporte : feuille d'anneau commune (voir Points de vigilance).
