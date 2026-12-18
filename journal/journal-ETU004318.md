# Journal de bord individuel

**Nom et prénom :** RAKOTONDRINA Liantsoa
**Numéro étudiant :** ETU004318
**Binôme avec :** IONY JOHNSON (ETU003939)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 11h15 | 1 | Disponibilité (R2) : requête SQL réservations + fermetures | `e052b56` | 7 cas du niveau 1 (Ylang 16→18 jan accepté, Vanille 2→4 mars refusée) | Deux SELECT COUNT(*) préparés, pas de boucle PHP ; paramètre `ignorerReservation` prévu |
| 2 | 18/12 11h45 | 2 | Remises longue durée et fidélité, non-cumul (R8-R10) | `77b95f0` | Exemples A, B, C, D, D2, E, F, G, H : 9/9 | Arrondi entier `intdiv(valeur*p + 50, 100)` ; égalité → longue durée |
| 3 | 18/12 12h30 | 2 | Taxe de séjour (R11) et acompte (R12) | `729e265` | Taxe 5/5 (A, B, D, F plafonné, H) ; acompte 8/8 (A à H, dont G net entier) | Taxe 2 000 Ar × adultes × min(nuits, 7) ; acompte 30 % arrondi millier supérieur, net entier si arrivée dans moins de 7 jours |
| 4 | 18/12 13h30 | 3 | Réservation sûre en transaction (R15) et script de concurrence | `def376c` | `concurrence.php` : double réservation sans verrou, refusée avec `BEGIN IMMEDIATE` | Drapeau `$enTransaction` pour le rollback car `$db->inTransaction()` ne détecte pas `exec('BEGIN IMMEDIATE')` |
| 5 | 18/12 14h00 | 3 | Routes `POST /reserver` et `POST /annuler/@id`, calcul complet du devis | `def376c` | Devis A : 612 000 / 184 000 Ar ; réservation et annulation testées | Suppression de `use Flight;` : Flight est une classe globale |
| 6 | 18/12 14h34 | Correctif | Avec assistance IA : correction du 500 sur `/devis` et prise en charge du GET | `7330602` | GET `/devis` : 200 ; POST valide `/devis` : 200 ; lint et tests métier OK | Import de `Bungalows\Dates` manquant ; accès direct GET refusé avant l'ajout de la route |
| 7 | 18/12 15h00 | Bonus | Déclencheur SQL anti-chevauchement (`bonus-declencheur.sql`) | `206f1df` | Deux INSERT directs : premier OK, second refusé avec `CHEVAUCHEMENT` | `RAISE(ABORT, 'CHEVAUCHEMENT')` dans un `BEFORE INSERT` |

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `f5394ad` | `Validation::capaciteEtDuree` vérifie `depart > arrivee` avant `ecartJours`, évitant un calcul sur des dates invalides. | `f5394ad` (aucune correction) |
| 2 | `8a6c1dc` | Arrondi de `Tarif::prixNuit` correct et ordre des arguments documenté. | `8a6c1dc` (aucune correction) |
| 3 | `345b903` | Seuils haute saison doublés dans `Annulation::taux` ; le cas `jours < 0` retourne 100 %. | `345b903` (aucune correction) |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | `6aff23f` (posée par le binôme) |
| 2 | `niveau-2` | `869c91b` (posée par le binôme) |
| 3 | `niveau-3` | `def376c` (posée par moi) |
