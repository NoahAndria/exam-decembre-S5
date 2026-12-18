<?php

namespace app\controllers;

use Flight;

class HomeController
{
    public static function showHome(): void
    {
        if (isset($_SESSION['client'])) {
            Flight::redirect('/client/departs');
            return;
        }
        $user = $_SESSION['user'] ?? null;
        if ($user) {
            Flight::redirect($user['role'] === 'ADMIN' ? '/admin-page' : '/user-page');
            return;
        }
        Flight::render('client/landing');
    }

    public static function showUserPage(): void
    {
        self::showPage('USER');
    }

    public static function showAdminPage(): void
    {
        self::showPage('ADMIN');
    }

    private static function showPage(string $role): void
    {
        $user = $_SESSION['user'] ?? null;
        if (!$user) {
            Flight::redirect('/backoffice/login');
            return;
        }
        if ($user['role'] !== $role) {
            Flight::halt(403, 'Access denied.');
            return;
        }
        Flight::response()->header('Cache-Control', 'no-store');
        Flight::render('home', ['user' => $user]);
    }
}
