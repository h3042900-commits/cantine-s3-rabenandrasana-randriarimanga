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

        // Les contrôles se font dans l'ordre : R1, R2, R3, puis R4. Le premier refus s'affiche seul.
        if (($e = Validation::dateJour($jourTexte)) !== null) {
            return self::erreur($e);
        }
        if (($e = Validation::saisies($pdo, $client, $menu, $couvertsTexte)) !== null) {
            return self::erreur($e);
        }
        if (($e = Validation::dates($debutTexte, $finTexte)) !== null) {
            return self::erreur($e);
        }

        $jour = Dates::lire($jourTexte);
        $debut = Dates::lire($debutTexte);
        $fin = Dates::lire($finTexte);
        $couverts = (int) $couvertsTexte;
        $jours = Dates::ecart($debut, $fin) + 1;   // nombre de jours, premier et dernier compris
        $ecart = Dates::ecart($jour, $debut);      // jours entre la date du jour et le premier jour

        if (($e = Disponibilite::delai($ecart)) !== null) {
            return self::erreur($e);
        }
        if (($e = Disponibilite::places($pdo, $debut, $jours, $couverts)) !== null) {
            return self::erreur($e);
        }
        if (($e = Chevauchement::verifier($pdo, $client, $debutTexte, $finTexte)) !== null) {
            return self::erreur($e);
        }


        // R5, R6, R7 : montant
        $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        $montant = Prix::calculer($couverts, $jours, (int) $stmt->fetchColumn(), $ecart);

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
