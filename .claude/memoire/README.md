# Memoire projet

Cette memoire est **la porte d'entree du projet**, pas le code. Avant toute fonctionnalite ou correctif, on route par elle pour savoir quels fichiers ouvrir et quelles fonctions viser.

## Cascade

```
INDEX.md                          ← injecte a chaque session — mots-cles → domaine
└─ domaines/<domaine>/INDEX.md    ← lu a la demande — fichiers, fonctions, pieges
   └─ features/*.md               ← lu si l'index du domaine y renvoie
      problemes/*.md
```

L'index racine grandit avec le nombre de **domaines**, pas de fonctionnalites : c'est ce qui borne son cout.

## Commandes

| Commande | Quand |
|---|---|
| `/web-core:feature-start <nom>` | Avant de coder — route et cible |
| `/web-core:feature-close` | Apres — enrichit la fiche, met a jour les index |
| `/web-core:fix-log` | Apres un correctif — fiche probleme et synthese |
| `/web-core:memo-sync` | Periodiquement — coherence, doublons, promotions |

## Regles

1. **Enrichir, jamais accumuler.** Un sujet = une fiche, sur toute la vie du projet.
2. **Trois fiches avant de creer un domaine.** Avant, tout va dans `general/`.
3. **Une fiche, un seul domaine.** Les autres index la referencent par lien.
4. **Domaine metier au premier niveau**, pas la couche technique.
5. **Une fiche decrit et pointe**, elle ne recopie pas de code — sinon elle devient fausse au premier changement.
6. **Les mots-cles de l'index racine font le ciblage** : le vocabulaire reellement employe dans les demandes, synonymes et vocabulaire metier du client compris — pas seulement les noms techniques. Dedoublonnes.
7. **La taille se paie a chaque demande.** Fiche au-dela de 250 lignes, 15 ko ou 10 entrees de journal : on archive le journal (voir `09-memoire.md`). Index de domaine : une ligne par fichier.
8. **Aucune mention d'assistance IA.**

Gabarits : `GABARIT-feature.md`, `GABARIT-probleme.md`, `GABARIT-adr.md`.
Documentation complete : `09-memoire.md` du plugin `web-core`.
