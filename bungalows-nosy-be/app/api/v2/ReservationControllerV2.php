<?php

namespace app\api\v2;

use app\models\Reservation;
use Flight;

class ReservationControllerV2
{
    public static function lister(): void
    {
        $query = Flight::request()->query;
        $page = filter_var($query->page ?? '1', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $limite = filter_var($query->limite ?? '10', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $statut = $query->statut;
        $champs =  [];

        if ($page === false) {
            $champs['page'] = 'La page doit être un entier positif.';
        }
        if ($limite === false) {
            $champs['limite'] = 'La limite doit être un entier positif.';
        }
        if ($statut !== null && (!is_string($statut) || !in_array($statut, ['envoye', 'annule'], true))) {
            $champs['statut'] = 'Le statut doit être envoye ou annule.';
        }
        if ($page !== false && $limite !== false && $page - 1 > intdiv(PHP_INT_MAX, $limite)) {
            $champs['page'] = 'La page demandée est trop grande.';
        }
        if ($champs) {
            Flight::json(['erreur' => [
                'code' => 'VALIDATION',
                'message' => 'Paramètres de liste invalides.',
                'champs' => $champs,
            ]], 400);
            return;
        }

        $reservations = Reservation::listerAvecDetails($statut, $limite, ($page - 1) * $limite);
        Flight::json([
            'data' => array_map([ReservationPresentateurV2::class, 'donneesPubliques'], $reservations),
            'meta' => ['page' => $page, 'limite' => $limite, 'total' => Reservation::compter($statut)],
        ]);
    }
}
