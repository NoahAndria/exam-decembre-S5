<?php

namespace app\api\v1;

use app\models\Reservation;
use Flight;
use InvalidArgumentException;
use PDOException;

class ReservationControllerV1
{
    public static function lister(): void
    {
        Flight::json(array_map([ReservationPresentateurV1::class, 'donneesPubliques'], Reservation::lister()));
    }

    public static function lire(string $id): void
    {
        $numero = filter_var($id, FILTER_VALIDATE_INT);
        $reservation = $numero === false ? null : Reservation::trouver($numero);
        if ($reservation === null) {
            Reponse::erreur('Réservation introuvable', 404);
            return;
        }

        Flight::json(ReservationPresentateurV1::donneesPubliques($reservation));
    }

    public static function creer(): void
    {
        $data = self::lireCorps();
        if ($data === null) {
            return;
        }

        try {
            $id = Reservation::creer($data);
        } catch (InvalidArgumentException | PDOException $exception) {
            self::erreurEcriture($exception);
            return;
        }

        $reservation = Reservation::trouver($id) ?? ['id' => $id];
        Flight::response()->header('Location', "/api/v1/commandes/$id");
        Flight::json(ReservationPresentateurV1::donneesPubliques($reservation), 201);
    }

    public static function modifier(string $id): void
    {
        $numero = filter_var($id, FILTER_VALIDATE_INT);
        if ($numero === false || Reservation::trouver($numero) === null) {
            Reponse::erreur('Réservation introuvable', 404);
            return;
        }

        $data = self::lireCorps();
        if ($data === null) {
            return;
        }

        try {
            $modifiee = Reservation::modifier($numero, $data);
        } catch (InvalidArgumentException | PDOException $exception) {
            self::erreurEcriture($exception);
            return;
        }

        if (!$modifiee) {
            Reponse::erreur('Réservation introuvable', 404);
            return;
        }

        self::lire($id);
    }

    public static function supprimer(string $id): void
    {
        $numero = filter_var($id, FILTER_VALIDATE_INT);
        if ($numero === false || Reservation::trouver($numero) === null || !Reservation::supprimer($numero)) {
            Reponse::erreur('Réservation introuvable', 404);
            return;
        }

        Flight::response()->status(204);
    }

    private static function lireCorps(): ?array
    {
        $data = json_decode(Flight::request()->getBody(), true);
        if (!is_array($data)) {
            Reponse::erreur('Corps JSON invalide', 400);
            return null;
        }

        if (array_key_exists('confirmation_token', $data)) {
            Reponse::erreur('Champ de réservation non modifiable', 400);
            return null;
        }

        foreach (['id_reserveur', 'id_depart', 'nombre_places'] as $champ) {
            if (array_key_exists($champ, $data) && (!is_int($data[$champ]) || $data[$champ] < 1)) {
                Reponse::erreur("Le champ $champ doit être un entier positif", 400);
                return null;
            }
        }

        return $data;
    }

    private static function erreurEcriture(\Exception $exception): void
    {
        if ($exception instanceof PDOException && $exception->getCode() !== '23000') {
            throw $exception;
        }

        Reponse::erreur('Données de réservation invalides', 400);
    }
}
