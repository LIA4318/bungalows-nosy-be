<?php
declare(strict_types=1);
namespace Bungalows;

final class Validation
{
    /** R1 : dates valides, arrivée pas dans le passé, départ > arrivée. */
    public static function dates(array $s, string $jour): array
    {
        $erreurs = [];

        // Lecture stricte du format AAAA-MM-JJ (rejette 2027-2-5 et 2027-02-30)
        $arr = Dates::lire($s['arrivee'] ?? '');
        $dep = Dates::lire($s['depart'] ?? '');
        if ($arr === null) $erreurs[] = "Date d'arrivée invalide (AAAA-MM-JJ attendu).";
        if ($dep === null) $erreurs[] = "Date de départ invalide (AAAA-MM-JJ attendu).";
        if ($arr === null || $dep === null) return $erreurs; // seul ce refus

        if ($s['arrivee'] < $jour) {
            $erreurs[] = "L'arrivée ne peut pas être dans le passé.";
        }
        if ($s['depart'] <= $s['arrivee']) {
            $erreurs[] = "Le départ doit être strictement après l'arrivée.";
        }
        return $erreurs;
    }
        /** R3, R4 : capacité (arrondi supérieur), au moins un adulte, 30 nuits max. */
    public static function capaciteEtDuree(array $s, array $bungalow): array
    {
        $erreurs = [];
        $adultes = (int) ($s['adultes'] ?? 0);
        $enfants = (int) ($s['enfants'] ?? 0);

        if ($adultes < 1) {
            $erreurs[] = "Il faut au moins un adulte.";
        }

        // R3 : adultes + ceil(enfants / 2)
        $places = $adultes + intdiv($enfants + 1, 2);
        if ($places > (int) $bungalow['capacite']) {
            $erreurs[] = "Capacité dépassée : $places places pour {$bungalow['capacite']}.";
        }

        // R4 : 30 nuits au plus (seulement si départ > arrivée)
        if (($s['depart'] ?? '') > ($s['arrivee'] ?? '')) {
            $nuits = Dates::ecartJours($s['arrivee'], $s['depart']);
            if ($nuits > 30) {
                $erreurs[] = "Un séjour dure 30 nuits au plus ($nuits demandées).";
            }
        }
        return $erreurs;
    }
}