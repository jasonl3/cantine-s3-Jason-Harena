<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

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

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).
Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();

    $client = $donnees['client'] ?? '';
    $menu = $donnees['menu'] ?? '';
    $couverts = $donnees['couverts'] ?? '';
    $dateDebut = $donnees['date_debut'] ?? '';
    $dateFin = $donnees['date_fin'] ?? '';
    $dateJour = $donnees['date_jour'] ?? '2026-03-02';

    $debut = DateTime::createFromFormat('!Y-m-d', $dateDebut);
    $fin = DateTime::createFromFormat('!Y-m-d', $dateFin);
    $jour = DateTime::createFromFormat('!Y-m-d', $dateJour);
    $datesValides = $debut !== false && $debut->format('Y-m-d') === $dateDebut && $fin !== false && $fin->format('Y-m-d') === $dateFin;

    $stmt = $pdo->prepare('SELECT 1 FROM menus WHERE code = :code');
    $stmt->execute([':code' => $menu]);
    $menuExiste = $stmt->fetchColumn() !== false;

    $message = null;
    $type = 'succes';

    $longueur = mb_strlen(trim($client));
    if ($longueur < 1 || $longueur > 40) {
        $message = 'R1 : le nom du client doit contenir de 1 à 40 caractères.';
        $type = 'erreur';
    }
    elseif (!ctype_digit($couverts) || (int) $couverts < 1 || (int) $couverts > 50) {
        $message = 'R1 : le nombre de couverts doit être un entier de 1 à 50.';
        $type = 'erreur';
    } elseif (!$menuExiste) {
        $message = "R1 : ce menu n'existe pas.";
        $type = 'erreur';
    } elseif (!$datesValides) {
        $message = 'R2 : les dates doivent être au format AAAA-MM-JJ et exister.';
        $type = 'erreur';
    } elseif ($dateFin < $dateDebut) {
        $message = 'R2 : la date de fin ne peut pas être avant la date de début.';
        $type = 'erreur';
    } elseif ((int) $debut->diff($fin)->format('%a') + 1 > 5) {
        $message = 'R2 : la durée est de 5 jours au maximum (premier et dernier jour compris).';
        $type = 'erreur';
    } elseif ((int) $jour->diff($debut)->format('%r%a') < 2) {
        $message = 'R3 : le premier jour doit être au moins 2 jours après la date du jour.';
        $type = 'erreur';
    } else {
        $requete = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0) FROM reservations
             WHERE statut = 'confirmee' AND date_debut <= :jour AND date_fin >= :jour"
        );
        $jourDepasse = null;
        $jourCourant = clone $debut;
        while ($jourCourant <= $fin) {
            $requete->execute([':jour' => $jourCourant->format('Y-m-d')]);
            if ((int) $requete->fetchColumn() + (int) $couverts > 120) {
                $jourDepasse = $jourCourant->format('Y-m-d');
                break;
            }
            $jourCourant->modify('+1 day');
        }

        if ($jourDepasse !== null) {
            $message = 'R4 : plus assez de places le ' . $jourDepasse . ' (maximum 120 couverts par jour).';
            $type = 'erreur';
        } else {
            $insertion = $pdo->prepare(
                "INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
                 VALUES (:client, :menu, :couverts, :date_debut, :date_fin, 0, 'confirmee', :date_reservation)"
            );
            $insertion->execute([
                ':client' => trim($client),
                ':menu' => $menu,
                ':couverts' => (int) $couverts,
                ':date_debut' => $dateDebut,
                ':date_fin' => $dateFin,
                ':date_reservation' => $dateJour,
            ]);
            $message = 'Réservation enregistrée.';
        }
    }

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $donnees,
        'dateJour' => $dateJour,
    ]);
});
Flight::start();
