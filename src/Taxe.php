<?php
declare(strict_types=1);

namespace Bungalows;

final class Taxe
{
    public const MONTANT_PAR_ADULTE_NUIT = 2000;
    public const NUITS_TAXABLES_MAX = 7;

    public static function calculer(int $adultes, int $nuits): int
    {
        $nuitsTaxables = min($nuits, self::NUITS_TAXABLES_MAX);
        return self::MONTANT_PAR_ADULTE_NUIT * $adultes * $nuitsTaxables;
    }
}
