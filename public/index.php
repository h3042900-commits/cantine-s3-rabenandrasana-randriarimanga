<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Annulation;
use App\Database;
use App\Reservations;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

// Réaffiche la page unique avec un message de résultat.
function afficher(array $resultat, array $saisie, string $dateJour): void
{
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $resultat['message'],
        'type' => $resultat['type'],
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
}

// T1 : lecture du formulaire, enregistrement, message de résultat.
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();
    $dateJour = trim((string) ($donnees['date_jour'] ?? '2026-03-02'));
    $resultat = Reservations::reserver(Database::connexion(), $donnees);

    // Succès : on vide le formulaire ; refus : on le remplit avec la saisie.
    afficher($resultat, $resultat['type'] === 'erreur' ? $donnees : [], $dateJour);
});

// T6 : annulation avec remboursement (R8).
Flight::route('POST /annuler/@id', function (string $id) {
    $donnees = Flight::request()->data->getData();
    $dateJour = trim((string) ($donnees['date_jour'] ?? '2026-03-02'));

    afficher(Annulation::annuler(Database::connexion(), $id, $dateJour), [], $dateJour);
});

Flight::start();
