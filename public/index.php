<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Validation;
use Bungalows\Disponibilite;
use Bungalows\Tarif;
use Bungalows\Remises;
use Bungalows\Taxe;
use Bungalows\Acompte;
use Bungalows\Reservation;
use Bungalows\Annulation;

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

/** Calcule le devis complet (R5-R12). Retourne null si le séjour minimal n'est pas respecté. */
function calculerDevis(array $s, array $bungalow, string $jour, PDO $db): ?array
{
    $nuits = Dates::nuits($s['arrivee'], $s['depart']);
    $nbNuits = count($nuits);

    // R7 : séjour minimal
    $sejourMin = Tarif::sejourMinimal($nuits);
    if ($nbNuits < $sejourMin) {
        return ['erreur' => "Séjour minimal : $sejourMin nuits."];
    }

    // R5, R6 : prix de chaque nuit
    $sousTotal = 0;
    $detail = [];
    $contientHaute = false;
    foreach ($nuits as $n) {
        $prix = Tarif::prixNuit($n, (int) $bungalow['prix_base']);
        $sousTotal += $prix;
        $detail[] = [$n, $prix];
        if (Tarif::saison($n) === 150) {
            $contientHaute = true;
        }
    }

    // R8-R10 : remises
    $sejoursTermines = Remises::sejoursTermines($db, $s['email'], $jour);
    $remise = Remises::choisir($sousTotal, $nbNuits, $sejoursTermines, $contientHaute);
    $net = $sousTotal - $remise['montant'];

    // R11 : taxe
    $taxe = Taxe::calculer($s['adultes'], $nbNuits);

    // R12 : acompte
    $acompte = Acompte::calculer($net, $s['arrivee'], $jour);

    return [
        'nbNuits'     => $nbNuits,
        'sousTotal'   => $sousTotal,
        'detail'      => $detail,
        'remise'      => $remise,
        'net'         => $net,
        'taxe'        => $taxe,
        'total'       => $net + $taxe,
        'acompte'     => $acompte,
    ];
}

Flight::route('GET /', fn () => page());
Flight::route('GET /devis', fn () => page());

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
        $devis = calculerDevis($s, $bungalow, $jour, $db);
        if (isset($devis['erreur'])) {
            $resultat['erreurs'][] = $devis['erreur'];
        } else {
            $resultat['lignes'] = [
                ['Nombre de nuits', $devis['nbNuits']],
                ['Sous-total', $devis['sousTotal']],
                ['Remise (' . ($devis['remise']['type'] === 'aucune' ? 'aucune' : $devis['remise']['type'] . ' ' . $devis['remise']['pourcentage'] . ' %') . ')', $devis['remise']['montant']],
                ['Net', $devis['net']],
                ['Taxe de séjour (sur place)', $devis['taxe']],
                ['Total', $devis['total']],
                ['Acompte à verser', $devis['acompte']],
            ];
            $resultat['detail'] = $devis['detail'];
            $resultat['reservable'] = true;
        }
    }

    page([
        'resultat' => $resultat,
        'saisie' => $s,
        'jour' => $jour,
        'message' => null,
    ]);
});

Flight::route('POST /reserver', function () {
    $db = Base::ouvrir();
    $s = demande();
    $jour = jourDuFormulaire();

    // 1. Validation (R1, R3, R4)
    $stmt = $db->prepare('SELECT * FROM bungalow WHERE id = ?');
    $stmt->execute([$s['id_bungalow']]);
    $bungalow = $stmt->fetch() ?: null;
    if ($bungalow === null) {
        return page(['saisie' => $s, 'resultat' => ['erreurs' => ['Bungalow inconnu.']]]);
    }
    $erreurs = Validation::dates($s, $jour);
    if ($erreurs === []) {
        $erreurs = Validation::capaciteEtDuree($s, $bungalow);
    }
    if ($erreurs !== []) {
        return page(['saisie' => $s, 'resultat' => ['erreurs' => $erreurs]]);
    }

    // 2. Disponibilité (R2)
    if (!Disponibilite::estLibre($db, $s['id_bungalow'], $s['arrivee'], $s['depart'])) {
        return page(['saisie' => $s, 'resultat' => ['erreurs' => ['Bungalow indisponible.']]]);
    }

    // 3. Devis complet (R5-R12)
    $devis = calculerDevis($s, $bungalow, $jour, $db);
    if (isset($devis['erreur'])) {
        return page(['saisie' => $s, 'resultat' => ['erreurs' => [$devis['erreur']]]]);
    }

    // 4. Réservation en transaction (R15)
    try {
        $id = Reservation::reserver($db, [
            'id_bungalow' => $s['id_bungalow'],
            'nom_client'  => $s['nom_client'],
            'email'       => $s['email'],
            'arrivee'     => $s['arrivee'],
            'depart'      => $s['depart'],
            'adultes'     => $s['adultes'],
            'enfants'     => $s['enfants'],
            'net'         => $devis['net'],
            'taxe'        => $devis['taxe'],
            'acompte'     => $devis['acompte'],
            'dateDuJour'  => $jour,
        ]);
        page(['message' => ['type' => 'ok', 'texte' => "Réservation n° $id enregistrée. Acompte versé : {$devis['acompte']} Ar."]]);
    } catch (Throwable $e) {
        page(['saisie' => $s, 'resultat' => ['erreurs' => [$e->getMessage()]]]);
    }
});

Flight::route('POST /annuler/@id', function ($id) {
    $db = Base::ouvrir();
    $jour = jourDuFormulaire();
    try {
        [$penalite, $remb, $reste] = Annulation::annuler($db, (int) $id, $jour);
        page(['message' => ['type' => 'ok', 'texte' =>
            "Réservation n° $id annulée. Pénalité : $penalite Ar, remboursement : $remb Ar, reste dû : $reste Ar."]]);
    } catch (Throwable $e) {
        page(['message' => ['type' => 'erreur', 'texte' => $e->getMessage()]]);
    }
});

Flight::start();
