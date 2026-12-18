# Notes du binôme

**Binôme :** RAKOTONDRINA Liantsoa (ETU004318) et IONY JOHNSON (ETU003939)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A (IONY JOHNSON, ETU003939) | Personne B (RAKOTONDRINA Liantsoa, ETU004318) |
|---|---|---|
| 1 | Validation (R1, R3, R4) | Disponibilité (R2) |
| 2 | Saisons, week-end, séjour minimal (R5-R7) | Remises, taxe, acompte (R8-R12) |
| 3 | Annulation (R13, R14) | Réservation sûre (R9, R15) |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

- `Validation` (A) : R1 (dates), R3 (capacité), R4 (adulte, 30 nuits).
- `Tarif` (A) : `saison()` R5, `estWeekEnd()` R6, `prixNuit()` R6, `sejourMinimal()` R7.
- `Annulation` (A) : `taux()` R13/R14, `annuler()` R13.
- `Disponibilite` (B) : contrôle de chevauchement (R2) — deux `SELECT COUNT(*)` préparés sur `reservation` (statut `CONFIRMEE`) et `fermeture`, avec paramètre `ignorerReservation` pour modification ultérieure.
- `Remises` (B) : remise longue durée (R8), remise fidélité (R9, comptage des séjours terminés par courriel), choix de la plus forte (R10), arrondi entier.
- `Taxe` (B) : taxe de séjour 2 000 Ar × adultes × min(nuits, 7) (R11).
- `Acompte` (B) : 30 % du net arrondi au millier supérieur, net entier si arrivée dans moins de 7 jours (R12).
- `Reservation` (B) : insertion en transaction `BEGIN IMMEDIATE` (R15), avec drapeau `$enTransaction` pour rollback.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R1 | `2027-2-5` | refusé (format strict) | `curl` |
| 2 | R1 | `2027-02-30` | refusé | `curl` |
| 3 | R3 | 5 enfants | 2+3=5 > 4 → refus | Vanille 2/5 |
| 4 | R5 | 15/12–05/01 | `ou`, pas `et` | 9 dates |
| 5 | R6 | vendredi + haute | multiplié (324 000) | 16 juil |
| 6 | R7 | 24→27 déc | refus (5 nuits min.) | testé |
| 7 | R14 | 14/07 vs 15/07 | 30 % vs 70 % | testé |
| 8 | R2 | Départ le jour J, arrivée le jour J | Pas de chevauchement (`arrivee < depart` strict) | Ylang 16→18 jan accepté |
| 9 | R2 | Réservation `ANNULEE` | Ne bloque plus | Filtre `statut = 'CONFIRMEE'` dans la requête |
| 10 | R2 | Fermeture avec mêmes bornes qu'une réservation | `debut < depart AND fin > arrivee` | Vanille 2→4 mars refusé, 27 fév→1 mars accepté, 8→10 mars accepté |
| 11 | R9 | Courriel avec majuscules/espaces | `lower(trim(email)) = :email` | Test avec `FALY@exemple.mg` |
| 12 | R9 | Séjour en haute saison | Fidélité non applicable (0 %) | Exemple E : aucune remise |
| 13 | R10 | Égalité de pourcentage longue durée / fidélité | Longue durée retenue | `$pLongue >= $pFidelite` |
| 14 | R11 | Séjour de 14 nuits | Taxe plafonnée à 7 nuits | Exemple F : 28 000 Ar pour 14 nuits |
| 15 | R12 | Arrivée dans moins de 7 jours | Net entier exigé | Exemple G : date du jour 2027-02-26, arrivée 2027-03-01 → 2 340 000 |
| 16 | R15 | Deux clients simultanés | Transaction `BEGIN IMMEDIATE` : la seconde est refusée | `concurrence.php` |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison (seuils ×2) | Pénalité % |
|---|---|---|---|
| ≥ 14 | ≥ 28 | 0 % |
| 7 à 13 | 14 à 27 | 30 % |
| 2 à 6 | 4 à 13 | 70 % |
| 0 ou 1 (ou arrivée dépassée) | 0 à 3 (ou arrivée dépassée) | 100 % |

## Réponses aux questions

1. **Question 1** : Chevauchement ⟺ `arrivee1 < depart2 ET arrivee2 < depart1`. Vérifié sur les 4 cas du tableau : 10→14 / 14→16 non, 10→14 / 13→15 oui, 10→20 / 12→13 oui, 10→12 / 10→12 oui.
2. **Question 2** : Une arrivée le jour d'un départ est acceptée parce que le jour du départ n'est pas une nuit occupée. Exemple réel : un client quitte le bungalow le 14 au matin, un autre arrive le 14 à midi — le bungalow est libre pour la nuit du 14 (nettoyage entre les deux).
3. « Non cumulable » (R10) : les deux remises sont calculées, la plus forte gagne (ex. C). « Non applicable » (R9) : la fidélité est interdite en haute saison (ex. E).
4. Exemple F : 2 adultes, 14 nuits → taxe = 2 000 × 2 × 7 = 28 000 (plafonnée aux 7 premières nuits, R11).
5. 14/07 = moyenne → seuils normaux (30 %). 15/07 = haute → seuils doublés (70 %). Seule la nuit d'arrivée compte (R14).
6. `DELETE` perd l'historique des pénalités/remboursements et les séjours terminés utiles à R9.
7. **Question 7** : Sans verrou : (1) client A vérifie `estLibre` → libre ; (2) client B vérifie `estLibre` → libre aussi (A n'a pas encore inséré) ; (3) A insère ; (4) B insère → deux réservations confirmées. Avec `BEGIN IMMEDIATE` : le verrou d'écriture est acquis dès le `BEGIN`. B attend que A ait terminé (COMMIT ou ROLLBACK) avant de pouvoir vérifier. Quand B obtient le verrou, la réservation de A est visible et `estLibre` retourne `false`.

## Bogue le plus instructif

**Symptôme** : 500 `Failed opening required vendor/autoload.php`.
**Cause** : `composer install` non lancé après le clone.
**Correction** : `composer install`, puis `composer dump-autoload`.
**Leçon** : `vendor/` ne se commit pas mais s'installe sur chaque machine.

**Incident complémentaire — 500 sur POST `/devis`** : `calculerDevis()` appelait `Dates::nuits()` depuis l'espace global sans importer `Bungalows\Dates`. L'ouverture directe de `/devis` renvoyait aussi 405, car seule la méthode POST était déclarée.
**Correction** : ajout de `use Bungalows\Dates;` et d'une route GET `/devis` qui affiche le formulaire.
**Vérification** : GET et POST `/devis` répondent 200 ; lint PHP OK ; disponibilité 7/7, acompte 8/8 et taxe 5/5. Commit `7330602`.
