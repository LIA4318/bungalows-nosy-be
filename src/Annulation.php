<?php
declare(strict_types=1);
namespace Bungalows;

use PDO;

final class Annulation
{
    /** R13, R14 : taux de pénalité. Seule la nuit d'arrivée décide de la saison. */
    public static function taux(string $arrivee, string $dateAnnulation): int
    {
        $jours = Dates::ecartJours($dateAnnulation, $arrivee);
        $haute = Tarif::saison($arrivee) === 150;
        $s1 = $haute ? 28 : 14;
        $s2 = $haute ? 14 : 7;
        $s3 = $haute ? 4 : 2;
        if ($jours >= $s1) return 0;
        if ($jours >= $s2) return 30;
        if ($jours >= $s3) return 70;
        return 100; // 0–1 j, ou arrivée dépassée
    }

    /** R13 : annule, enregistre pénalité, remboursement, date. */
    public static function annuler(PDO $db, int $id, string $jour): array
    {
        $stmt = $db->prepare('SELECT * FROM reservation WHERE id = ?');
        $stmt->execute([$id]);
        $r = $stmt->fetch();
        if (!$r) throw new \RuntimeException("Réservation inconnue.");
        if ($r['statut'] === 'ANNULEE') throw new \RuntimeException("Réservation déjà annulée.");
        if ($jour >= $r['depart']) throw new \RuntimeException("Séjour terminé : annulation refusée.");

        $taux = self::taux($r['arrivee'], $jour);
        $penalite = intdiv((int) $r['net'] * $taux + 50, 100);
        $remb = max(0, (int) $r['verse'] - $penalite);
        $reste = max(0, $penalite - (int) $r['verse']);

        $up = $db->prepare("UPDATE reservation SET statut='ANNULEE', penalite=?, remboursement=?, annulee_le=? WHERE id=?");
        $up->execute([$penalite, $remb, $jour, $id]);
        return [$penalite, $remb, $reste];
    }
}