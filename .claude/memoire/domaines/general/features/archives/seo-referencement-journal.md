# Journal archive — Referencement (SEO)

Fiche : [seo-referencement.md](../seo-referencement.md). Entrees les plus recentes en premier.

### 2026-12-22 — evolution (pages de service, meta unique)

Site vitrine valide et reporte (Yoast, champs du service 113, 5 questions). Les pages servaient deux meta description (Hello + Yoast). **Solution** : `Seo\DescriptionUnique`, Hello en repli seulement ; revue WordPress : sortie avant Yoast hors contenu singulier, appel protege par `try`.

Entrees anterieures : [archives/seo-referencement-journal.md](archives/seo-referencement-journal.md).

### 2026-12-22 — evolution (page Services)

Textes valides section par section dans Notion puis reportes (page 119 par `Document::save()`, services 113-116 par `update_field`, Yoast, alt du media 112). Balisage FAQPage generalise (`Support\BalisageFaq`, trois appelants). Livraison par zone tranchee : zones d'expedition WooCommerce dans la boutique standard (carte de l'accueil gardee), livraison locale par secteur au sur-mesure.
**Difficulte** : pas d'outil de mesure de pixels pour les titres et metas (ni Pillow ni fontTools). **Solution** : lecture directe de `cmap` / `hmtx` d'`arial.ttf` en Python (script jetable).
**Difficulte** (revue) : le balisage retirait les balises d'une reponse que la page affiche echappee, et la question entrait brute dans le JSON-LD. **Solution** : memes filtres que l'accordeon (`Accordeon::reponse()` pour `wp_kses`, echappement `< > &` sans les apostrophes), question decodee et sans balise ; `FaqBalisee` en priorite 20 et sortie anticipee sur la meta brute.

### 2026-12-14 — creation (accueil)

Etude des requetes locales, h1 de l'accueil, textes valides dans Notion reportes (hero, Services, Methode, Realisations, carte Projet sur mesure, A propos, appel du pied de page), titre et meta Yoast, nom du site, organisation et logo, favicon relie.

**Difficulte** : pas de volumes de recherche (outil web US, pas de Keyword Planner ni de Search Console) ; un titre de 70 caracteres et une meta de 165, coupes par Google ; un favicon importe mais jamais relie (`site_icon` a 0, personnalisateur non publie).
**Solution** : positionnement deduit de qui se classe sur chaque requete ; longueurs mesurees en pixels avec la chasse d'Arial (Pillow absent) ; `site_icon` pose a 185. A refaire avec les requetes reelles de la Search Console d'esquisse-web.fr si elles existent.
