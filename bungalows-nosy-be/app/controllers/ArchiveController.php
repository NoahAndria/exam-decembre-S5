<?php

namespace app\controllers;

use app\models\Circuit;
use app\models\Task;
use app\models\Vehicule;
use Flight;

class ArchiveController
{
    private const MODELS = ['taches' => Task::class, 'circuits' => Circuit::class, 'vehicules' => Vehicule::class];

    public static function index(): void
    {
        if (!self::authorize()) {
            return;
        }
        $restored = $_SESSION['archive_restored'] ?? false;
        unset($_SESSION['archive_restored']);
        $entries = array_merge(Task::archives(), Circuit::archives(), Vehicule::archives());
        usort($entries, fn($left, $right) => strcmp($right['deleted_at'], $left['deleted_at'])
            ?: strcmp($left['type'], $right['type']) ?: $right['id'] <=> $left['id']);
        Flight::render('archives/index', [
            'entries' => $entries,
            'restored' => $restored,
        ]);
    }

    public static function restore(string $type, string $id): void
    {
        if (!self::authorize(true)) {
            return;
        }
        $model = self::MODELS[$type] ?? null;
        if ($model === null || !$model::restaurer($id)) {
            Flight::halt(404, 'Élément supprimé introuvable.');
            return;
        }
        $_SESSION['archive_restored'] = true;
        Flight::redirect('/backoffice/suppressions');
    }

    private static function authorize(bool $writing = false): bool
    {
        Flight::response()->header('Cache-Control', 'no-store');
        if (!isset($_SESSION['user'])) {
            Flight::redirect('/backoffice/login');
            return false;
        }
        if ($writing && !AuthController::hasValidToken()) {
            Flight::halt(403, 'Jeton de formulaire invalide. Rechargez la page.');
            return false;
        }
        return true;
    }
}
