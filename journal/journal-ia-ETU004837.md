# Journal IA : ETU004837

- **Nom et prénom** : RABENANDRASANA Fenosoa Haniel
- **Numéro d'étudiant** : ETU004837

## Usages de l'IA

L'IA (Claude) a écrit le code de départ de toutes les tâches T1 à T8 à partir de l'énoncé `ENONCE.md`.

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Claude | Implémenter la route `POST /reserver` (T1) | Gardée : conforme à l'aide-mémoire de `NOTES.md` | Essai HTTP avec curl : réservation enregistrée et affichée | 250087f |
| 2 | 2026-12-18 | Claude | Implémenter R1 et R2 (T2) | Gardée : la date est validée par `createFromFormat` puis comparée au texte (refuse le 2026-02-30) ; les couverts par l'expression `^[0-9]+$` | Jeux d'essai N1-01 à N1-14 | b5c5377 |
| 3 | 2026-12-18 | Claude | Implémenter R3 et R4 (T3) | Gardée : R4 ne compte que les réservations confirmées, jour par jour | Jeux d'essai N1-15 à N1-24 | 8f4f4d6 |
| 4 | 2026-12-18 | Claude | Écrire le script de jeux d'essai du niveau 1 et les réponses aux questions (T4) | Gardée | `php tests/jeux-essai.php` : 24 cas sur 24 | 26bbbd2 |
| 5 | 2026-12-18 | Claude | Calcul du montant R5, R6, R7 en entiers (T5) | Gardée : `intdiv` partout, arrondi par `intdiv($montant + 99, 100) * 100` | N2-01 à N2-09 (dont N2-05 : majoration puis arrondi) | 62497d2 |
| 6 | 2026-12-18 | Claude | Route `POST /annuler/@id` et R8 (T6) | Gardée : le statut change, la ligne n'est pas supprimée | N2-10 à N2-19 | cddf55a |
| 7 | 2026-12-18 | Claude | Jeux d'essai du niveau 2 et réponses aux questions (T7) | Gardée | 43 cas sur 43 | f873dfd |
| 8 | 2026-12-18 | Claude | Rédaction de ces journaux et de `NOTES.md` (T8) | Gardée : les parties personnelles sont à compléter par l'étudiant | Relecture des hash avec `git log` | 321d7cd |
| 9 | 2026-12-18 | Claude | Bonus B1 : pas de chevauchement pour un même client | Gardée : comparaison du nom avec `LOWER`, réservations annulées ignorées | B1-01 à B1-04 ; 47 cas sur 47 | 40b7791 |

## Bilan personnel

(À compléter par l'étudiant : une réponse de l'IA trouvée fausse ou incomplète, et une partie du code expliquée sans l'aide de l'IA.)
