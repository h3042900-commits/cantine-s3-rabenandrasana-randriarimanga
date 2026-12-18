<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use PDO;

/**
 * R3 et R4 : délai de préparation et disponibilité de la cuisine.
 * Chaque méthode renvoie le message d'erreur, ou null si tout est correct.
 */
final class Disponibilite
{
    public const COUVERTS_MAX_PAR_JOUR = 120;
    public const DELAI_MIN = 2;

    /** R3 : le premier jour tombe au moins 2 jours après la date du jour ($ecart = jour -> début). */
    public static function delai(int $ecart): ?string
    {
        return $ecart < self::DELAI_MIN
            ? 'R3 : le premier jour doit tomber au moins ' . self::DELAI_MIN . ' jours après la date du jour.'
            : null;
    }

    /** R4 : pour chaque jour de la période, déjà réservés + demandés <= 120. */
    public static function places(PDO $pdo, DateTimeImmutable $debut, int $jours, int $couverts): ?string
    {
        // Seules les réservations confirmées comptent : une annulée libère ses places.
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0) FROM reservations
             WHERE statut = 'confirmee' AND date_debut <= :j AND date_fin >= :j"
        );

        for ($i = 0; $i < $jours; $i++) {
            $j = $debut->modify("+$i day")->format('Y-m-d');
            $stmt->execute([':j' => $j]);
            $deja = (int) $stmt->fetchColumn();

            if ($deja + $couverts > self::COUVERTS_MAX_PAR_JOUR) {
                return "R4 : le $j, il reste " . max(0, self::COUVERTS_MAX_PAR_JOUR - $deja)
                    . ' couverts disponibles (' . self::COUVERTS_MAX_PAR_JOUR . ' au maximum par jour).';
            }
        }

        return null;
    }
}
