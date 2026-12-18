<?php
declare(strict_types=1);
require __DIR__ . '/vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Disponibilite;

$db = Base::ouvrir();
$cas = [
    ['Ylang 14→16 jan',     1, '2027-01-14', '2027-01-16', false],
    ['Ylang 13→15 jan',     1, '2027-01-13', '2027-01-15', false],
    ['Ylang 12→16 jan',     1, '2027-01-12', '2027-01-16', false],
    ['Ylang 16→18 jan',     1, '2027-01-16', '2027-01-18', true],
    ['Vanille 2→4 mars',    2, '2027-03-02', '2027-03-04', false],
    ['Vanille 27 fév→1 mars', 2, '2027-02-27', '2027-03-01', true],
    ['Vanille 8→10 mars',   2, '2027-03-08', '2027-03-10', true],
];
$ok = 0;
foreach ($cas as [$l, $id, $a, $d, $att]) {
    $got = Disponibilite::estLibre($db, $id, $a, $d);
    $bon = $got === $att;
    if ($bon) $ok++;
    printf("%-26s attendu=%-5s obtenu=%-5s %s\n", $l, $att?'true':'false', $got?'true':'false', $bon?'OK':'ECHEC');
}
printf("\n%d/%d tests passés\n", $ok, count($cas));
