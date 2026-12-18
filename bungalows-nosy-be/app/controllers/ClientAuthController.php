<?php

namespace app\controllers;

use app\models\AuditLog;
use app\models\Client;
use app\services\ClientAuthService;
use app\services\ClientValidation;
use Flight;

class ClientAuthController
{
    public static function showLogin(): void
    {
        Flight::response()->header('Cache-Control', 'no-store');
        if (isset($_SESSION['client'])) {
            Flight::redirect('/client/departs');
            return;
        }
        $passwordReset = $_SESSION['password_reset_complete'] ?? false;
        unset($_SESSION['password_reset_complete']);
        Flight::render('auth/client-login', ['mail' => '', 'errors' => [], 'passwordReset' => $passwordReset]);
    }

    public static function login(): void
    {
        Flight::response()->header('Cache-Control', 'no-store');
        if (!AuthController::hasValidToken()) {
            Flight::halt(403, 'Jeton de formulaire invalide. Rechargez la page.');
            return;
        }

        $mail = ClientValidation::text(Flight::request()->data->mail);
        $password = Flight::request()->data->password;
        $errors = array_filter([
            'mail' => ClientValidation::mailError($mail),
            'password' => !is_string($password) || $password === '' ? 'Saisissez votre mot de passe.' : null,
        ]);
        if ($errors) {
            AuditLog::record('LOGIN_USER_FAILED', null, 'CLIENT', null);
            Flight::response()->status(422);
            Flight::render('auth/client-login', ['mail' => $mail, 'errors' => $errors]);
            return;
        }
        $auth = new ClientAuthService();
        $client = $auth->authenticate($mail, $password);
        if (!$client) {
            AuditLog::record('LOGIN_USER_FAILED', null, 'CLIENT', null);
            Flight::response()->status(401);
            Flight::render('auth/client-login', [
                'mail' => $mail,
                'errors' => ['password' => 'Adresse e-mail ou mot de passe incorrect.'],
            ]);
            return;
        }

        self::startSession($client);
    }

    public static function register(): void
    {
        Flight::response()->header('Cache-Control', 'no-store');
        if (isset($_SESSION['client'])) {
            Flight::redirect('/client/departs');
            return;
        }
        $form = ['name' => '', 'tel' => '', 'mail' => '', 'errors' => []];
        if (Flight::request()->method === 'POST') {
            if (!AuthController::hasValidToken()) {
                Flight::halt(403, 'Jeton de formulaire invalide. Rechargez la page.');
                return;
            }
            $data = Flight::request()->data;
            $form['name'] = ClientValidation::text($data->name);
            $form['tel'] = ClientValidation::text($data->tel);
            $form['mail'] = ClientValidation::text($data->mail);
            $tel = ClientAuthService::normalizeTel($form['tel']);
            $password = $data->password;
            $form['errors'] = array_filter([
                'name' => ClientValidation::nameError($form['name'], 100),
                'tel' => $tel === null || strlen($form['tel']) > 40 ? 'Saisissez un numéro de téléphone valide.' : null,
                'mail' => ClientValidation::mailError($form['mail']),
                'password' => ClientValidation::newPasswordError($password),
            ]);
            if (!$form['errors']) {
                $mail = strtolower($form['mail']);
                $client = Client::create($form['name'], $tel, password_hash($password, PASSWORD_DEFAULT), $mail);
                if ($client) {
                    self::startSession($client);
                    return;
                }
                $form['errors'] = array_filter([
                    'mail' => Client::findByMail($mail) ? 'Un compte utilise déjà cette adresse e-mail.' : null,
                    'tel' => Client::findByTel($tel) ? 'Un compte utilise déjà ce numéro de téléphone.' : null,
                ]);
            }
            Flight::response()->status(422);
        }
        Flight::render('auth/client-register', $form);
    }

    public static function logout(): void
    {
        if (!AuthController::hasValidToken()) {
            Flight::halt(403, 'Jeton de formulaire invalide. Rechargez la page.');
            return;
        }
        $_SESSION = [];
        session_regenerate_id(true);
        Flight::redirect('/');
    }

    private static function startSession(array $client): void
    {
        session_regenerate_id(true);
        $_SESSION = ['client' => $client, 'csrf_token' => bin2hex(random_bytes(32))];
        Flight::redirect('/client/departs');
    }
}
