<?php
declare(strict_types=1);

// php -d zend.assertions=1 -d assert.exception=1 tests/chevauchement.php
require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Reservation;

foreach ([
    ['2027-01-10', '2027-01-14', '2027-01-14', '2027-01-16', false],
    ['2027-01-10', '2027-01-14', '2027-01-15', '2027-01-17', false],
    ['2027-01-10', '2027-01-14', '2027-01-13', '2027-01-15', true],
    ['2027-01-10', '2027-01-20', '2027-01-12', '2027-01-13', true],
    ['2027-01-10', '2027-01-12', '2027-01-10', '2027-01-12', true],
] as [$arriveeA, $departA, $arriveeB, $departB, $attendu]) {
    assert(Reservation::chevauchent($arriveeA, $departA, $arriveeB, $departB) === $attendu);
    assert(Reservation::chevauchent($arriveeB, $departB, $arriveeA, $departA) === $attendu);
}

echo "Chevauchement : OK\n";
