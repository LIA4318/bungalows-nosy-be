# Notes du binôme

**Binôme :** Prénom NOM (A) et Prénom NOM (B)
**Groupe / classe :**

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | | Disponibilite (R2)|
| 2 | |Remise , taxe, accompte (R8-R12) |
| 3 | |Reservation sure (r9-R15) |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).
-`Disponibilite`: controle de chevauchement (R2): deux SELECT COUNT (*) preparer sur `reservation ` (statut `CONFIRMEE`) et `fermeture`, avec pparametre `ignorerReservation` popur modification ulterieure

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Réponses aux questions

1. 
2. 

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
