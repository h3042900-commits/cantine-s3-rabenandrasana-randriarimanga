<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;

/**
 * Petits outils sur les dates AAAA-MM-JJ.
 * Aucune lecture de l'horloge : la date du jour vient toujours du formulaire.
 */
final class Dates
{
    /** Renvoie la date si le texte est au format AAAA-MM-JJ et existe vraiment, sinon null. */
    public static function lire(string $texte): ?DateTimeImmutable
    {
        $d = DateTimeImmutable::createFromFormat('!Y-m-d', $texte);

        return ($d !== false && $d->format('Y-m-d') === $texte) ? $d : null;
    }

    /** Nombre de jours de $a à $b (négatif si $b est avant $a). */
    public static function ecart(DateTimeImmutable $a, DateTimeImmutable $b): int
    {
        return (int) $a->diff($b)->format('%r%a');
    }
}
