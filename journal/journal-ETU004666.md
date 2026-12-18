# Journal de travail : ETU004666

- **Nom et prénom** : STEVE-MICHEL Ny Kiady Mahery Jason
- **Numéro d'étudiant** : ETU004666
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/jasonl3/cantine-s3-STEVE-RAKOTOSON.git
- **Binôme** : RAKOTOSON Rovaniaina Harena (ETU004958)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | T1 : route POST /reserver, R1 nom vide |  | N1-01 | |
| 2026-12-18 | T2 : R1 nom fait d'espaces |  | N1-02 | |
| 2026-12-18 | T2 : R1 nom limité à 40 caractères |  | N1-03 | |
| 2026-12-18 | T2 : R1 couverts de 1 à 50, chiffres seulement |  | N1-04, N1-05, N1-06, N1-07 | |
| 2026-12-18 | T2 : R1 menu inconnu |  | N1-08 | |
| 2026-12-18 | T1 : enregistrement de la réservation |  | N1-09 | |
| 2026-12-18 | T2 : R2 fin avant le début |  | N1-10 | |
| 2026-12-18 | T2 : R2 dates qui existent |  | N1-11, N1-12 | |
| 2026-12-18 | T2 : R2 durée de 5 jours au maximum |  | N1-13, N1-14 | |
| 2026-12-18 | T3 : R3 délai de préparation |  | N1-15, N1-16, N1-17 | |
| 2026-12-18 | T3 : R4 disponibilité |  | N1-18 à N1-24 | |
| 2026-12-18 | T4 : réponses aux questions du niveau 1 |  | | |

## Difficultés rencontrées

- Le push en terminal était refusé (« Password authentication is not supported ») : GitHub n'accepte plus le mot de passe. Solution : pousser avec GitHub Desktop.
- `(int) '12,5'` donne 12, donc un nombre de couverts faux aurait été accepté. Cause : conversion silencieuse en entier. Solution : contrôler avec `ctype_digit` avant de convertir.
- `createFromFormat` accepte le 2026-02-30 et le transforme en 2 mars. Solution : comparer `format('Y-m-d')` au texte saisi.

## Apprentissages

(à écrire avec tes mots : une notion comprise, une erreur à ne plus faire)