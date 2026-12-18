# Journal de travail : ETU004837

- **Nom et prénom** : RABENANDRASANA Fenosoa Haniel
- **Numéro d'étudiant** : ETU004837
- **Rôle dans le binôme** : A (à confirmer avec le binôme)
- **Dépôt** : (à compléter : adresse du dépôt public)
- **Binôme** : (à compléter : nom et numéro d'étudiant)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | Premier commit « Projet de départ » (kit sans modification) | e26ca8a | Aucun | À faire par le binôme |
| 2026-12-18 | T1 : route `POST /reserver`, enregistrement avec montant 0, message de résultat | 250087f | Aucun jeu d'essai à ce stade (pas encore de règles) | À faire par le binôme |
| 2026-12-18 | T2 : R1 (nom, couverts, menu) et R2 (dates, durée) | b5c5377 | N1-01 à N1-14 | À faire par le binôme |
| 2026-12-18 | T3 : R3 (délai de préparation) et R4 (disponibilité) | 8f4f4d6 | N1-15 à N1-24 | À faire par le binôme |
| 2026-12-18 | T4 : jeux d'essai du niveau 1, réponses aux questions, étiquette `niveau-1` | 26bbbd2 | N1-01 à N1-24 : les 24 cas réussis (`php tests/jeux-essai.php`) | À faire par le binôme |
| 2026-12-18 | T5 : R5, R6, R7 (calcul du montant) | 62497d2 | N2-01 à N2-09 | À faire par le binôme |
| 2026-12-18 | T6 : route `POST /annuler/@id` et R8 | cddf55a | N2-10 à N2-19 | À faire par le binôme |
| 2026-12-18 | T7 : jeux d'essai du niveau 2, réponses aux questions | f873dfd | N2-01 à N2-19 : les 19 cas réussis ; au total 43 cas sur 43 | À faire par le binôme |
| 2026-12-18 | T8 : journaux, `NOTES.md`, étiquette `niveau-2` | 321d7cd | Les 43 cas relus | À faire par le binôme |
| 2026-12-18 | B1 (bonus) : pas de chevauchement pour un même client | 40b7791 | B1-01 à B1-04 ; au total 47 cas sur 47 | À faire par le binôme |

## Difficultés rencontrées

php -I refusé	Cette option n'existe pas	Lancer simplement php tests/jeux-essai.php
Une suppression de dossier bloquée	Une commande rm -rf avec * est refusée par sécurité	Créer des dossiers neufs au lieu de supprimer
Date 2026-02-30	createFromFormat la transforme en 2 mars	Reformater la date et la comparer au texte saisi
Date du jour invalide	L'énoncé ne dit pas quoi faire	La refuser avec un message R2 (réservation) ou R8 (annulation), et le noter dans NOTES.md

## Apprentissages


Argent en entiers : intdiv partout, jamais de round() sur des nombres à virgule.
Ordre des contrôles : R1, R2, R3, R4, B1, avec le premier refus seul affiché.
Date du jour en paramètre, pas lue sur l'horloge : les tests sont reproductibles.
Requêtes préparées : jamais de variable collée dans le SQL.
Annuler = changer le statut, pas supprimer.