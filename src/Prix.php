<?php

declare(strict_types=1);

namespace App;

/**
 * R5, R6, R7 : calcul du montant, en Ariary, en nombres entiers uniquement.
 * Ordre : base -> majoration -> remise -> arrondi.
 */
final class Prix
{
    public static function calculer(int $couverts, int $jours, int $prixCouvert, int $ecart): int
    {
        $repas = $couverts * $jours;
        $montant = $repas * $prixCouvert;                  // R5 : prix de base

        if ($ecart >= 2 && $ecart <= 4) {                  // R5 : majoration express de 10 %
            $montant += intdiv($montant * 10, 100);
        }
        if ($repas >= 100) {                               // R6 : remise grand groupe de 10 %
            $montant -= intdiv($montant * 10, 100);
        }

        return self::arrondirCentaine($montant);           // R7 : arrondi
    }

    /** Centaine supérieure : 4950 -> 5000, 5000 -> 5000, 5001 -> 5100. */
    public static function arrondirCentaine(int $montant): int
    {
        return intdiv($montant + 99, 100) * 100;
    }
}
