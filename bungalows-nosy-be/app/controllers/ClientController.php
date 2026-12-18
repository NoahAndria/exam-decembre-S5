<?php

namespace app\controllers;

use app\models\Client;
use app\services\ClientValidation;
use Flight;
use PDOException;

class ClientController
{
    public static function index(): void
    {
        if (!self::authorize()) {
            return;
        }
        Flight::render('clients/index', ['clients' => Client::findAll()]);
    }

    public static function edit(string $id): void
    {
        $writing = Flight::request()->method === 'POST';
        if (!self::authorize($writing)) {
            return;
        }
        $client = Client::findById($id);
        if ($client === null) {
            Flight::halt(404, 'Client introuvable.');
            return;
        }
        $error = '';
        $mail = '';
        $canSetMail = $_SESSION['user']['role'] === 'ADMIN' && $client['mail'] === null;
        if ($writing) {
            foreach (['nom', 'tel'] as $field) {
                $value = Flight::request()->data[$field];
                $client[$field] = is_string($value) ? trim($value) : '';
            }
            $mail = $canSetMail ? ClientValidation::text(Flight::request()->data->mail) : '';
            if (preg_match('/\A[^\x00-\x1F\x7F]{1,200}\z/u', $client['nom']) !== 1
                || strlen($client['tel']) > 30 || preg_match('/\A\+?[0-9][0-9 ()-]*\z/', $client['tel']) !== 1) {
                $error = 'Saisissez un nom de 1 à 200 caractères et un numéro de téléphone de 30 caractères maximum (chiffres, espaces, parenthèses, tirets et préfixe +).';
            } elseif ($mail !== '' && ClientValidation::mailError($mail) !== null) {
                $error = 'Saisissez une adresse e-mail valide.';
            } else {
                try {
                    if (Client::update($id, $client['nom'], $client['tel'], $mail === '' ? null : strtolower($mail))) {
                        Flight::redirect('/backoffice/clients');
                        return;
                    }
                    if (Client::findById($id) === null) {
                        Flight::halt(404, 'Client introuvable.');
                        return;
                    }
                    $error = 'Une adresse e-mail vient d’être renseignée. Rechargez la page.';
                } catch (PDOException $exception) {
                    if ($exception->getCode() !== '23000') {
                        throw $exception;
                    }
                    if (str_contains($exception->getMessage(), 'UNIQUE constraint failed: client.mail')) {
                        $error = 'Cette adresse e-mail est déjà utilisée par un autre client.';
                    } elseif (str_contains($exception->getMessage(), 'UNIQUE constraint failed: client.tel')) {
                        $error = 'Ce numéro de téléphone est déjà utilisé par un autre client.';
                    } else {
                        throw $exception;
                    }
                }
            }
            Flight::response()->status(422);
        }
        Flight::render('clients/edit', ['client' => $client, 'error' => $error, 'mail' => $mail, 'canSetMail' => $canSetMail]);
    }

    private static function authorize(bool $writing = false): bool
    {
        Flight::response()->header('Cache-Control', 'no-store');
        if (!isset($_SESSION['user'])) {
            Flight::redirect('/backoffice/login');
            return false;
        }
        if ($writing && !AuthController::hasValidToken()) {
            Flight::halt(403, 'Jeton de formulaire invalide. Rechargez la page.');
            return false;
        }
        return true;
    }
}
