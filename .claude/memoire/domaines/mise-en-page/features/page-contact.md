# Page Contact (formulaire de diagnostic)

**Domaine** : mise-en-page · **Creee** : 2026-11-30 · **Derniere intervention** : 2026-12-27

> Une fonctionnalite n'a **qu'une seule fiche** sur toute la vie du projet. Une nouvelle
> intervention sur le meme sujet enrichit celle-ci : la tete est reecrite, le journal recoit
> une entree. On ne cree jamais de seconde fiche.

## Objectif metier

Recevoir les demandes de diagnostic gratuit, action principale du site (maquette « Contact »). Page `/contact/` (page Elementor 125) : a gauche le titre « Parlons de *votre projet.* », la photo de bureau (pastille « Reponse sous 48h » en mobile), un texte, l'e-mail et la zone ; a droite le formulaire dans un grand cercle teal entoure d'anneaux traces. Apres l'envoi, un remerciement au prenom du visiteur remplace le formulaire. Un visiteur qui arrive d'un service (page Services, page d'un service) trouve ce service deja coche.

## Decisions en vigueur

- **Textes valides le 2026-12-24** (fiche Notion « Contact », statut Valide ; SEO dans [[seo-referencement]]) : h1 garde ; texte de gauche « Expliquez-moi votre activite et ce dont vous avez besoin, meme si tout n'est pas encore clair… » ; zone en une phrase (Avignon, Orange, Vaucluse, a distance) ; e-mail et telephone (ajoute le 2026-12-24) seuls, sans phrase autour (choix de l'utilisateur). Formulaire : « Telephone (facultatif) », « De quoi avez-vous besoin ? » (la precision « plusieurs choix possibles » est retiree, le bouton de la liste le dit). « Votre projet » et « ce dont vous avez besoin » plutot que « votre site » : la page recoit aussi les demandes d'application et de maintenance. Pas de FAQ : elle est sur les pages Services.
- **Pas de prise de rendez-vous en ligne** : etudiee puis abandonnee par l'utilisateur le 2026-12-24 (FluentBooking ; version gratuite sans synchronisation Google Agenda). Le formulaire reste la seule entree.
- **Contact Form 7 habille par le theme** (ADR 0006) : formulaire 72 « Contact — diagnostic gratuit », gabarit ecrit a la main dans la classe racine `esw-form` (autop coupe par `Formulaires\BalisageManuel`). Champs : `nom`* et `prenom`* (maxlength 80), `email`*, `tel` (30), `services` (cases), `message`* (10 a 5000 caracteres, bornes verifiees par CF7 cote serveur), `[response]` avant l'envoi, `[esw_envoi "Envoyer ma demande" "Reponse sous 48h"]`, note « C'est gratuit et sans engagement… ». Libelles en `<label>` enveloppants, services en `<fieldset>` / `<legend>` portant `data-esw-invite` (texte du bouton sans choix).
- **Services du formulaire** : balise `[checkbox services use_label_element data:esw_services "Je ne sais pas encore"]`. `Formulaires\ChoixServices` (filtre `wpcf7_form_tag`, applique au rendu comme a la validation) place les services publies (`TypeService::services()`, lus une fois par requete) **avant** les choix ecrits, retire la source, et ajoute `default:N` si `?service=<slug>` designe un service, en retirant un `default:` deja ecrit dans le gabarit. La source `data:` native de CF7 aurait mis les services apres « Je ne sais pas encore » et attend le libelle exact dans l'adresse. Une valeur hors liste est refusee par la regle `enum` de CF7.
- **Liens d'appel vers Contact** : `Formulaires\LienService::dansHtml()` (template « Service — appel » de la page d'un service, par `WP_HTML_Tag_Processor`) ajoute `?service=<slug>` aux seuls liens dont le chemin est `/contact/` sur le site (URL brute a `set_attribute()`, qui echappe deja).
- **Liste deroulante** (`contact-formulaire.js`) : de vraies cases dans le `<fieldset>` (lisibles sans JS) ; le script insere un bouton (`aria-expanded`, `aria-controls`) qui resume la selection et cache la liste (`hidden`) ; Echap (focus rendu au bouton), clic ou focus hors du fieldset la ferment ; resume recalcule au `reset` du formulaire ; l'ecouteur `pointerdown` du document se retire quand le widget quitte le DOM (rendus de l'editeur). Liste ouverte par-dessus les champs suivants (`z-index` 5).
- **Bouton d'envoi** : balise CF7 `[esw_envoi]` (`Formulaires\BoutonEnvoi`), `<button type="submit" class="wpcf7-submit esw-bouton-appel …">` avec l'interieur de la pilule d'appel (`Support\Pilule::contenu()`, extrait du trait `PiluleAppel`). `bouton-appel.css` vise `:is( a, button ).esw-bouton-appel`. 340 × 62, pleine largeur sous 768 ; fait signe une fois a l'arrivee (bouton-appel.js).
- **Remerciement** : rendu cache (`hidden`) par le widget ; a l'evenement `wpcf7mailsent`, le formulaire est cache, le remerciement montre, `{prenom}` du titre remplace par le champ `prenom` (`split` / `join`, pas `replace` qui interpreterait `$&` ; en `textContent`), focus sur le titre (`tabindex="-1"`). Sans JS, CF7 recharge la page et affiche son message.
- **Widget « Formulaire de contact »** (`esw-contact-formulaire`, jamais en cache : la presélection depend de l'adresse) : reglages formulaire CF7 (20 au plus, lus une fois par requete : Elementor declare les controles au rendu aussi), titre et niveau, titre / texte / lien du remerciement. ≥ 1025 px : cercle de diametre `--esw-contact-d` = `clamp( 800px, 60vw, 940px )`, le widget occupe 90 % du diametre, le cercle deborde de 10 % a droite (coupe par la section) ; contenu a 60 % du diametre, decale de 20 % / 17 % ; trois anneaux en `pathLength="1"` traces de 1 a 0. En dessous : carte rayon 40 (28 sous 768), anneau de la charte en coin sous 768.
- **Formulaire tenu dans le cercle** : message a 110 px de haut (pas `rows="4"`), ecarts 14, messages d'erreur compacts ; en etat `invalid`, le resume `.wpcf7-response-output` est masque (chaque champ porte son message ; `.screen-reader-response` reste). Marge restante : voir Points de vigilance.
- **Section en widgets natifs** (marqueur `esw-contact`, `contact.css`) : conteneur boxed 1400, colonne `esw-contact__infos` (aussi `esw-entete-section` pour l'`<em>` du titre, et `esw-apparition`) en `flex: 1 1 360px`, max 600, **`z-index: 1` devant les anneaux** (l'anneau orange passe derriere la photo, demande de l'utilisateur) ; photo `esw-contact__photo` en 5/4 (16/10 sous 768), rayon et ombre dans Elementor ; pastille `esw-contact__badge` (widget Titre masque en ordinateur et tablette) ; coordonnees `esw-contact__coordonnees`.
- **Courriel de notification en HTML, modele « Le grand cercle »** (choisi le 2026-12-26 parmi trois) : `Formulaires\MailHtml`, active par `esw_mail: cercle` dans les Reglages supplementaires du formulaire. Le corps CF7 **reste en texte brut** (ne pas cocher « format HTML ») : version alternative et secours. HTML pose sur `phpmailer_init` (priorite 20, apres CF7), logo joint en `cid` (les messageries bloquent les images distantes), Georgia. Message du client en encre sur blanc, 21 px (demande de l'utilisateur). Les trois modeles sont dans la bibliotheque : `cf7-mails-html`.
- **Forme des champs** (2026-12-27) : `Formulaires\Validation`, regles ecrites une fois (nom et prenom en lettres, telephone de 9 a 15 chiffres, e-mail complet, pas de balise dans le message ; « < 2000 » reste admis), appliquees par le serveur et transmises au script (`data-esw-regles`), qui previent a la sortie du champ. Champ refuse : contour `--esw-color-erreur`. Un champ renomme dans le gabarit perd sa regle, sans erreur.
- **Seuil du grand cercle : 1280 px**, plus 1025 : en dessous, disposition tablette (le cercle passait sous la photo jusqu'a 1174 px, et le point du titre seul a la ligne vers 1200).
- **Pied de page sans appel** : reglage de page `esw_footer_sans_appel` active (verifie : `esw-footer--sans-appel`, appel masque).
- **Tablette (768 a 1024 px)** : formulaire a droite sur un disque tronque, photo en petit rond sous les coordonnees ; champs de 44 px et bouton de 54 px sous 1025 px. Detail : [Responsive mobile](responsive-mobile.md).
- **Ecarts assumes a la maquette** : anneaux sans rotation infinie et signe unique du bouton (WCAG 2.2.2) ; focus des champs = bord orange + anneau creme (le halo orange seul fait 2,7:1 sur le teal) ; grille des champs fixee a 2 colonnes (1 sous 768) — `auto-fit` donnait 3 colonnes pour 4 champs a 800 px ; entre 1025 et ~1180 px, le cercle passe sous la colonne (comme la maquette entre 1000 et 1180).
- Ecarte : formulaire code dans le theme, autre extension de formulaires (ADR 0006) ; liste deroulante en `role="listbox"` comme la maquette (a recoder entierement, moins solide que des cases natives).

## Fichiers et fonctions

- `src/Elementor/Widgets/ContactFormulaire.php` — widget ; `formulaire()`, `merci()`, `traces()`.
- `assets/css/components/contact-formulaire.css`, `assets/js/components/contact-formulaire.js` — cercle, champs, liste deroulante, remerciement.
- `src/Formulaires/ChoixServices.php`, `LienService.php`, `BoutonEnvoi.php` — services du formulaire, liens d'appel, bouton d'envoi.
- `src/Formulaires/BalisageManuel.php`, `AntiSpam.php`, `assets/css/components/anti-spam.css` — bibliotheque maison (`cf7-balisage-manuel`, `cf7-pot-de-miel`).
- `src/Formulaires/MailHtml.php`, `src/Formulaires/gabarits-mail/cercle.html`, `assets/images/mail/logo-negatif.png` — courriel de notification.
- `src/Support/Pilule.php` — interieur de la pilule d'appel, partage avec `PiluleAppel`.
- `assets/css/components/contact.css` — section (marqueur `esw-contact` dans `AssetsManager::SECTIONS`).
- `src/Services/Page.php` — liens d'appel passes par `LienService`.

## Points de vigilance

- Le champ du prenom doit rester nomme **`prenom`** dans le gabarit CF7, et la source des services **`data:esw_services`** : renommes, le remerciement perd le prenom et la liste perd les services, sans erreur.
- Le slug de la page Contact est **`contact`** dans `LienService::PAGE` : renommer la page coupe la presélection depuis les services.
- Le formulaire est choisi par identifiant dans le widget (72) : un formulaire supprime fait disparaitre le widget du rendu, sans erreur.
- Courriels : destinataire `contact@esquisse-web.fr` (saisi dans le formulaire 72), `Reply-To: [email]`, expediteur `wordpress@esquisse-web.local` (defaut CF7). **A regler en preprod** : expediteur sur le domaine du site, SMTP authentifie (SPF, DKIM, DMARC), boite reellement lue, envoi reel apres deploiement — sinon « Merci » s'affiche et la demande se perd.
- **Courriel HTML** : couleurs et noms des champs sont en constantes dans `MailHtml` ; un champ renomme disparait du mail, sans erreur. En preprod, ajouter `esw_mail: cercle` au formulaire, sinon le texte brut continue de partir. Outlook Windows peut rendre les cercles carres.
- **Turnstile branche** (2026-12-24) : balise `[cf7-simple-turnstile]` dans `<div class="esw-form__verification">`, en tete de `.esw-form__envoi` (formulaire 72, en base). Options : `cfturnstile_appearance` a `interaction-only` (encadre visible seulement si Cloudflare demande une action), `cfturnstile_error_message` en francais et court (une ligne de moins dans le cercle). A partir de 1025 px l'encadre est hors du flux, sous la note : dans le flux, il pousse le titre hors du cercle. A refaire en preprod : options et gabarit, nom d'hote autorise dans Cloudflare, envoi reel, puis envoi REST sans jeton refuse. Les cles restent en base, jamais dans le depot.
- **RGPD** : la note du formulaire renvoie a la politique de confidentialite (lien relatif `/politique-de-confidentialite/`, page 3), qui decrit finalite, bases legales, duree (3 ans apres le dernier contact) et droits : voir la fiche [Pages legales](pages-legales.md).
- **Cache de page en production** : le rendu depend de `?service=` ; exclure ou faire varier le cache sur ce parametre, sinon une presélection est servie a tous.
- Le leurre du pot de miel porte `id="esw-piege"` : deux formulaires CF7 sur une meme page doubleraient l'identifiant (sans effet visible, le champ est masque).
- Le message « Undefined value was submitted through this field. » (valeur hors liste) n'est pas traduit par CF7 ; seul un envoi trafique le voit.
- Contenu local pose par script jetable (`Document::save()`, `--user=1`), a refaire en preprod : formulaire 72 (gabarit, sujet « Demande de diagnostic — [prenom] [nom] », corps, messages), page 125 (`hide_title`, `esw_footer_sans_appel`), texte alternatif de la photo 123, elements « Contact » des menus 3 et 4 passes en page.
- Les elements « Realisations » et « Services » des menus restent des liens personnalises.
- **Peu de marge dans le cercle en etat d'erreur** : le champ message passe de 110 a 80 px en etat `invalid` pour rendre la hauteur des messages ; coin du titre a 0,987 R a 1440 et 0,989 R a 1100 (2026-12-24). Ne rien ajouter au gabarit sans resserrer ailleurs.

## Tests

- Pas de test automatise. PHPCS, `node --check`. Pages `/`, `/services/`, `/services/{slug}/`, `/realisations/`, `/contact/` en 200.
- Envois par l'API REST de CF7 : champs vides → 4 messages (nom, prenom, e-mail, message trop court) ; valeur de service inventee → refusee ; envoi valide → `mail_sent` ; leurre rempli → `spam`. Presélection : `?service=boutique-en-ligne` coche « Boutique en ligne ». Liens d'appel de `/services/` et `/services/site-vitrine/` portent `?service=`.
- Mesure le 2026-11-30 en Chrome headless (agent render-inspector) a 1440, 1100, 800 et 390 : `scrollWidth` egal a la fenetre partout ; 1440 : cercle 864 a cote de la colonne, deborde de 86 px a droite sans defilement, traces a dashoffset 0, grille 2 colonnes, bouton 340 × 62 creme au survol (pastille 328 px) ; 1100 : cercle 800 sous la colonne ; 800 : carte 736 rayon 40 ; 390 : carte 350 rayon 28, champs rayon 16, bouton pleine largeur, pastille de la photo visible, anneau en coin. Liste deroulante : ouverture, resume « Site vitrine, Je ne sais pas encore », Echap rend le focus. Remerciement « Merci Marie, c'est bien recu. » focalise. Anneau orange sous la photo (`elementFromPoint` en 3 points).
- 2026-12-24, Chrome headless : textes servis (`curl`) ; `scrollWidth` sans debordement a 1440, 1100, 800 (colonne de gauche) et 390 ; formulaire vide → 4 messages, telephone non reclame ; message trop court → « Dites-m'en un peu plus sur votre projet. » ; remerciement « Merci Paul, c'est bien recu. » par le vrai script de CF7, reponse du serveur simulee (`fetch` remplace), sans courriel envoye.
- Turnstile, 2026-12-24 : envoi REST sans jeton refuse (`validation_failed`) ; Chrome headless a 1440, 1100, 390, 360 et 320 sans debordement, au repos, champs vides et verification refusee ; `/contact/` : aucun cookie, seul hote tiers `challenges.cloudflare.com`, cle `persist:qlwapp:2` (WhatsApp) en stockage local.
- Courriel HTML, 2026-12-26 : compose par CF7 en local sans envoi (`multipart/alternative`, logo joint, balises saisies echappees, bloc telephone absent si vide, texte brut sans le reglage) ; Chrome headless a 680 et 390. **Non verifie** : vraies messageries.
- Non verifie : etat d'erreur a 1100 a l'ecran (mesure seulement), console JS et requetes en echec (non exposees par l'outil), Firefox et Safari, editeur Elementor (choix du formulaire, apercu, relance par `element_ready`), lecteur d'ecran reel, vrai appareil tactile, envoi sans JS, reception reelle du courriel (boite locale non relue), envoi humain reel avec jeton Turnstile valide.

## Journal

> Entrees en ajout, la plus recente en premier. Au-dela de 250 lignes, de 15 ko ou de 10 entrees, le
> journal ancien s'archive dans `archives/<fiche>-journal.md` (voir `09-memoire.md`).

### 2026-12-26 — evolution (courriel de notification en HTML)

Service `MailHtml`, gabarit `cercle`, reglage `esw_mail` pose sur le formulaire 72 en local.

- **Difficulte** : sur telephone, un nom ou une adresse longue debordait du cercle.
- **Solution** : au-dela d'un seuil (`longueur`), le cercle devient une carte arrondie sous 600 px.
- **Difficulte** (revue) : une adresse valide comme `x?bcc=…@…` ajoutait une copie cachee au lien « Repondre » ; `esc_url` ne protege pas la syntaxe `mailto:`.
- **Solution** : adresse passee par `rawurlencode` (sauf `@`) ; `(0)` retire des numeros internationaux dans `tel:`. Ecarte : libelles en `__()`, site en francais seulement.

### 2026-12-24 — correctifs d'accessibilite (audit `.claude/audits/2026-12-24-web-moderne.md`)

Envoi refuse : le focus va au premier champ en erreur (`erreurs()` dans `contact-formulaire.js`), car il restait sur le bouton, erreurs hors ecran sur telephone. CF7 emet `wpcf7invalid` **avant** de marquer les champs : d'ou le `setTimeout( 0 )`. Lien du remerciement : survol en sauge pale (l'orange fait 2,6:1 sur le teal).

### 2026-12-24 — evolution (textes)

Textes de la colonne de gauche, du formulaire et du remerciement, titre et meta SEO. Aucun code : page 125 (`Document::save()`), formulaire 72 (`WPCF7_ContactForm::save()`), a reporter en preprod.

- **Difficulte** : declencher `wpcf7mailsent` a la main affiche « Merci, c'est bien recu. » sans prenom, ce qui ressemble a un defaut.
- **Solution** : le script lit `detail.inputs`, que seul CF7 remplit ; tester en remplacant `window.fetch` par une reponse `mail_sent`, puis envoyer le vrai formulaire.

### 2026-11-30 — creation

Formulaire CF7 72, page Contact 125 en Elementor autour du widget Formulaire de contact, services du formulaire lus dans le type de contenu et coches depuis les liens d'appel, bouton d'envoi en pilule, pot de miel et balisage manuel repris de la bibliotheque.

**Difficulte** : le cercle mesurait 0 × 0 en grand ecran — le widget est dans `.e-con-inner` (conteneur boxed), pas enfant direct de `.e-con`, et `--esw-contact-d` n'etait jamais defini ; puis le formulaire en erreur sortait du disque (1,077 R). Ensuite, deux `use` ajoutes par `sed` sur des fichiers repasses en CRLF par Python ne s'etaient pas ecrits : PHPCS est passe, les pages Services rendaient une erreur fatale.
**Solution** : selecteur `:is( .e-con, .e-con-inner ) > .elementor-widget…` ; resume CF7 masque en etat invalide et hauteurs resserrees (0,99 R) ; apres toute modification PHP, verifier les pages en HTTP (PHPCS ne detecte pas une classe introuvable), et ecrire les fichiers sans conversion de fins de ligne.

Revue (code, WordPress, securite) : couleurs en jetons, prenom remplace par `split` / `join`, ecouteur retire hors du DOM, URL non echappee deux fois dans `LienService::dansHtml()`, formulaires du reglage lus une fois, `default:` du gabarit remplace, bornes de longueur et `Reply-To` simplifie dans le formulaire 72. Ecartes : regex de classe dans `BalisageManuel` et `id` du leurre (code de la bibliotheque, un seul formulaire par page), feuille du leurre imprimee par CF7 dans le `<head>` (chargement global par defaut). Restent en configuration : Turnstile, expediteur et SMTP, information RGPD.
