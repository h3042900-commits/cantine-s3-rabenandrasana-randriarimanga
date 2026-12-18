<?php

declare(strict_types=1);

namespace App;

use PDO;

/**
 * Réservation d'un groupe : lecture du formulaire, contrôles, enregistrement.
 * La méthode renvoie ['type' => 'succes'|'erreur', 'message' => string].
 */
final class Reservations
{
    public static function reserver(PDO $pdo, array $d): array
    {
        $client = trim((string) ($d['client'] ?? ''));
        $menu = (string) ($d['menu'] ?? '');
        $couvertsTexte = trim((string) ($d['couverts'] ?? ''));
        $debutTexte = trim((string) ($d['date_debut'] ?? ''));
        $finTexte = trim((string) ($d['date_fin'] ?? ''));
        $jourTexte = trim((string) ($d['date_jour'] ?? ''));

        // Les contrôles se font dans l'ordre : R1, R2, puis (T3) R3 et R4. Le premier refus s'affiche seul.
        if (($e = Validation::dateJour($jourTexte)) !== null) {
            return self::erreur($e);
        }
        if (($e = Validation::saisies($pdo, $client, $menu, $couvertsTexte)) !== null) {
            return self::erreur($e);
        }
        if (($e = Validation::dates($debutTexte, $finTexte)) !== null) {
            return self::erreur($e);
        }
        // (R3 et R4 : tâche T3)

        $couverts = (int) $couvertsTexte;
        $montant = 0; // le prix arrive à la tâche T5

        $stmt = $pdo->prepare(
            "INSERT INTO reservations
                (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
             VALUES (:client, :menu, :couverts, :debut, :fin, :montant, 'confirmee', :jour)"
        );
        $stmt->execute([
            ':client' => $client,
            ':menu' => $menu,
            ':couverts' => $couverts,
            ':debut' => $debutTexte,
            ':fin' => $finTexte,
            ':montant' => $montant,
            ':jour' => $jourTexte,
        ]);

        return [
            'type' => 'succes',
            'message' => 'Réservation n° ' . $pdo->lastInsertId() . ' confirmée pour ' . $client
                . ' : montant ' . number_format($montant, 0, '', ' ') . ' Ar.',
        ];
    }

    private static function erreur(string $message): array
    {
        return ['type' => 'erreur', 'message' => $message];
    }
}
