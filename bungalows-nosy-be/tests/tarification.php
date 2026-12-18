<?php
declare(strict_types=1);

// php -d zend.assertions=1 -d assert.exception=1 tests/tarification.php
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Bungalow;
use Bungalows\Dates;
use Bungalows\Reservation;

$db = Base::enMemoire();
$bungalows = new Bungalow($db);
$id = $bungalows->creer(['nom' => 'Test', 'capacite' => 2, 'prix_base' => 100000]);
$reservation = new Reservation($db);

foreach ([
    '01-01' => 150000, '01-05' => 150000, '01-06' => 100000,
    '04-30' => 100000, '05-01' => 120000, '07-14' => 120000,
    '07-15' => 150000, '09-15' => 150000, '09-16' => 120000,
    '11-30' => 120000, '12-01' => 100000, '12-14' => 100000,
    '12-15' => 150000, '12-31' => 150000,
] as $moisJour => $prix) {
    $nuit = '2027-' . $moisJour;
    assert($reservation->calculerPrix($id, $nuit, Dates::ajouter($nuit, 1)) === $prix);
}

assert($reservation->calculerPrix($id, '2027-07-13', '2027-07-18') === 690000);
assert($reservation->calculerPrix($id, '2027-12-31', '2028-01-02') === 300000);
assert($reservation->calculerPrix($id, '2027-09-15', '2027-09-17') === 270000);
assert($reservation->calculerPrix($id, '2027-07-14', '2027-07-15') === 120000);

$bungalows->modifier($id, ['prix_base' => 101]);
assert($reservation->calculerPrix($id, '2027-07-15', '2027-07-16') === 152);
assert($reservation->calculerPrix($id, '2027-05-01', '2027-05-02') === 121);

echo "Tarification saisonnière : OK\n";
