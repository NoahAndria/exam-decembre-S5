<?php

namespace app\controllers;

use app\models\Categorie;
use app\models\Circuit;
use app\models\CircuitVehicule;
use app\models\Reservation;
use Flight;

class ClientDepartController
{
    public static function index(): void
    {
        if (!self::authorize()) {
            return;
        }
        $filters = ['categorie' => '', 'circuit' => '', 'recherche' => '', 'tri' => 'date'];
        foreach ($filters as $field => $default) {
            $value = Flight::request()->query[$field] ?? $default;
            if (!is_string($value)) {
                Flight::halt(400, 'Paramètres de recherche invalides.');
                return;
            }
            $filters[$field] = trim($value);
        }
        foreach (['categorie', 'circuit'] as $field) {
            if ($filters[$field] !== '' && filter_var($filters[$field], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
                Flight::halt(400, 'Filtre de catégorie ou de circuit invalide.');
                return;
            }
        }
        if (!isset(CircuitVehicule::SORTS[$filters['tri']]) || preg_match('/\A[^\x00-\x1F\x7F]{0,200}\z/u', $filters['recherche']) !== 1) {
            Flight::halt(400, 'Paramètres de recherche ou de tri invalides.');
            return;
        }
        Flight::render('client/departs', [
            'departs' => CircuitVehicule::findUpcoming($filters),
            'filters' => $filters,
            'categories' => Categorie::findAll(),
            'circuits' => Circuit::findAll(),
        ]);
    }

    public static function show(string $id): void
    {
        if (self::authorize()) {
            $quantity = Flight::request()->query->places;
            $places = self::parsePlaces($quantity);
            $errors = $quantity !== null && $places === null
                ? ['places' => 'Saisissez un nombre entier de places, égal ou supérieur à 1.']
                : [];
            self::showDepart($id, $errors, $errors ? 422 : 200, $places, true);
        }
    }

    public static function reserve(string $id): void
    {
        if (!self::authorize()) {
            return;
        }
        if (!AuthController::hasValidToken()) {
            Flight::halt(403, 'Jeton de formulaire invalide. Rechargez la page.');
            return;
        }
        $places = self::parsePlaces(Flight::request()->data->places);
        $token = Flight::request()->data->confirmation_token;
        if ($places === null) {
            self::showDepart($id, ['places' => 'Saisissez un nombre entier de places, égal ou supérieur à 1.'], 422);
            return;
        }
        if (!is_string($token) || preg_match('/\A[a-f0-9]{32}\z/', $token) !== 1) {
            self::showDepart($id, ['form' => 'La confirmation est invalide. Cliquez de nouveau sur Réserver.'], 422, $places);
            return;
        }
        if (Reservation::reserve($id, (int) $_SESSION['client']['id'], $places, $token)) {
            $_SESSION['reservation_confirmee'] = true;
            Flight::redirect('/client/reservations');
            return;
        }
        self::showDepart($id, ['places' => 'Ce nombre de places n’est plus disponible pour ce départ.'], 409, $places);
    }

    public static function reservations(): void
    {
        if (!self::authorize()) {
            return;
        }
        $confirmed = $_SESSION['reservation_confirmee'] ?? false;
        unset($_SESSION['reservation_confirmee']);
        Flight::render('client/reservations', [
            'reservations' => Reservation::reservationsForClient((int) $_SESSION['client']['id']),
            'confirmed' => $confirmed,
        ]);
    }

    private static function showDepart(string $id, array $errors = [], int $status = 200, ?int $places = null, bool $preview = false): void
    {
        $depart = CircuitVehicule::findById($id);
        if ($depart === null) {
            Flight::halt(404, 'Départ introuvable.');
            return;
        }
        $remaining = (int) $depart['places_restantes'];
        $canBook = $depart['a_venir'] && !$depart['archive'] && $depart['disponible'] && $remaining > 0;
        if ($preview && $places !== null && (!$canBook || $places > $remaining)) {
            $errors['places'] = 'Ce nombre de places est indisponible pour ce départ.';
            $status = 422;
        }
        if (!$canBook && isset($errors['places'])) {
            unset($errors['places']);
            $errors['form'] = 'Ce départ ne peut plus être réservé.';
        }
        Flight::response()->status($status);
        Flight::render('client/depart', [
            'depart' => $depart,
            'errors' => $errors,
            'canBook' => $canBook,
            'remaining' => $remaining,
            'places' => $places ?? 1,
            'showConfirmation' => $preview && $places !== null && !$errors,
        ]);
    }

    private static function parsePlaces($value): ?int
    {
        if (!is_string($value)) {
            return null;
        }
        $places = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        return $places === false ? null : $places;
    }

    private static function authorize(): bool
    {
        Flight::response()->header('Cache-Control', 'no-store');
        if (!isset($_SESSION['client'])) {
            Flight::redirect('/login');
            return false;
        }
        return true;
    }
}
