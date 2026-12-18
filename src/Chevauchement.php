<?php

declare(strict_types=1);

namespace App;

use PDO;

/**
 * B1 (bonus) : un même client n'a pas deux réservations confirmées qui se chevauchent.
 */
final class Chevauchement
{
    /** Renvoie le message d'erreur B1, ou null. Majuscules ignorées ; les réservations annulées ne bloquent pas. */
    public static function verifier(PDO $pdo, string $client, string $debutTexte, string $finTexte): ?string
    {
        // Deux périodes se chevauchent si elles ont au moins un jour en commun.
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM reservations
             WHERE statut = 'confirmee' AND LOWER(client) = LOWER(:client)
               AND date_debut <= :fin AND date_fin >= :debut"
        );
        $stmt->execute([':client' => $client, ':debut' => $debutTexte, ':fin' => $finTexte]);

        return (int) $stmt->fetchColumn() > 0
            ? 'B1 : ce client a déjà une réservation confirmée qui chevauche cette période.'
            : null;
    }
}
