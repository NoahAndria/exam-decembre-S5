<?php

use app\api\Reponse;
use app\api\v1\ReservationControllerV1;
use app\api\v2\ReservationControllerV2;

Flight::map('notFound', function () {
    $path = parse_url(Flight::request()->url, PHP_URL_PATH);
    if ($path === '/api/v2' || str_starts_with($path, '/api/v2/')) {
        Flight::json(['erreur' => [
            'code' => 'NOT_FOUND',
            'message' => 'Route introuvable',
            'champs' => (object) [],
        ]], 404);
        return;
    }
    if ($path === '/api' || str_starts_with($path, '/api/')) {
        Reponse::erreur('Route introuvable', 404);
    } else {
        Flight::app()->_notFound();
    }
});

Flight::group('/api/v2', function () {
    Flight::route('GET /reservations', [ReservationControllerV2::class, 'lister']);
});

Flight::group('/api/v1', function () {
    Flight::route("GET /reservations", [ReservationControllerV1::class, 'lister']);
    Flight::route("GET /reservations/@id", [ReservationControllerV1::class, 'lire']);
    Flight::route("POST /reservations", [ReservationControllerV1::class, 'creer']);
    Flight::route("PUT /reservations/@id", [ReservationControllerV1::class, 'modifier']);
    Flight::route("DELETE /reservations/@id", [ReservationControllerV1::class, 'supprimer']);
});
