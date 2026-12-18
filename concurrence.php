<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Disponibilite;
use Bungalows\Reservation;

$chemin = __DIR__ . '/data/bungalows.sqlite';
if (!file_exists($chemin)) {
    Base::ouvrir();
}

echo "=== (a) Sans verrou : double réservation possible ===\n";
$db1 = new PDO('sqlite:' . $chemin);
$db1->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db2 = new PDO('sqlite:' . $chemin);
$db2->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$arrivee = '2027-06-01';
$depart  = '2027-06-03';
$idBungalow = 1;

$db1->exec("DELETE FROM reservation WHERE arrivee = '$arrivee' AND depart = '$depart'");

$libre1 = Disponibilite::estLibre($db1, $idBungalow, $arrivee, $depart);
$libre2 = Disponibilite::estLibre($db2, $idBungalow, $arrivee, $depart);
printf("Connexion 1 : libre=%s\n", $libre1 ? 'oui' : 'non');
printf("Connexion 2 : libre=%s\n", $libre2 ? 'oui' : 'non');

if ($libre1 && $libre2) {
    $ins = $db1->prepare("INSERT INTO reservation
        (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
         statut, net, taxe, verse, cree_le)
        VALUES (?, 'Client A', 'a@x.mg', ?, ?, 2, 0, 'CONFIRMEE', 100, 100, 100, '2026-12-18')");
    $ins->execute([$idBungalow, $arrivee, $depart]);

    $ins2 = $db2->prepare("INSERT INTO reservation
        (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
         statut, net, taxe, verse, cree_le)
        VALUES (?, 'Client B', 'b@x.mg', ?, ?, 2, 0, 'CONFIRMEE', 100, 100, 100, '2026-12-18')");
    $ins2->execute([$idBungalow, $arrivee, $depart]);

    $n = (int) $db1->query("SELECT COUNT(*) FROM reservation
        WHERE id_bungalow = $idBungalow AND arrivee = '$arrivee' AND depart = '$depart'
          AND statut = 'CONFIRMEE'")->fetchColumn();
    printf("Réservations insérées : %d (double = %s)\n\n", $n, $n > 1 ? 'OUI' : 'non');
}

echo "=== (b) Avec BEGIN IMMEDIATE : la seconde est refusée ===\n";
$arrivee2 = '2027-07-01';
$depart2  = '2027-07-03';
$db1->exec("DELETE FROM reservation WHERE arrivee = '$arrivee2' AND depart = '$depart2'");

try {
    $id1 = Reservation::reserver($db1, [
        'id_bungalow' => $idBungalow, 'nom_client' => 'Client A', 'email' => 'a@x.mg',
        'arrivee' => $arrivee2, 'depart' => $depart2, 'adultes' => 2, 'enfants' => 0,
        'net' => 100, 'taxe' => 100, 'acompte' => 100, 'dateDuJour' => '2026-12-18',
    ]);
    printf("Connexion 1 : réservation créée id=%d\n", $id1);
} catch (Throwable $e) {
    printf("Connexion 1 : erreur %s\n", $e->getMessage());
}

try {
    $id2 = Reservation::reserver($db2, [
        'id_bungalow' => $idBungalow, 'nom_client' => 'Client B', 'email' => 'b@x.mg',
        'arrivee' => $arrivee2, 'depart' => $depart2, 'adultes' => 2, 'enfants' => 0,
        'net' => 100, 'taxe' => 100, 'acompte' => 100, 'dateDuJour' => '2026-12-18',
    ]);
    printf("Connexion 2 : réservation créée id=%d (NE DEVRAIT PAS ARRIVER)\n", $id2);
} catch (Throwable $e) {
    printf("Connexion 2 : refusée — %s\n", $e->getMessage());
}

$n2 = (int) $db1->query("SELECT COUNT(*) FROM reservation
    WHERE id_bungalow = $idBungalow AND arrivee = '$arrivee2' AND depart = '$depart2'
      AND statut = 'CONFIRMEE'")->fetchColumn();
printf("Réservations insérées : %d (pas de double = %s)\n", $n2, $n2 === 1 ? 'OUI' : 'NON');
