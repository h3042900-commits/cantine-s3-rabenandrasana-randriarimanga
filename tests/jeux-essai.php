<?php

declare(strict_types=1);

// Rejoue les jeux d'essai de l'énoncé sur une base temporaire (base neuve pour chaque cas).
// Chaque fichier tests/cas-*.php renvoie ['reserver' => [...], 'annuler' => [...]].
// Usage : php tests/jeux-essai.php
require __DIR__ . '/../vendor/autoload.php';

use App\Annulation;
use App\Database;
use App\Reservations;

/** Saisie du formulaire de réservation (la date du jour vaut 2026-03-02 sauf indication contraire). */
function res(string $c, string $m, string $n, string $d, string $f, string $jour = '2026-03-02'): array
{
    return ['client' => $c, 'menu' => $m, 'couverts' => $n, 'date_debut' => $d, 'date_fin' => $f, 'date_jour' => $jour];
}

/** Compare un résultat à l'attendu : 'OK' (accepté), 'R1'... (refus), ou un entier (montant / remboursement). */
function verifier(string $n, array $r, string|int $attendu, ?int $valeur, array &$c): void
{
    if (is_int($attendu)) {
        $bon = $r['type'] === 'succes' && $valeur === $attendu;
    } elseif ($attendu === 'OK') {
        $bon = $r['type'] === 'succes';
    } else {
        $bon = $r['type'] === 'erreur' && str_starts_with($r['message'], $attendu . ' :');
    }
    $c[$bon ? 'ok' : 'ko']++;
    echo ($bon ? 'OK  ' : 'KO  ') . $n . ' : ' . $r['message'] . "\n";
}

$base = sys_get_temp_dir() . '/cantine-test.db';
$c = ['ok' => 0, 'ko' => 0];

foreach (glob(__DIR__ . '/cas-*.php') as $fichier) {
    $cas = require $fichier;

    foreach ($cas['reserver'] ?? [] as [$n, $saisie, $attendu]) {
        $pdo = Database::creer($base);
        $r = Reservations::reserver($pdo, $saisie);
        $montant = $r['type'] === 'succes'
            ? (int) $pdo->query('SELECT montant FROM reservations ORDER BY id DESC LIMIT 1')->fetchColumn()
            : null;
        verifier($n, $r, $attendu, $montant, $c);
    }

    foreach ($cas['annuler'] ?? [] as [$n, $id, $jour, $attendu]) {
        $pdo = Database::creer($base);
        $r = Annulation::annuler($pdo, $id, $jour);
        $stmt = $pdo->prepare('SELECT remboursement FROM reservations WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $remb = $r['type'] === 'succes' ? (int) $stmt->fetchColumn() : null;
        verifier($n, $r, $attendu, $remb, $c);
    }
}

@unlink($base);
echo "\n{$c['ok']} réussis, {$c['ko']} échoués\n";
exit($c['ko'] === 0 ? 0 : 1);
