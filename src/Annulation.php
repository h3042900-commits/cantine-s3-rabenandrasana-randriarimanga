<?php

declare(strict_types=1);

namespace App;

use PDO;

/**
 * R8 : annulation avec remboursement.
 * Une annulation change le statut, elle ne supprime rien.
 */
final class Annulation
{
    public static function annuler(PDO $pdo, string $id, string $dateJour): array
    {
        $jour = Dates::lire(trim($dateJour));
        if ($jour === null) {
            return self::erreur('R8 : la date du jour doit être au format AAAA-MM-JJ et exister.');
        }

        $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $r = $stmt->fetch();
        if ($r === false) {
            return self::erreur("R8 : la réservation n° $id n'existe pas.");
        }
        if ($r['statut'] === 'annulee') {
            return self::erreur("R8 : la réservation n° $id est déjà annulée.");
        }

        $ecart = Dates::ecart($jour, Dates::lire($r['date_debut']));
        $pourcentage = self::pourcentage($ecart);
        if ($pourcentage === null) {
            return self::erreur("R8 : la réservation n° $id a déjà commencé, elle ne peut plus être annulée.");
        }

        $remboursement = intdiv((int) $r['montant'] * $pourcentage, 100);
        $stmt = $pdo->prepare(
            "UPDATE reservations
             SET statut = 'annulee', date_annulation = :jour, remboursement = :remb
             WHERE id = :id"
        );
        $stmt->execute([':jour' => $jour->format('Y-m-d'), ':remb' => $remboursement, ':id' => $id]);

        return [
            'type' => 'succes',
            'message' => "Réservation n° $id annulée : remboursement de "
                . number_format($remboursement, 0, '', ' ') . " Ar ($pourcentage %).",
        ];
    }

    /** Pourcentage remboursé selon l'écart (jours avant le premier repas) ; null = annulation refusée. */
    public static function pourcentage(int $ecart): ?int
    {
        if ($ecart < 0) {
            return null;     // la réservation a déjà commencé
        }
        if ($ecart >= 7) {
            return 100;
        }

        return $ecart >= 3 ? 50 : 0;
    }

    private static function erreur(string $message): array
    {
        return ['type' => 'erreur', 'message' => $message];
    }
}
