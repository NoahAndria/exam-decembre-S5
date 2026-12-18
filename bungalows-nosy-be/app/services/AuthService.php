<?php

namespace app\services;

use app\models\User;

class AuthService
{
    public function authenticate(string $email, string $password): ?array
    {
        $user = User::findByEmail(trim($email));
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return null;
        }
        if (!$user['active']) {
            throw new \DomainException('Compte inactif, contactez votre admin.');
        }

        unset($user['password_hash']);
        return $user;
    }
}
