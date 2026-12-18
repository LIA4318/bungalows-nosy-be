<?php
declare(strict_types=1);
namespace Bungalows;

final class Tarif
{
    /** R5 : coefficient de saison (150, 120, 100). Bornes incluses. */
    public static function saison(string $date): int
    {
        $m = substr($date, 5, 2);
        $j = substr($date, 8, 2);

        // Haute : 15/07–15/09 et 15/12–05/01
        if (($m === '07' && $j >= '15') || $m === '08' || ($m === '09' && $j <= '15')) return 150;
        if (($m === '12' && $j >= '15') || ($m === '01' && $j <= '05')) return 150;

        // Moyenne : 01/05–14/07 et 16/09–30/11
        if ($m === '05' || $m === '06' || ($m === '07' && $j <= '14')) return 120;
        if (($m === '09' && $j >= '16') || $m === '10' || $m === '11') return 120;

        return 100;
    }
        /** R6 : vendredi ou samedi. */
    public static function estWeekEnd(string $date): bool
    {
        $dow = (int) Dates::lire($date)->format('N'); // 1=lundi … 7=dimanche
        return $dow === 5 || $dow === 6;
    }

    /** R6 : prix d'une nuit = base × saison% × we% / 10000, arrondi 0,5 vers le haut. */
    public static function prixNuit(string $date, int $prixBase): int
    {
        $saison = self::saison($date);
        $we = self::estWeekEnd($date) ? 120 : 100;
        return intdiv($prixBase * $saison * $we + 5000, 10000);
    }
        /** R7 : 5 si une nuit entre 24/12 et 01/01, sinon 3 si une nuit haute, sinon 1. */
    public static function sejourMinimal(array $nuits): int
    {
        $noel = false;
        $haute = false;
        foreach ($nuits as $n) {
            $m = substr($n, 5, 2); $j = substr($n, 8, 2);
            if (($m === '12' && $j >= '24') || ($m === '01' && $j <= '01')) $noel = true;
            if (self::saison($n) === 150) $haute = true;
        }
        if ($noel) return 5;
        if ($haute) return 3;
        return 1;
    }
}