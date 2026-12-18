<?php
declare(strict_types=1);

// php -d zend.assertions=1 -d assert.exception=1 tests/chevauchement.php
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Bungalow;
use Bungalows\Reservation;

$db = Base::enMemoire();
$bungalows = new Bungalow($db);
$bungalow = $bungalows->creer(['nom' => 'Ylang', 'capacite' => 2, 'prix_base' => 120000]);
$autreBungalow = $bungalows->creer(['nom' => 'Vanille', 'capacite' => 4, 'prix_base' => 180000]);
$reservations = new Reservation($db);
assert(!$reservations->chevauchent($bungalow, '2027-01-10', '2027-01-14'));
assert($reservations->calculerPrix($bungalow, '2027-01-10', '2027-01-14') === 480000);
assert($reservations->calculerPrix($autreBungalow, '2027-01-31', '2027-02-01') === 180000);
assert($reservations->calculerPrix($autreBungalow, '2028-02-28', '2028-03-01') === 360000);

$reservations->creer([
    'id_bungalow' => $bungalow, 'nom_client' => 'Client test', 'email' => 'test@exemple.mg',
    'arrivee' => '2027-01-10', 'depart' => '2027-01-14', 'adultes' => 2,
    'net' => 480000, 'taxe' => 16000, 'verse' => 144000, 'cree_le' => '2026-12-18',
]);

foreach ([
    ['2027-01-08', '2027-01-10', false],
    ['2027-01-14', '2027-01-16', false],
    ['2027-01-15', '2027-01-17', false],
    ['2027-01-09', '2027-01-11', true],
    ['2027-01-13', '2027-01-15', true],
    ['2027-01-11', '2027-01-13', true],
    ['2027-01-08', '2027-01-16', true],
    ['2027-01-10', '2027-01-14', true],
] as [$arrivee, $depart, $attendu]) {
    assert($reservations->chevauchent($bungalow, $arrivee, $depart) === $attendu);
    $erreurs = $reservations->valider(['id_bungalow' => $bungalow, 'arrivee' => $arrivee, 'depart' => $depart, 'jour' => '2026-12-18', 'adultes' => 2, 'enfants' => 0]);
    assert(count($erreurs) === ($attendu ? 1 : 0));
}

assert(!$reservations->chevauchent($autreBungalow, '2027-01-10', '2027-01-14'));
assert($reservations->valider(['id_bungalow' => $autreBungalow, 'arrivee' => '2027-01-10', 'depart' => '2027-01-14', 'jour' => '2026-12-18', 'adultes' => 2, 'enfants' => 0]) === []);
assert(count($reservations->lister()) === 1);

foreach ([
    ['2027-01-10', '2027-01-14', '2027-01-10'],
    ['2028-02-29', '2028-03-01', '2028-02-28'],
] as [$arrivee, $depart, $jour]) {
    assert($reservations->valider(['id_bungalow' => $autreBungalow, 'arrivee' => $arrivee, 'depart' => $depart, 'jour' => $jour, 'adultes' => 2, 'enfants' => 0]) === []);
}

// Une date refusée doit arrêter la validation avant la requête de chevauchement.
$dbSansReservations = Base::enMemoire();
$dbSansReservations->exec('DROP TABLE reservation');
$validation = new Reservation($dbSansReservations);
foreach ([
    ['2027/01/10', '2027-01-14', '2027-01-01'],
    ['2027-1-10', '2027-01-14', '2027-01-01'],
    ['2027-02-30', '2027-03-04', '2027-01-01'],
    ['2027-02-29', '2027-03-04', '2027-01-01'],
    ['2027-01-10', '2027-02-30', '2027-01-01'],
    ['2027-01-10', '2027-01-14', '2026-02-30'],
    ['2027-01-10', '2027-01-14', '2027-01-11'],
    ['2027-01-10', '2027-01-10', '2027-01-01'],
    ['2027-01-10', '2027-01-09', '2027-01-01'],
    ['', '2027-01-14', '2027-01-01'],
    ["2027-01-10\0", '2027-01-14', '2027-01-01'],
] as [$arrivee, $depart, $jour]) {
    $erreurs = $validation->valider(['id_bungalow' => 1, 'arrivee' => $arrivee, 'depart' => $depart, 'jour' => $jour, 'adultes' => 2, 'enfants' => 0]);
    assert(count($erreurs) === 1);
}
assert($validation->valider(['id_bungalow' => 1, 'arrivee' => '2027-01-10', 'depart' => '2027-01-14']) !== []);

echo "Dates, chevauchement en base et validation : OK\n";
