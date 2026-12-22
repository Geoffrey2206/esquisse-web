# Journal archive — Pages Services

Entrees anciennes de la fiche [Pages Services](../services-pages.md), la plus recente en premier.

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
