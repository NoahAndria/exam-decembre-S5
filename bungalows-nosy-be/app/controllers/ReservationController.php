<?php

namespace app\controllers;

use app\models\Reservation;
use Flight;

class ReservationController
{
    public static function index(): void
    {
        if (!self::authorize()) {
            return;
        }
        Flight::render('reservations/index', ['reservations' => Reservation::findAllReservations()]);
    }

    public static function cancel(string $id): void
    {
        if (!self::authorize()) {
            return;
        }
        if (!AuthController::hasValidToken()) {
            Flight::halt(403, 'Jeton de formulaire invalide. Rechargez la page.');
            return;
        }
        if (!Reservation::cancelReservation($id)) {
            Flight::halt(404, 'Réservation introuvable.');
            return;
        }
        Flight::redirect('/backoffice/reservations');
    }

    private static function authorize(): bool
    {
        Flight::response()->header('Cache-Control', 'no-store');
        if (!isset($_SESSION['user'])) {
            Flight::redirect('/backoffice/login');
            return false;
        }
        return true;
    }
}
