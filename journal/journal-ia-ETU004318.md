# Journal d'usage de l'IA individuel

**Nom et prénom :** RAKOTONDRINA Liantsoa
**Numéro étudiant :** ETU004318
**Binôme avec :** IONY JOHNSON (ETU003939)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 11h15 | Assistant IA, modèle | Écrire Disponibilite (R2) | Modifiée | Requête en deux SELECT préparés au lieu d'un UNION ALL, plus sûre avec PDO ; ajout du paramètre `ignorerReservation` | 7/7 tests du niveau 1 | `e052b56` |
| 2 | 11h45 | Assistant IA, modèle | Écrire Remises (R8-R10) | Gardée | Vérifié l'arrondi entier sur les 9 exemples du TP, aucun float | 9/9 tests des remises | `77b95f0` |
| 3 | 12h30 | Assistant IA, modèle | Écrire Taxe (R11) et Acompte (R12) | Modifiée | Acompte arrondi millier sup. en entiers `intdiv(net*30 + 99900, 100000) * 1000`, plafonné au net ; taxe plafonnée à 7 nuits | Taxe 5/5, acompte 8/8 (dont G net entier) | `729e265` |
| 4 | 13h30 | Assistant IA, modèle | Écrire Reservation (R15) et concurrence.php | Modifiée | Drapeau `$enTransaction` pour rollback (car `$db->inTransaction()` ne fonctionne pas avec `exec('BEGIN IMMEDIATE')`) | `concurrence.php` : (a) double = OUI, (b) refusée | `def376c` |
| 5 | 14h00 | Assistant IA, modèle | Écrire les routes `/reserver` et `/annuler/@id` | Modifiée | Adaptation aux noms réels du binôme : `Tarif::prixNuit($date, $prixBase)` (ordre des arguments), `Tarif::saison($date)` retourne un `int` (150/120/100) et non une chaîne, `Annulation::annuler()` retourne `[$penalite, $remb, $reste]` | `php -l` OK, devis A + réservation + annulation testés à la main | `def376c` |
| 6 | 14h34 | Assistant IA (Copilot SDK, modèle non indiqué) | Diagnostiquer le 500 sur `/devis` et le 405 lors de son ouverture directe | Modifiée | Import de `Bungalows\Dates` ajouté et route GET `/devis` ajoutée pour afficher le formulaire | GET et POST `/devis` : 200 ; lint PHP OK ; tests disponibilité 7/7, acompte 8/8, taxe 5/5 | `7330602` |

## Bilan personnel

1. L'IA a proposé un `UNION ALL` pour la disponibilité ; je l'ai remplacé par deux `SELECT COUNT(*)` préparés, plus lisibles et sans risque de liaison multiple du même paramètre `:ignorer`.
2. J'ai compris la condition unique de chevauchement `arrivee1 < depart2 ET arrivee2 < depart1` : le départ le jour J et l'arrivée le jour J ne se chevauchent pas.
3. R10 : les remises ne se cumulent pas, la plus forte gagne, et à égalité la longue durée l'emporte.
4. R12 : l'arrondi au millier supérieur se fait en entiers avec `intdiv(net*30 + 99900, 100000) * 1000`, sans float.
5. R15 : `BEGIN IMMEDIATE` acquiert un verrou d'écriture dès le début de la transaction ; `$db->inTransaction()` ne détecte pas une transaction ouverte par `exec('BEGIN IMMEDIATE')`, d'où le drapeau `$enTransaction` pour le rollback.
6. Dans une route PHP en espace global, les classes namespacées comme `Bungalows\Dates` doivent être importées. Les méthodes HTTP d'une route sont distinctes : le formulaire POST ne rend pas automatiquement l'URL consultable en GET.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.
