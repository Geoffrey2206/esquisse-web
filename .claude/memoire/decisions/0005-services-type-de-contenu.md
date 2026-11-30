# 0005 — Services en type de contenu, une page par service sans maquette

**Statut** : accepte · **Date** : 2026-11-30

> Un ADR **ne s'enrichit pas**. S'il est remis en cause, en ecrire un nouveau et passer
> celui-ci en `**Statut** : remplace par NNNN`.

## Contexte

Les services apparaissaient sur l'accueil (widget Services, cartes saisies dans un répéteur). La maquette « Services » les reprend tous sur une seule page, un article par service (formules, ce qui est inclus, appel), avec des ancres. L'utilisateur veut aussi une page par service (`/services/{slug}/`), que la maquette ne dessine pas.

## Options

1. **Répéteur d'un widget de la page Services** : rapide, mais les cartes de l'accueil seraient une seconde saisie, et une page par service impossible.
2. **Type de contenu, champs en ACF déclarés dans le code** : même solution que les réalisations (ADR 0003), une saisie pour l'accueil, la page Services et la page du service.
3. **Page Elementor par service** : mise en page libre pour la cliente, mais rien de commun entre les pages, et l'accueil et la page Services ne peuvent pas les lire.

## Decision

Option 2, choix de l'utilisateur pour la page par service, la page liste en Elementor et le branchement de l'accueil dans la même branche.

- Type `esw_service`, adresse `/services/{slug}/`, **sans archive** : la page Elementor « Services » garde `/services/`, son en-tête, ses engagements et sa FAQ restent éditables ; un widget maison liste les services.
- Titre = nom, extrait = texte de la carte de l'accueil, image mise en avant = photo, attribut « Ordre » = rang ; le reste en champs ACF préfixés `esw_service_`, lus par `get_post_meta()`.
- La **page du service** est un gabarit du thème conçu sans maquette, dans la charte : elle prolonge l'article de la page Services (texte libre de l'éditeur, projets du type lié, questions propres, autres services). Son appel est un template Elementor, la seule partie éditable dans Elementor.
- FAQ et engagements **communs** dans la page Elementor ; questions **propres** à un service en champs.

## Consequences

- Le widget Services de l'accueil perd son répéteur : textes, photos et cadrage mobile se saisissent dans le service ; le widget ne règle que la sélection, l'ordre et le libellé du lien. Les réglages `cartes` enregistrés avant sont ignorés.
- Les libellés des sections de la page d'un service (« Selon votre besoin, pas plus. », « Des projets de ce type. »…) sont dans le code, traduisibles mais pas éditables : à rouvrir si la cliente veut les changer, en déplaçant les en-têtes dans des templates Elementor.
- Une page enfant de « Services » prendrait l'adresse d'un service du même nom.
- À rouvrir si une maquette de la page service arrive : elle remplace la mise en page actuelle, pas le modèle de données.
