# Journal d'usage de l'IA individuel

**Nom et prénom :** RAKOTONDRINA Liantsoa
**Numéro étudiant :** ETU004318
**Binôme avec :** IONY JOHNSON (ETU003939)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 11h15 | Assistant IA, modèle | Écrire Disponibilite (R2) | Modifiée | Requête en deux SELECT préparés au lieu d'un UNION ALL, plus sûre avec PDO ; ajout du paramètre `ignorerReservation` | 7/7 tests du niveau 1 | `e052b56` |
| 2 | 11h45 | Assistant IA, modèle | Écrire Remises (R8-R10) | Gardée | Vérifié l'arrondi entier sur les 9 exemples du TP, aucun float | 9/9 tests des remises | `f466d71` |
| 3 | 12h30 | Assistant IA, modèle | Écrire Taxe (R11) et Acompte (R12) | Modifiée | Acompte arrondi millier sup. en entiers `intdiv(net*30 + 99900, 100000) * 1000`, plafonné au net ; taxe plafonnée à 7 nuits | Taxe 5/5, acompte 8/8 (dont G net entier) | `2e76a1a` |

## Bilan personnel

1. L'IA a proposé un `UNION ALL` pour la disponibilité ; je l'ai remplacé par deux `SELECT COUNT(*)` préparés, plus lisibles et sans risque de liaison multiple du même paramètre `:ignorer`.
2. J'ai compris la condition unique de chevauchement `arrivee1 < depart2 ET arrivee2 < depart1` : le départ le jour J et l'arrivée le jour J ne se chevauchent pas.
3. R10 : les remises ne se cumulent pas, la plus forte gagne, et à égalité la longue durée l'emporte.
4. R12 : l'arrondi au millier supérieur se fait en entiers avec `intdiv(net*30 + 99900, 100000) * 1000`, sans float.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
