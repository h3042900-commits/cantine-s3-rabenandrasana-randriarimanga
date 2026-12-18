# Journal IA : ETU004837

- **Nom et prénom** : RABENANDRASANA Fenosoa Haniel
- **Numéro d'étudiant** : ETU004837

## Usages de l'IA

| 1 | 2026-12-18 | Claude | Implémenter R3 et R4 (T3) | Gardée : R4 ne compte que les réservations confirmées, jour par jour | Jeux d'essai N1-15 à N1-24 | 8f4f4d6 |
| 2| 2026-12-18 | Claude | Route `POST /annuler/@id` et R8 (T6) | Gardée : le statut change, la ligne n'est pas supprimée | N2-10 à N2-19 | cddf55a |
| 3 | 2026-12-18 | Claude | Jeux d'essai du niveau 2 et réponses aux questions (T7) | Gardée | 43 cas sur 43 | f873dfd |


## Bilan personnel
Dates::lire (src/Dates.php) : createFromFormat('!Y-m-d', ...) transforme le texte en date, mais PHP accepte 2026-02-30 et le convertit en 2 mars. On reformate donc la date obtenue et on la compare au texte saisi : si elle est différente, la date n'existait pas.

R4, Disponibilite::places : on boucle sur chaque jour de la période (modify("+$i day")). Pour chaque jour, une requête additionne les couverts des réservations confirmées dont la période contient ce jour (date_debut <= jour AND date_fin >= jour). Si déjà réservés + demandés > 120, on refuse. Les annulées sont exclues par statut = 'confirmee'.

R7, Prix::arrondirCentaine : intdiv($montant + 99, 100) * 100 arrondit à la centaine supérieure sans virgule. 4 950 donne 5 000, 5 000 reste 5 000 et 5 001 donne 5 100.
R8, Annulation::pourcentage : l'écart est un nombre de jours avec signe. Négatif : refus. 7 ou plus : 100 %. De 3 à 6 : 50 %. De 0 à 2 : 0 %. Le remboursement vaut intdiv(montant * pourcentage, 100).
