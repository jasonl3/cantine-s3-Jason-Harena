# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| STEVE-MICHEL Ny Kiady Mahery Jason | | ETU004666 | jasonl3(github)|
| RAKOTOSON Rovaniaina Harena | | ETU004958 |Rovaniainaklaus-cmyk(github) |

Adresse du dépôt public : https://github.com/jasonl3/cantine-s3-STEVE-RAKOTOSON.git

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

(Écrivez ici les choix du binôme : où se trouve chaque règle, pourquoi, les difficultés.)

---

## Réponses aux questions de réflexion

### Niveau 1

1. Les contrôles du navigateur (champ « nombre », champ « date », liste déroulante) ne protègent que l'écran. On peut les contourner en modifiant la page avec « Inspecter », ou en envoyant la requête directement avec curl ou un autre outil : le serveur reçoit alors n'importe quelle valeur. Nous l'avons vu avec le menu : la liste ne propose que « classique » et « zebu », mais en remplaçant la valeur par « poulet » le serveur a reçu un menu inconnu. Seul le contrôle en PHP est sûr, car il est fait juste avant l'enregistrement dans la base. Les contrôles du navigateur restent utiles pour aider l'utilisateur, mais ils ne remplacent pas ceux du serveur
2. La règle est appliquée dans la requête de R4, dans la route POST /reserver de public/index.php : la clause WHERE statut = 'confirmee' ne garde que les réservations confirmées quand on additionne les couverts d'un jour. Si on l'oubliait, les réservations annulées seraient comptées comme si elles étaient encore là. Mme Hanta verrait des refus « plus assez de places » alors que la cuisine a de la place. Par exemple le 10 mars, le Collège Andohalo (80) a une réservation confirmée et Rasoa Hanta (50) une réservation annulée : une demande de 40 couverts serait refusée (80 + 50 + 40 = 170) au lieu d'être acceptée (80 + 40 = 120). Elle perdrait des clients sans le savoir
3. L'ordre fixe R1, R2, R3, R4 rend le résultat prévisible : une même saisie donne toujours le même message, et seul le premier refus s'affiche. Il est aussi nécessaire pour le code. Chaque règle suppose que les précédentes sont respectées : R3 calcule un écart entre deux dates, et R4 boucle sur chaque jour de la période, ce qui n'a de sens que si les dates existent (R2). Dans ma route, c'est la chaîne if / elseif qui l'assure : le premier elseif vrai gagne et les suivants ne sont pas évalués. Exemple : un nom vide (R1) avec une date de fin avant la date de début (R2), par exemple du 2026-04-12 au 2026-04-11. Les deux règles sont violées, mais seul le message de R1 s'affiche, parce que R1 est contrôlée en premier

### Niveau 2

1. 
2. 
3. 
