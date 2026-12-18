<?php

namespace app\api\v1;

class ReservationPresentateurV1
{
    public static function donneesPubliques(array $reservation): array
    {
        unset($reservation['confirmation_token']);
        return $reservation;
    }
}
