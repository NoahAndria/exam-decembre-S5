<?php

namespace app\services;

class ClientValidation
{
    public static function text($value): string
    {
        return is_string($value) ? trim($value) : '';
    }

    public static function nameError(string $name, int $maxLength): ?string
    {
        return preg_match('/\A[^\p{Cc}]{1,' . $maxLength . '}\z/u', $name) === 1
            ? null
            : 'Saisissez un nom de 1 à ' . $maxLength . ' caractères.';
    }

    public static function mailError(string $mail): ?string
    {
        if ($mail === '') {
            return 'Saisissez votre adresse e-mail.';
        }
        return strlen($mail) > 254 || filter_var($mail, FILTER_VALIDATE_EMAIL) === false
            ? 'Saisissez une adresse e-mail valide.'
            : null;
    }

    public static function newPasswordError($password): ?string
    {
        if (!is_string($password) || preg_match('/\A[^\x00]{8,}\z/u', $password) !== 1) {
            return 'Saisissez un mot de passe d’au moins 8 caractères.';
        }
        return strlen($password) > 72 ? 'Utilisez au maximum 72 octets pour ce mot de passe.' : null;
    }

    public static function confirmationError($new, $confirmation): ?string
    {
        if (!is_string($confirmation) || $confirmation === '') {
            return 'Saisissez de nouveau votre nouveau mot de passe.';
        }
        return $new !== $confirmation ? 'Les deux nouveaux mots de passe doivent être identiques.' : null;
    }

}
