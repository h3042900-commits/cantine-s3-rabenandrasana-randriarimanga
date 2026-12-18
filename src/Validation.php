<?php

declare(strict_types=1);

namespace App;

use PDO;

/**
 * R1 et R2 : validation des saisies et des dates.
 * Chaque méthode renvoie le message d'erreur (qui commence par le numéro de la règle), ou null si tout est correct.
 */
final class Validation
{
    public const DUREE_MAX = 5;

    /** La date du jour est un paramètre : elle doit être valide pour pouvoir contrôler quoi que ce soit. */
    public static function dateJour(string $jour): ?string
    {
        return Dates::lire($jour) === null
            ? 'R2 : la date du jour doit être au format AAAA-MM-JJ et exister.'
            : null;
    }

    /** R1 : nom du client, couverts par jour, menu. */
    public static function saisies(PDO $pdo, string $client, string $menu, string $couvertsTexte): ?string
    {
        $longueur = mb_strlen($client);
        if ($longueur < 1 || $longueur > 40) {
            return 'R1 : le nom du client doit compter de 1 à 40 caractères.';
        }

        // Uniquement des chiffres : refuse « abc », « 12,5 », « -3 ».
        if (!preg_match('/^[0-9]+$/', $couvertsTexte) || (int) $couvertsTexte < 1 || (int) $couvertsTexte > 50) {
            return 'R1 : le nombre de couverts par jour doit être un entier de 1 à 50.';
        }

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        if ((int) $stmt->fetchColumn() === 0) {
            return "R1 : ce menu n'existe pas.";
        }

        return null;
    }

    /** R2 : format et existence des dates, fin pas avant début, 5 jours au plus. */
    public static function dates(string $debutTexte, string $finTexte): ?string
    {
        $debut = Dates::lire($debutTexte);
        $fin = Dates::lire($finTexte);
        if ($debut === null || $fin === null) {
            return 'R2 : les dates doivent être au format AAAA-MM-JJ et exister.';
        }

        $jours = Dates::ecart($debut, $fin) + 1;
        if ($jours < 1) {
            return 'R2 : la date de fin ne peut pas être avant la date de début.';
        }
        if ($jours > self::DUREE_MAX) {
            return 'R2 : la durée est de ' . self::DUREE_MAX . ' jours au plus.';
        }

        return null;
    }
}
