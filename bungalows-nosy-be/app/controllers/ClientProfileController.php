<?php

namespace app\controllers;

use app\models\Client;
use app\services\ClientAuthService;
use app\services\ClientValidation;
use Flight;
use PDOException;

class ClientProfileController
{
    public static function profile(): void
    {
        $writing = Flight::request()->method === 'POST';
        if (!self::authorize($writing)) {
            return;
        }
        $client = $_SESSION['client'];
        $errors = [];
        if ($writing) {
            $data = Flight::request()->data;
            $client['nom'] = ClientValidation::text($data->nom);
            $client['tel'] = ClientValidation::text($data->tel);
            $tel = $client['tel'] === $_SESSION['client']['tel']
                ? $client['tel']
                : ClientAuthService::normalizeTel($client['tel']);
            $errors = array_filter([
                'nom' => ClientValidation::nameError($client['nom'], 200),
                'tel' => $tel === null || strlen($client['tel']) > 40 ? 'Saisissez un numéro de téléphone valide.' : null,
            ]);
            if (!$errors) {
                try {
                    if (!Client::update((string) $client['id'], $client['nom'], $tel)) {
                        Flight::halt(404, 'Profil introuvable.');
                        return;
                    }
                    self::saved('Votre profil a été mis à jour.');
                    return;
                } catch (PDOException $exception) {
                    if ($exception->getCode() !== '23000' || !str_contains($exception->getMessage(), 'UNIQUE constraint failed: client.tel')) {
                        throw $exception;
                    }
                    $errors['tel'] = 'Ce numéro de téléphone est déjà utilisé par un autre client.';
                }
            }
            Flight::response()->status(422);
        }
        $notice = $_SESSION['client_profile_notice'] ?? '';
        unset($_SESSION['client_profile_notice']);
        Flight::render('client/profile', ['client' => $client, 'errors' => $errors, 'notice' => $notice]);
    }

    public static function password(): void
    {
        $writing = Flight::request()->method === 'POST';
        if (!self::authorize($writing)) {
            return;
        }
        $errors = [];
        if ($writing) {
            $data = Flight::request()->data;
            $old = $data->current_password;
            $new = $data->new_password;
            $confirmation = $data->confirm_password;
            $errors = array_filter([
                'current_password' => !is_string($old) || $old === '' ? 'Saisissez votre mot de passe actuel.' : null,
                'new_password' => ClientValidation::newPasswordError($new),
                'confirm_password' => ClientValidation::confirmationError($new, $confirmation),
            ]);
            $id = (string) $_SESSION['client']['id'];
            $hash = Client::findPasswordHash($id);
            if ($hash === null) {
                Flight::halt(404, 'Profil introuvable.');
                return;
            }
            if (!isset($errors['current_password']) && !password_verify($old, $hash)) {
                $errors['current_password'] = 'Le mot de passe actuel est incorrect.';
            }
            if (!$errors) {
                if (Client::updatePassword($id, $hash, password_hash($new, PASSWORD_DEFAULT))) {
                    session_regenerate_id(true);
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                    self::saved('Votre mot de passe a été mis à jour.');
                    return;
                }
                $errors['current_password'] = 'Le mot de passe a changé. Saisissez votre mot de passe actuel.';
            }
            Flight::response()->status(422);
        }
        Flight::render('client/password', ['errors' => $errors]);
    }

    private static function saved(string $notice): void
    {
        $_SESSION['client_profile_notice'] = $notice;
        Flight::redirect('/client/profil');
    }

    private static function authorize(bool $writing): bool
    {
        Flight::response()->header('Cache-Control', 'no-store');
        if (!isset($_SESSION['client'])) {
            Flight::redirect('/login');
            return false;
        }
        if ($writing && !AuthController::hasValidToken()) {
            Flight::halt(403, 'Jeton de formulaire invalide. Rechargez la page.');
            return false;
        }
        return true;
    }
}
