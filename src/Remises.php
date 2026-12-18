<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/**
 * Remises sur le sous-total des nuits (R8 à R10).
 *
 * R8  : longue durée — 10 % dès 7 nuits, 15 % dès 14 nuits.
 * R9  : fidélité — 5 % dès 2 séjours terminés, 8 % dès 5 séjours terminés.
 *       Ne s'applique PAS si au moins une nuit est de haute saison.
 *       Le courriel identifie le client (majuscules et espaces autour ignorés).
 *       Séjour terminé = réservation CONFIRMEE dont le départ <= date du jour.
 * R10 : non-cumul — la plus forte gagne ; à égalité, la longue durée.
 *       Remise en ariary = sous_total × pourcentage / 100,
 *       arrondie à l'ariary le plus proche (0,5 vers le haut).
 */
final class Remises
{
    /** Pourcentage de remise longue durée selon le nombre de nuits (R8). */
    public static function longueDuree(int $nuits): int
    {
        if ($nuits >= 14) {
            return 15;
        }
        if ($nuits >= 7) {
            return 10;
        }
        return 0;
    }

    /**
     * Pourcentage de remise fidélité selon le nombre de séjours terminés (R9).
     * Retourne 0 si le client n'a pas droit (moins de 2 séjours, ou haute saison).
     */
    public static function fidelite(int $sejoursTermines, bool $contientHauteSaison): int
    {
        if ($contientHauteSaison) {
            return 0; // R9 : non applicable si au moins une nuit est de haute saison
        }
        if ($sejoursTermines >= 5) {
            return 8;
        }
        if ($sejoursTermines >= 2) {
            return 5;
        }
        return 0;
    }

    /**
     * Nombre de séjours terminés pour un courriel, à la date du jour (R9).
     * Séjour terminé = réservation CONFIRMEE dont le départ <= date du jour.
     * Le courriel est comparé sans tenir compte des majuscules ni des espaces autour.
     */
    public static function sejoursTermines(PDO $db, string $email, string $dateDuJour): int
    {
        $email = strtolower(trim($email));
        $stmt = $db->prepare(<<<'SQL'
            SELECT COUNT(*)
            FROM reservation
            WHERE statut = 'CONFIRMEE'
              AND lower(trim(email)) = :email
              AND depart <= :jour
        SQL);
        $stmt->execute([':email' => $email, ':jour' => $dateDuJour]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Choisit la remise à appliquer (R10).
     *
     * @param int  $sousTotal             somme des prix des nuits
     * @param int  $nuits                 nombre de nuits du séjour
     * @param int  $sejoursTermines       séjours terminés du client à la date du jour
     * @param bool $contientHauteSaison   true si au moins une nuit est de haute saison
     *
     * @return array{pourcentage:int, type:string, montant:int}
     *         type vaut 'longue_duree', 'fidelite' ou 'aucune'
     */
    public static function choisir(
        int $sousTotal,
        int $nuits,
        int $sejoursTermines,
        bool $contientHauteSaison
    ): array {
        $pLongue   = self::longueDuree($nuits);
        $pFidelite = self::fidelite($sejoursTermines, $contientHauteSaison);

        // R10 : la plus forte gagne ; à égalité, la longue durée.
        if ($pLongue >= $pFidelite && $pLongue > 0) {
            return [
                'pourcentage' => $pLongue,
                'type'        => 'longue_duree',
                'montant'     => self::arrondirPourcentage($sousTotal, $pLongue),
            ];
        }
        if ($pFidelite > 0) {
            return [
                'pourcentage' => $pFidelite,
                'type'        => 'fidelite',
                'montant'     => self::arrondirPourcentage($sousTotal, $pFidelite),
            ];
        }
        return ['pourcentage' => 0, 'type' => 'aucune', 'montant' => 0];
    }

    /**
     * Remise en ariary = sous_total × pourcentage / 100,
     * arrondie à l'ariary le plus proche (0,5 vers le haut), en entiers (R10).
     *
     * Formule du TP : intdiv(valeur * pourcentage + moitié_du_diviseur, diviseur)
     * avec diviseur = 100 et moitié = 50.
     */
    private static function arrondirPourcentage(int $valeur, int $pourcentage): int
    {
        return intdiv($valeur * $pourcentage + 50, 100);
    }
}