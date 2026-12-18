<?php
declare(strict_types=1);
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Taxe;

$cas = [
    ['A 2ad/3n',           2,  3, 12000],
    ['B 2ad/7n',           2,  7, 28000],
    ['D 3ad/5n',           3,  5, 30000],
    ['F 2ad/14n plafonné', 2, 14, 28000],
    ['H 2ad/6n',           2,  6, 24000],
];
$ok = 0;
foreach ($cas as [$l, $a, $n, $att]) {
    $got = Taxe::calculer($a, $n);
    $bon = $got === $att;
    if ($bon) $ok++;
    printf("%-22s attendu=%d obtenu=%d %s\n", $l, $att, $got, $bon ? 'OK' : 'ECHEC');
}
printf("\n%d/%d tests passés\n", $ok, count($cas));
