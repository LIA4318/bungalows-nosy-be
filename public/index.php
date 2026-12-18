<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Flight;
use Bungalows\Base;
use Bungalows\Validation;
use Bungalows\Disponibilite;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

Flight::route('POST /devis', function () {
    $db = Base::ouvrir();
    $s = demande();
    $jour = jourDuFormulaire();

    $id = (int) ($s['id_bungalow'] ?? 0);
    $stmt = $db->prepare('SELECT * FROM bungalow WHERE id = ?');
    $stmt->execute([$id]);
    $bungalow = $stmt->fetch() ?: null;

    $erreurs = [];
    if ($bungalow === null) {
        $erreurs[] = "Bungalow inconnu.";
    } else {
        $erreursDates = Validation::dates($s, $jour);
        if ($erreursDates !== []) {
            $erreurs = $erreursDates;
        } else {
            $erreurs = Validation::capaciteEtDuree($s, $bungalow);
            if ($erreurs === [] && !Disponibilite::estLibre($db, $id, $s['arrivee'], $s['depart'])) {
                $erreurs[] = "Bungalow indisponible sur cette période.";
            }
        }
    }

    $resultat = ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false];
    if ($erreurs === []) {
        $resultat['lignes'][] = ['Demande', 'acceptable'];
        $resultat['reservable'] = true;
    }

    page([
        'resultat' => $resultat,
        'saisie' => $s,
        'jour' => $jour,
        'message' => null,
    ]);
});

Flight::start();