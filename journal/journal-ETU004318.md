# Journal de bord individuel

**Nom et prénom :** RAKOTONDRINA Liantsoa
**Numéro étudiant :** ETU004318
**Binôme avec :** IONY JOHNSON (ETU003939)

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 1 | 18/12 11h15 | 1 | Disponibilité (R2) : requête SQL réservations + fermetures | `e052b56` | 7 cas du niveau 1 (Ylang 16→18 jan accepté, Vanille 2→4 mars refusée) | Deux SELECT COUNT(*) préparés, pas de boucle PHP ; paramètre `ignorerReservation` prévu |
| 2 | 18/12 11h45 | 2 | Remises longue durée et fidélité, non-cumul (R8-R10) | `f466d71` | Exemples A, B, C, D, D2, E, F, G, H : 9/9 | Arrondi entier `intdiv(valeur*p + 50, 100)` ; égalité → longue durée |
| 3 | 18/12 12h30 | 2 | Taxe de séjour (R11) et acompte (R12) | `2e76a1a` | Taxe 5/5 (A, B, D, F plafonné, H) ; acompte 8/8 (A à H, dont G net entier) | Taxe 2 000 Ar × adultes × min(nuits, 7) ; acompte 30 % arrondi millier sup., net entier si < 7 jours |
| 4 | 18/12 13h30 | 3 | Réservation sûre en transaction (R15) + script de concurrence | `HASH_RESERVATION` | `concurrence.php` : (a) double = OUI sans verrou, (b) refusée avec `BEGIN IMMEDIATE` | Drapeau `$enTransaction` pour rollback (car `$db->inTransaction()` ne fonctionne pas avec `exec('BEGIN IMMEDIATE')`) |
| 5 | 18/12 14h00 | 3 | Routes `POST /reserver` et `POST /annuler/@id`, calcul du devis complet | `HASH_ROUTES` | Devis A : 612 000 / 184 000 ; réservation + annulation testées | Warning `use Flight;` supprimé (classe globale) |

## Relectures croisées

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | | | |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |
