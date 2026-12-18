<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;


final class Disponibilite
{
    /**
     * Retourne true si le bungalow est libre pour [arrivee, depart[.
     *
     * @param PDO      $db                  connexion SQLite
     * @param int      $idBungalow          identifiant du bungalow
     * @param string   $arrivee             date AAAA-MM-JJ (nuit incluse)
     * @param string   $depart              date AAAA-MM-JJ (nuit exclue)
     * @param int|null $ignorerReservation  
     *                                     
     */
    public static function estLibre(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $ignorerReservation = null
    ): bool {
        // 1) Réservations CONFIRMEE en conflit
        $sqlResa = <<<'SQL'
            SELECT COUNT(*)
            FROM reservation
            WHERE id_bungalow = :id_bungalow
              AND statut = 'CONFIRMEE'
              AND arrivee < :depart
              AND depart  > :arrivee
        SQL;
        $paramsResa = [
            ':id_bungalow' => $idBungalow,
            ':arrivee'     => $arrivee,
            ':depart'      => $depart,
        ];
        if ($ignorerReservation !== null) {
            $sqlResa .= ' AND id <> :ignorer';
            $paramsResa[':ignorer'] = $ignorerReservation;
        }
        $stmt = $db->prepare($sqlResa);
        $stmt->execute($paramsResa);
        if ((int) $stmt->fetchColumn() > 0) {
            return false;
        }

        // 2) Fermetures en conflit (mêmes bornes : debut inclus, fin exclu)
        $sqlFerm = <<<'SQL'
            SELECT COUNT(*)
            FROM fermeture
            WHERE id_bungalow = :id_bungalow
              AND debut < :depart
              AND fin   > :arrivee
        SQL;
        $stmt = $db->prepare($sqlFerm);
        $stmt->execute([
            ':id_bungalow' => $idBungalow,
            ':arrivee'     => $arrivee,
            ':depart'      => $depart,
        ]);

        return (int) $stmt->fetchColumn() === 0;
    }
}