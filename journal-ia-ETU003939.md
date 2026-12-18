# Journal d'usage de l'IA individuel

**Nom et prénom :** IONY JOHNSON
**Numéro étudiant :** ETU003939
**Binôme avec :** RAKOTONDRINA Liantsoa (ETU004318)

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 1 | 11h20 | Assistant IA, modèle Y | Validation des dates (R1) : format `AAAA-MM-JJ`, arrivée pas dans le passé, départ > arrivée | Modifiée | Lecture stricte avec `Dates::lire` ; refus isolé si date invalide | `curl` avec `2027-02-30` et `2027-2-5` ; départ = arrivée | `91d2e6c` |
| 2 | 11h40 | Assistant IA, modèle Y | Capacité (R3) et adulte/durée (R4) | Modifiée | Arrondi supérieur `intdiv($enfants + 1, 2)` ; 30 nuits max | Vanille 2/5 enfants → refus ; 0 adulte → refus ; 31 nuits → refus | `c05a7b1` |
| 3 | 12h05 | Assistant IA, modèle Y | Route `POST /devis` et affichage des refus | Modifiée | Correction de l'appel `page([...])` (un seul tableau) et ajout des `use Bungalows\...` | 15 essais du niveau 1, date invalide via `curl` | `6aff23f` |
| 4 | 12h20 | Assistant IA, modèle Y | Saison de chaque nuit (R5) | Modifiée | Plage 15/12–05/01 en `OU` (pas `ET`) ; bornes incluses | 9 dates testées (14/07, 15/07, 15/09, 16/09, 14/12, 15/12, 05/01, 06/01) | `3c3252d` |
| 5 | 12h50 | Assistant IA, modèle Y | Prix d'une nuit, week-end, arrondi entier (R6) | Modifiée | Calcul en entiers `intdiv(base*saison*we + 5000, 10000)` ; plus de `float` | Vanille vendredi 5 févr = 216 000 ; vendredi 16 juil = 324 000 | `aa8ffc1` |
| 6 | 13h10 | Assistant IA, modèle Y | Séjour minimal (R7) | Gardée | Test sur toutes les nuits ; 5 nuits si 24/12–01/01, sinon 3 si haute saison | 24→27 déc refus ; 14→16 juil refus ; 20→23 déc accepté | `<hash R7>` |
| 7 | 14h00 | Assistant IA, modèle Y | Taux d'annulation (R13, R14) et table de décision | Modifiée | Seuils doublés en haute saison ; seule la nuit d'arrivée compte | 14 j → 0 %, 7 j → 30 %, 5 j → 70 % ; 14/07 vs 15/07 | `345b903` |
| 8 | 14h30 | Assistant IA, modèle Y | Route `POST /annuler/@id` et erreurs 404/500 | Modifiée | Ajout des `use Bungalows\Annulation`, `Dates`, `Tarif`, `Devis` ; route placée avant `Flight::start()` | `curl` sur `/annuler/3` (Rakoto 27 déc → pénalité 0) | `<hash route annuler>` |

## Bilan personnel

1. L'IA a proposé `<=` pour le chevauchement et un calcul en `float` pour le prix. Je l'ai repéré avec le tableau fait à la main et les jeux d'essai : le cas « 10 → 14 et 14 → 16 » ne doit pas chevaucher, et `180000 × 1,2` donne `215999,99` en flottant.
2. J'ai compris pourquoi la comparaison de textes `AAAA-MM-JJ` fonctionne pour les dates, pourquoi `intdiv(valeur * pourcentage + moitié, diviseur)` arrondit correctement en entiers, et pourquoi `BEGIN IMMEDIATE` sérialise vérification et insertion (R15).
3. R14 : seule la nuit d'arrivée décide de la saison de l'annulation, pas le reste du séjour. R10 : les remises ne se cumulent pas, la plus forte gagne, la longue durée l'emporte à égalité.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [x] Je peux expliquer l'ensemble du code livré.