<?php

namespace app\api\v1;

use Flight;

class Reponse
{
    public static function erreur(string $message, int $statut): void
    {
        Flight::json(['error' => $message], $statut);
    }
}
