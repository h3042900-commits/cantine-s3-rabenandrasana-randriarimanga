<?php

declare(strict_types=1);

// Jeux d'essai du niveau 1 (R1 à R4). Date du jour : 2026-03-02.
// Les montants ne sont pas vérifiés ici (le prix arrive au niveau 2).
return ['reserver' => [
    ['N1-01', res('', 'classique', '20', '2026-04-10', '2026-04-10'), 'R1'],
    ['N1-02', res('   ', 'classique', '20', '2026-04-10', '2026-04-10'), 'R1'],
    ['N1-03', res(str_repeat('a', 41), 'classique', '20', '2026-04-10', '2026-04-10'), 'R1'],
    ['N1-04', res('Rakoto', 'classique', '0', '2026-04-10', '2026-04-10'), 'R1'],
    ['N1-05', res('Rakoto', 'classique', '51', '2026-04-10', '2026-04-10'), 'R1'],
    ['N1-06', res('Rakoto', 'classique', 'abc', '2026-04-10', '2026-04-10'), 'R1'],
    ['N1-07', res('Rakoto', 'classique', '12,5', '2026-04-10', '2026-04-10'), 'R1'],
    ['N1-08', res('Rakoto', 'poulet', '20', '2026-04-10', '2026-04-10'), 'R1'],
    ['N1-09', res('Rakoto', 'classique', '50', '2026-04-20', '2026-04-20'), 'OK'],
    ['N1-10', res('Rakoto', 'classique', '20', '2026-04-12', '2026-04-11'), 'R2'],
    ['N1-11', res('Rakoto', 'classique', '20', '2026-02-30', '2026-02-30'), 'R2'],
    ['N1-12', res('Rakoto', 'classique', '20', '10/04/2026', '10/04/2026'), 'R2'],
    ['N1-13', res('Rakoto', 'classique', '20', '2026-04-10', '2026-04-15'), 'R2'],
    ['N1-14', res('Rakoto', 'classique', '20', '2026-04-27', '2026-05-01'), 'OK'],
    ['N1-15', res('Rakoto', 'classique', '20', '2026-03-02', '2026-03-02'), 'R3'],
    ['N1-16', res('Rakoto', 'classique', '20', '2026-03-03', '2026-03-03'), 'R3'],
    ['N1-17', res('Rakoto', 'classique', '20', '2026-03-04', '2026-03-04'), 'OK'],
    ['N1-18', res('Rakoto', 'classique', '10', '2026-03-11', '2026-03-11'), 'OK'],
    ['N1-19', res('Rakoto', 'classique', '11', '2026-03-11', '2026-03-11'), 'R4'],
    ['N1-20', res('Rakoto', 'classique', '10', '2026-03-12', '2026-03-14'), 'OK'],
    ['N1-21', res('Rakoto', 'classique', '11', '2026-03-12', '2026-03-14'), 'R4'],
    ['N1-22', res('Rakoto', 'classique', '40', '2026-03-10', '2026-03-10'), 'OK'],
    ['N1-23', res('Rakoto', 'classique', '11', '2026-03-08', '2026-03-12'), 'R4'],
    ['N1-24', res('Rakoto', 'classique', '50', '2026-03-20', '2026-03-22'), 'OK'],
]];
