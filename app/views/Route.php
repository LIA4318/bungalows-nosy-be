<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Flight;
use Bungalows\Base;
use Bungalows\Validation;
use Bungalows\Disponibilite;
use Bungalows\Tarif;
use Bungalows\Devis;
use Bungalows\Annulation;
use Bungalows\Reservation;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

function page(array $extra = []): void { /* ... fourni, ne pas toucher ... */ }
function demande(): array { /* ... fourni ... */ }
function jourDuFormulaire(): string { /* ... fourni ... */ }

Flight::route('GET /', fn () => page());

Flight::route('POST /devis', function () {
    // ... ta route niveau 1 (et complétée niveau 2) ...
});

Flight::route('POST /annuler/@id', function ($id) {
    $db = Base::ouvrir();
    $jour = Flight::request()->data->jour ?: date('Y-m-d');

    try {
        [$pen, $remb, $reste] = Annulation::annuler($db, (int) $id, $jour);
        $message = [
            'type' => 'ok',
            'texte' => "Annulée : pénalité $pen Ar, remboursé $remb Ar, reste dû $reste Ar.",
        ];
    } catch (\Throwable $e) {
        $message = ['type' => 'erreur', 'texte' => $e->getMessage()];
    }

    page([
        'message' => $message,
        'saisie' => [],
        'jour' => $jour,
    ]);
});

Flight::start();