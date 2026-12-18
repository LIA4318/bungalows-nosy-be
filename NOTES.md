# Notes du binôme

**Binôme :** RAKOTONDRINA Liantsoa (ETU004318) et IONY JOHNSON (ETU003939)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A (ETU004318) | Personne B (ETU003939) |
|---|---|---|
| 1 | Validation (R1, R3, R4) | Disponibilité (R2) |
| 2 | Saisons, week-end, séjour minimal (R5-R7) | Remises, taxe, acompte (R8-R12) |
| 3 | Annulation (R13, R14) | Réservation sûre (R9, R15) |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

- `Disponibilite` : contrôle de chevauchement (R2) — deux `SELECT COUNT(*)` préparés sur `reservation` (statut `CONFIRMEE`) et `fermeture`, avec paramètre `ignorerReservation` pour modification ultérieure.
- `Remises` : remise longue durée (R8), remise fidélité (R9, comptage des séjours terminés par courriel), choix de la plus forte (R10), arrondi entier.

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | R2 | Départ le jour J, arrivée le jour J | Pas de chevauchement (`arrivee < depart` strict) | Ylang 16→18 jan accepté |
| 2 | R2 | Réservation `ANNULEE` | Ne bloque plus | Filtre `statut = 'CONFIRMEE'` dans la requête |
| 3 | R2 | Fermeture avec mêmes bornes qu'une réservation | `debut < depart AND fin > arrivee` | Vanille 2→4 mars refusé, 27 fév→1 mars accepté, 8→10 mars accepté |
| 4 | R9 | Courriel avec majuscules/espaces | `lower(trim(email)) = :email` | Test avec `FALY@exemple.mg` |
| 5 | R9 | Séjour en haute saison | Fidélité non applicable (0 %) | Exemple E : aucune remise |
| 6 | R10 | Égalité de pourcentage longue durée / fidélité | Longue durée retenue | `$pLongue >= $pFidelite` |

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

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.

