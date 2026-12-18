<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use Throwable;

/**
 * Réservation sûre (R15).
 * La vérification de disponibilité et l'insertion se font dans la même
 * transaction, verrouillée dès le début par BEGIN IMMEDIATE.
 */
final class Reservation
{
    /**
     * @param array{id_bungalow:int, nom_client:string, email:string,
     *              arrivee:string, depart:string, adultes:int, enfants:int,
     *              net:int, taxe:int, acompte:int, dateDuJour:string} $d
     * @return int id de la réservation créée
     * @throws \RuntimeException si le bungalow n'est pas disponible
     */
    public static function reserver(PDO $db, array $d): int
    {
        $enTransaction = false;
        $db->exec('BEGIN IMMEDIATE');
        $enTransaction = true;
        try {
            if (!Disponibilite::estLibre($db, $d['id_bungalow'], $d['arrivee'], $d['depart'])) {
                throw new \RuntimeException('Bungalow indisponible pour ces dates.');
            }
            $stmt = $db->prepare(<<<'SQL'
                INSERT INTO reservation
                    (id_bungalow, nom_client, email, arrivee, depart,
                     adultes, enfants, statut, net, taxe, verse, cree_le)
                VALUES
                    (:id_bungalow, :nom_client, :email, :arrivee, :depart,
                     :adultes, :enfants, 'CONFIRMEE', :net, :taxe, :verse, :cree_le)
            SQL);
            $stmt->execute([
                ':id_bungalow' => $d['id_bungalow'],
                ':nom_client'  => $d['nom_client'],
                ':email'       => $d['email'],
                ':arrivee'     => $d['arrivee'],
                ':depart'      => $d['depart'],
                ':adultes'     => $d['adultes'],
                ':enfants'     => $d['enfants'],
                ':net'         => $d['net'],
                ':taxe'        => $d['taxe'],
                ':verse'       => $d['acompte'],
                ':cree_le'     => $d['dateDuJour'],
            ]);
            $id = (int) $db->lastInsertId();
            $db->exec('COMMIT');
            $enTransaction = false;
            return $id;
        } catch (Throwable $e) {
            if ($enTransaction) {
                $db->exec('ROLLBACK');
            }
            throw $e;
        }
    }
}
