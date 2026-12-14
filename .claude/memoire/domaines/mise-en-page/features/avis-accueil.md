# Avis de l'accueil (widget Avis, note Google, carrousel de citations)

**Domaine** : mise-en-page · **Creee** : 2026-11-30 · **Derniere intervention** : 2026-12-14

> Une fonctionnalite n'a **qu'une seule fiche** sur toute la vie du projet. Une nouvelle
> intervention sur le meme sujet enrichit celle-ci : la tete est reecrite, le journal recoit
> une entree. On ne cree jamais de seconde fiche.

## Objectif metier

La section `#avis` de la maquette `Accueil v5`, apres les realisations : carte sauge arrondie, a gauche surtitre « Avis Google », titre « Ce que mes clients en disent. », note moyenne en grand avec ses etoiles, boutons « Lire tous les avis » et « Laisser un avis » ; a droite un carrousel de citations (guillemet, citation, initiale dans un anneau, nom, activite et anciennete, « Publie sur Google » et etoiles), compteur, barre de progression et fleches. La fiche Google n'a encore aucun avis : la section est masquee sur le site tant qu'aucun avis ne s'affiche, et revient d'elle-meme au premier avis complet saisi (ADR 0009).

## Decisions en vigueur

- **Aucun contenu invente** (ADR 0002, repris par 0009) : repeteur vide par defaut, aucune note ni aucun compteur par defaut.
- **Section masquee sans avis valide** (ADR 0009, remplace le texte d'attente de 0004) : `rendreVide()` ne rend sur le site qu'un marqueur `<div class="esw-avis-absents" hidden>` (ni note ni liens) ; `.e-con.e-parent:has( .esw-avis-absents )` masque tout le conteneur de premier niveau, en-tete compris. Dans l'editeur, une consigne en pointilles (`esw-avis__vide`). Ecarte : filtre serveur sur le conteneur (fige par le cache de page d'Elementor, la section ne reviendrait pas sans purge). Meme methode que les realisations sans projet.
- **Avis dans un repeteur du widget** : citation, nom, activite, date, note (1-5, sans defaut). Un avis sans citation, nom ou note n'est pas rendu ; 12 au plus. Ecarte : type de contenu (aucune autre page ne les affiche) et API Google Places (cle, conditions d'affichage, aucun avis a recuperer).
- **Anciennete calculee** a l'affichage, dans le fuseau du site (`wp_timezone()`, date lue a minuit) : « il y a 3 semaines », « aujourd'hui » le jour meme (une duree en heures depuis minuit serait une fausse precision). Un texte saisi vieillirait faux. Widget non mis en cache (`is_dynamic_content()` vrai).
- **Note Google saisie, pas calculee** : moyenne et nombre recopies de la fiche ; une moyenne des seuls avis choisis pour l'accueil tromperait. Masquee si l'un des deux manque. Etoiles remplies a proportion (`--esw-avis-note`, degrade dans `background-clip: text`) : 4,3 n'affiche pas cinq etoiles pleines.
- **Liens vers la fiche Google** (trait `CibleLien`) masques sans adresse. Boutons au-dessus de 768 px, liens texte (fleche « → » sur le premier) en dessous ; survol en sauge, pas en orange (charte : pas d'orange sur texte sur fond clair).
- **En-tete en widgets natifs** dans le meme conteneur `esw-avis` (`esw-entete-section esw-apparition`, surtitre `esw-surtitre`, `<em>` dans le titre). **Le widget s'efface sur le site** (`display: contents`) : note, carrousel et liens deviennent des cases de la grille du conteneur, a cote de l'en-tete. Dans l'editeur (`elementor-editor-active`), il reste une boite, sous l'en-tete.
- **Grille par zones** sur `.e-con.esw-avis` : >= 900 px deux colonnes, gauche centree par deux rangees `1fr` vides ; 768-899 une colonne (en-tete, note, liens, carrousel) ; < 768 (en-tete, note, carrousel, liens). `overflow-x: clip` sur la section : les avis masques attendent a 24 px et depassaient la marge de 22 px en mobile.
- **Carrousel** (`avis.js`) : avis superposes en grille (hauteur du plus long), un seul `est-actif`, les autres `aria-hidden` ; chaque avis en `role="group"`, `aria-roledescription="avis"`, « 1 sur 3 » (motif WAI) ; entree par la droite, sortie (`est-sortant`) par la gauche ; arc de l'anneau a 80deg sur l'avis actif. Barre WAAPI (`scale`), avis suivant a la fin. Pause par raisons (`survol` hors tactile, `focus` sur `:focus-visible` seulement, `ecran`, `onglet`, `bouton`) ; `aria-live` poli quand il est arrete. Bouton pause ajoute a la maquette (RGAA 13.8) ; fleches masquees sous 768 (balayage horizontal seulement : un defilement en diagonale ne change pas d'avis), pause gardee. Mouvement reduit : `est-manuel`, sans barre ni pause. Sans JS / editeur : avis les uns sous les autres.
- Couleurs des initiales : cinq couples de la maquette, hors kit (decor), jetons `--esw-initiale-k-fond/encre` de `variables.css`, par `nth-child( 5n + k )`.
- Le widget declare `esw-apparition` en dependance : ses classes `esw-apparition` sont rendues en PHP, `AssetsManager` ne les voit pas dans `_elementor_data`.
- Focus : l'anneau global de la charte (`global.css`) suffit, mesure sur le bouton pause.
- Ecarts assumes a la maquette : fond `fondsauge` (#F4F6EF) au lieu de #F2F3EC ; titre au global « Titre de section » (56 px max) au lieu de 52 ; boutons 48 px (cible tactile du theme) au lieu de 44.

## Fichiers et fonctions

- `src/Elementor/Widgets/Avis.php` — `avisValides()`, `rendreVide()`, `note()`, `etoiles()`, `carrousel()`, `diapo()`, `anciennete()`, `suivi()`, `liens()`.
- `assets/css/components/avis.css` — masquage par `:has()`, grille du conteneur, note, carrousel, suivi, liens, consigne de l'editeur.
- `assets/js/components/avis.js` — `lancer()` : `montrer()`, `demarrer()`, `retenir()`.
- `src/Elementor/WidgetsManager.php` — widget, style et script `esw-avis`.
- `assets/css/variables.css` — `--esw-initiale-1..5-fond/encre`.

## Points de vigilance

- Section posee par un script jetable non conserve (`Document::save()`, `--user=1`) : conteneur `#avis` (`esw-avis`, largeur `min(1240px, calc(100% - 24px))`, rayon et marges en `clamp()`) apres `#realisations`. A refaire en preprod (ou exporter la page).
- La grille depend de la classe `esw-avis` sur le conteneur et de son contenu **direct** (largeur « pleine », pas d'`e-con-inner`) : un conteneur « boite » ou un niveau de plus casse les zones, sans erreur.
- Saisir dans le widget la note **et** le nombre d'avis tels qu'affiches par Google, et les remettre a jour : rien ne les synchronise.
- « Publie sur Google » est ecrit sur chaque avis : n'y saisir que des avis de la fiche Google.
- Un avis sans citation, nom **ou** note ne compte pas : saisi incomplet, la section reste masquee, sans erreur (la consigne de l'editeur le dit).
- Aucun lien ne pointe vers `#avis` (verifie le 2026-12-14) : une ancre vers la section masquee ne menerait nulle part.
- Sans `:has()` (navigateurs anterieurs a 2023), la section vide s'afficherait avec son seul en-tete : compromis assume, comme pour les realisations.

## Tests

- Pas de test automatise. Mesure le 2026-11-30 en Chrome headless (agent render-inspector, defilement reel) sur l'accueil (vide) et une page de test temporaire (3 avis marques « test », note 4,3 sur 7, deux liens), supprimee depuis. 1440 / 1024 / 820 / 390 : zones de grille attendues, widget en `contents`, colonne gauche et carrousel centres (356 / 356 a 1440) ; section 1240 puis 100 % − 24, rayon 40 → 28, fond rgb(244, 246, 239) ; h2 56 px, `em` sauge ; chiffre 84 / 40 px, etoiles orangees a 86 % ; citation 31 / 20 px ; hauteur des diapos = avis le plus long ; un seul avis visible, autres `aria-hidden` ; barre qui avance, figee au survol, au focus clavier, en pause (libelle permute) ; passage auto ; fleches ; 48 × 48, fleches masquees a 390 ; arc 80deg sur l'actif ; liens `noopener noreferrer`, bouton puis lien texte, pas d'orange ; mouvement reduit : `est-manuel`, rien d'automatique en 7 s. Apres `overflow-x: clip` : aucun avis ni anneau de focus coupe (0,4 px a opacite 0,01 pendant 30 ms a 390). PHPCS, `node --check`.
- 2026-12-14 (masquage) : HTTP de l'accueil sans avis : marqueur `esw-avis-absents` present, plus de « Avis a venir. », conteneur `#avis` en `e-con e-parent` ; page de test temporaire (copie de la section, un avis « test », `Document::save()` + `_elementor_edit_mode`), supprimee : pas de marqueur, carrousel rendu. PHPCS. Masquage par `:has()` non mesure dans un navigateur.
- Non verifie : console JS (l'outil ne la remonte pas), Tab reel (focus donne par programme), Firefox et Safari (`background-clip: text`, `translate` / `scale` en proprietes), editeur Elementor, lecteur d'ecran reel, vrai appareil tactile ; rendu de la consigne dans l'editeur.

## Journal

### 2026-12-14 — evolution
- **Change** : section masquee tant qu'aucun avis ne s'affiche, reaffichee au premier avis complet ; reglage « Texte sans avis » et son style retires ; ADR 0009 remplace 0004.
- **Difficulte** : (1) un filtre serveur sur le conteneur serait fige par le cache de page d'Elementor ; (2) la page de test creee par `wp_insert_post()` + `Document::save()` s'affichait en contenu WordPress brut (citation dans un `<p>`), sans erreur.
- **Revue** (code, WordPress) : code sans defaut ; ADR et fiche a reecrire (faits dans cette cloture) ; `\Elementor\Plugin` en nom complet garde (comme les realisations) ; selecteur `:has()` non limite a `.esw-avis` ecarte (marqueur propre au widget).
- **Solution** : (1) marqueur rendu par le widget dynamique + `:has()`, methode des realisations ; (2) poser `_elementor_edit_mode` = `builder` avant `Document::save()`.

### 2026-11-30 — creation
- **Change** : widget « Avis de l'accueil », section `#avis` de l'accueil avec « Avis a venir. », ADR 0004.
- **Difficulte** : (1) la maquette met l'en-tete, la note et les boutons a gauche, le carrousel a droite, et en mobile les liens passent sous le carrousel : un en-tete natif hors du widget ne pouvait pas s'intercaler ; (2) l'ADR 0002 voulait la section masquee, l'utilisateur la veut visible pour la corriger ; (3) a 390 px, les avis masques (decales de 24 px) depassaient la section de 2 px ; (4) « Avis a venir. » 24 px sous le centre de l'en-tete, a cause du guillemet.
- **Revue** (code, WordPress) : `esw-apparition` non declare, fuseau de l'anciennete (`current_time( 'timestamp' )` deprecie), « il y a 9 heures » pour un avis du jour, balayage declenche par un defilement en diagonale, couleurs des initiales hors `variables.css`, motif groupe / diapositive incomplet, code superflu — corriges. Ecartes : style de focus propre au composant (l'anneau global couvre liens et boutons, mesure) ; zone `aria-live` dediee (non demontre, a verifier au lecteur d'ecran) ; `{{{ }}}` du `title_field` (motif standard d'Elementor, reserve aux editeurs) ; mouvement reduit lu une fois (comme les realisations).
- **Solution** : (1) widget en `display: contents` sur le site, zones de grille sur le conteneur ; (2) ADR 0004, texte d'attente reglable ; (3) `overflow-x: clip` sur la section, pas sur le carrousel (le glissement reste visible) ; (4) guillemet retire de l'etat vide, a la demande de l'utilisateur.
