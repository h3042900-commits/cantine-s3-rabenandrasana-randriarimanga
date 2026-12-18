# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | RABENANDRASANA Fenosoa Haniel | ETU004837 | |
| Étudiant B | RANDRIARIMANGA Anjaratiana Nathanaël | ETU004697 | |

Adresse du dépôt public : https://github.com/h3042900-commits/cantine-s3-rabenandrasana-randriarimanga

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

Une classe par tâche, pour limiter les conflits entre les deux étudiants :

| Tâche | Fichier | Contenu |
|---|---|---|
| T1 | `src/Reservations.php`, `public/index.php` | route `POST /reserver`, lecture du formulaire, enregistrement, message |
| T2 | `src/Validation.php`, `src/Dates.php` | R1 (saisies) et R2 (dates) |
| T3 | `src/Disponibilite.php` | R3 (délai) et R4 (disponibilité) |
| T4 | `tests/jeux-essai.php`, `tests/cas-niveau1.php` | jeux d'essai du niveau 1 |
| T5 | `src/Prix.php` | R5, R6, R7 (montant, entiers seulement) |
| T6 | `src/Annulation.php`, `public/index.php` | route `POST /annuler/@id` et R8 |
| T7 | `tests/cas-niveau2.php` | jeux d'essai du niveau 2 |
| T8 | `journal/`, `NOTES.md` | journaux, réponses, étiquettes |

- Les tests se lancent avec `php tests/jeux-essai.php` (une base neuve pour chaque cas).
- Une date du jour invalide n'est pas prévue par l'énoncé : elle est refusée avec un message `R2` (réservation) ou `R8` (annulation).

---

## Réponses aux questions de réflexion

### Niveau 1

1. Le navigateur n'est pas sûr : les contrôles HTML se contournent (outils de développement, `curl`, formulaire modifié) et ne sont pas les mêmes d'un navigateur à l'autre. Le serveur doit donc toujours revérifier ce qu'il reçoit avant d'enregistrer.
2. Elle est appliquée dans la requête SQL de R4, dans `src/Disponibilite.php` (`WHERE statut = 'confirmee'`). Si on l'oubliait, Mme Hanta verrait des jours « complets » à cause de réservations annulées, et refuserait des clients alors que la cuisine a de la place.
3. Pour que le résultat soit prévisible : une saisie qui viole plusieurs règles donne toujours le même message, et la règle coûteuse (accès à la base pour R4) n'est lancée que si les précédentes sont bonnes. Exemple : 60 couverts (R1) avec un début le 2026-03-03 (R3) : R1 s'affiche, car il passe avant R3.

### Niveau 2

1. Les nombres à virgule sont binaires et ne représentent pas exactement 0,1 ou 0,2 : en PHP, `0.1 + 0.2 == 0.3` vaut `false` (le résultat est 0,30000000000000004). Pour de l'argent, de petites erreurs s'accumuleraient et des comparaisons seraient fausses ; les entiers sont exacts.
2. Avec une suppression, on perdrait par exemple la date d'annulation et le montant remboursé (et aussi le montant d'origine et le fait que le client avait réservé). Garder la ligne permet de justifier les remboursements et de faire des statistiques.
3. Le résultat ne dépend plus du jour où on lance le test : un jeu d'essai donne toujours la même réponse (reproductible), et on peut tester les cas limites (écart de 2 ou de 7 jours...) sans attendre ni modifier l'horloge du serveur.
