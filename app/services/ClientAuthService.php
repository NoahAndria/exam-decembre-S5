<?php

namespace app\services;

use app\models\Client;

class ClientAuthService
{
    public function authenticate(string $mail, string $password): ?array
    {
        $client = Client::findByMail(trim($mail));
        if (!$client || !password_verify($password, $client['mdp_hash'])) {
            return null;
        }

        unset($client['mdp_hash']);
        return $client;
    }

    public static function normalizeTel(string $tel): ?string
    {
        $tel = str_replace([' ', '-', '.', '(', ')'], '', trim($tel));
        if (preg_match('/\A(?:\+261|00261)([0-9]{9})\z/', $tel, $matches)) {
            return '0' . $matches[1];
        }
        if (str_starts_with($tel, '00')) {
            $tel = '+' . substr($tel, 2);
        }
        return preg_match('/\A\+?[0-9]{7,15}\z/', $tel) === 1 ? $tel : null;
    }
}
