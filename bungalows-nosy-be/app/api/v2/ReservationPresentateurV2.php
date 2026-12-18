<?php

namespace app\api\v2;

class ReservationPresentateurV2
{
    public static function donneesPubliques(array $reservation): array
    {
        return [
            'id' => $reservation['id'],
            'client' => $reservation['client'],
            'montant' => [
                'valeur' => $reservation['nombre_places'] * $reservation['prix_ar'],
                'devise' => 'MGA',
            ],
            'statut' => $reservation['statut'],
            'date_reservation' => substr($reservation['dateReservation'], 0, 10),
        ];
    }
}
