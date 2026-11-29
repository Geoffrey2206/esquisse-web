# <Nom de la fonctionnalite>

**Domaine** : <domaine> · **Creee** : AAAA-MM-JJ · **Derniere intervention** : AAAA-MM-JJ

> Une fonctionnalite n'a **qu'une seule fiche** sur toute la vie du projet. Une nouvelle
> intervention sur le meme sujet enrichit celle-ci : la tete est reecrite, le journal recoit
> une entree. On ne cree jamais de seconde fiche.

## Objectif metier

<Le besoin, pas l'implementation. Comprehensible par le client.>

## Decisions en vigueur

<Les choix techniques actuels et **les alternatives ecartees, avec leur raison**. C'est ce
qui evite de reouvrir un debat deja tranche. Une decision remplacee est remplacee ici,
pas juxtaposee a l'ancienne.>

- 
- Ecarte : <option> — <pourquoi>

## Fichiers et fonctions

<Les chemins et les points d'entree. C'est ce qui permet de cibler sans relire le code.>

- `chemin/vers/Fichier.php` — <role>
- `Classe::methode()` — <ce qu'elle fait, d'ou elle est appelee>

## Points de vigilance

<Ce qu'il faut savoir avant de modifier. Les invariants non evidents.>

## Tests

- `tests/...` — <ce qui est couvert>

## Journal

> Entrees en ajout, la plus recente en premier. Au-dela de 250 lignes, de 15 ko ou de 10 entrees, le
> journal ancien s'archive dans `archives/<fiche>-journal.md` (voir `09-memoire.md`).

### AAAA-MM-JJ — <creation | evolution | correctif>

<Ce qui a change.>

**Difficulte** : <s'il y en a eu une — sinon l'ecrire, c'est une information aussi>
**Solution** : <ce qui a ete retenu, et pourquoi>
