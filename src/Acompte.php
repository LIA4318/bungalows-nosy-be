<?php
declare(strict_types=1);

namespace Bungalows;

final class Acompte
{
    public const POURCENTAGE = 30;
    public const SEUIL_JOURS_COURT = 7;

    public static function calculer(int $net, string $arrivee, string $dateDuJour): int
    {
        $jours = Dates::ecartJours($dateDuJour, $arrivee);
        if ($jours < self::SEUIL_JOURS_COURT) {
            return $net;
        }
        $arrondi = intdiv($net * self::POURCENTAGE + 100 * 999, 100 * 1000) * 1000;
        return min($arrondi, $net);
    }
}
