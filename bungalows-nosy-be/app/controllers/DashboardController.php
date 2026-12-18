<?php

namespace app\controllers;

use app\models\Reservation;
use Flight;

class DashboardController
{
    public static function index(): void
    {
        Flight::response()->header('Cache-Control', 'no-store');
        if (!isset($_SESSION['user'])) {
            Flight::redirect('/backoffice/login');
            return;
        }
        if ($_SESSION['user']['role'] !== 'ADMIN') {
            Flight::halt(403, 'Accès réservé à l’administrateur.');
            return;
        }
        Flight::render('admin/dashboard', ['stats' => Reservation::dashboardStats()]);
    }
}
