<?php
declare(strict_types=1);
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Acompte;

$cas = [
    ['A',   612000, '2027-02-04', '2026-12-18',  184000],
    ['B',  1198800, '2027-02-08', '2026-12-18',  360000],
    ['D',   861120, '2027-02-08', '2026-12-18',  259000],
    ['D2',  889200, '2027-02-08', '2026-12-18',  267000],
    ['E',  1350000, '2027-07-13', '2026-12-18',  405000],
    ['F',  3145000, '2027-03-01', '2026-12-18',  944000],
    ['G',  2340000, '2027-03-01', '2027-02-26', 2340000],
    ['H',  1728000, '2027-12-28', '2026-12-18',  519000],
];
$ok = 0;
foreach ($cas as [$l, $net, $arr, $jour, $att]) {
    $got = Acompte::calculer($net, $arr, $jour);
    $bon = $got === $att;
    if ($bon) $ok++;
    printf("%-4s attendu=%d obtenu=%d %s\n", $l, $att, $got, $bon ? 'OK' : 'ECHEC');
}
printf("\n%d/%d tests passés\n", $ok, count($cas));
