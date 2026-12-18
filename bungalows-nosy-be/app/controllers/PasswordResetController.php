<?php

namespace app\controllers;

use app\models\Client;
use app\models\PasswordResetToken;
use app\services\ClientValidation;
use app\services\SimulatedInbox;
use DateTimeImmutable;
use DateTimeZone;
use Flight;
use Throwable;

class PasswordResetController
{
    public static function requestReset(): void
    {
        Flight::response()->header('Cache-Control', 'no-store');
        $mail = '';
        $errors = [];
        if (Flight::request()->method === 'POST') {
            if (!self::validateCsrf()) {
                return;
            }
            $mail = ClientValidation::text(Flight::request()->data->mail);
            $error = ClientValidation::mailError($mail);
            if ($error !== null) {
                $errors['mail'] = $error;
            } else {
                $client = Client::findByMail($mail);
                if ($client === null) {
                    $errors['mail'] = 'Aucun compte client ne correspond à cette adresse e-mail.';
                } elseif (self::generateMessage($client)) {
                    Flight::redirect('/mot-de-passe-oublie/demande-envoyee');
                    return;
                } else {
                    Flight::response()->status(500);
                    $errors['form'] = 'Le message simulé n’a pas pu être créé. Réessayez.';
                }
            }
            if (isset($errors['mail'])) {
                Flight::response()->status(422);
            }
        }
        Flight::render('auth/password-request', ['mail' => $mail, 'errors' => $errors]);
    }

    public static function sent(): void
    {
        Flight::response()->header('Cache-Control', 'no-store');
        Flight::render('auth/password-request-sent');
    }

    public static function reset(): void
    {
        Flight::response()->header('Cache-Control', 'no-store');
        Flight::response()->header('Referrer-Policy', 'no-referrer');
        $request = Flight::request();
        $writing = $request->method === 'POST';
        if ($writing && !self::validateCsrf()) {
            return;
        }
        $token = $writing ? $request->data->token : $request->query->token;
        $tokenHash = is_string($token) && preg_match('/\A[a-f0-9]{64}\z/', $token) === 1
            ? hash('sha256', $token)
            : null;
        $valid = $tokenHash !== null && PasswordResetToken::isActive($tokenHash);
        $errors = [];
        if ($valid && $writing) {
            $password = $request->data->new_password;
            $errors = array_filter([
                'new_password' => ClientValidation::newPasswordError($password),
                'confirm_password' => ClientValidation::confirmationError($password, $request->data->confirm_password),
            ]);
            if (!$errors) {
                if (PasswordResetToken::complete($tokenHash, password_hash($password, PASSWORD_DEFAULT))) {
                    $_SESSION['password_reset_complete'] = true;
                    Flight::redirect('/login');
                    return;
                }
                $valid = false;
            }
        }
        Flight::response()->status($valid ? ($errors ? 422 : 200) : 410);
        Flight::render('auth/password-reset', ['token' => $token, 'valid' => $valid, 'errors' => $errors]);
    }

    private static function generateMessage(array $client): bool
    {
        $token = bin2hex(random_bytes(32));
        $expiry = (new DateTimeImmutable('now', new DateTimeZone('UTC')))->modify('+30 minutes');
        $baseUrl = getenv('TRANSPORT_BASE_URL') ?: 'http://localhost:' . (int) ($_SERVER['SERVER_PORT'] ?? 8000);
        $html = Flight::view()->fetch('auth/reset-inbox', [
            'expiration' => $expiry->setTimezone(new DateTimeZone('Indian/Antananarivo'))->format('d/m/Y H:i') . ' (heure de Madagascar)',
            'url' => rtrim($baseUrl, '/') . '/reinitialiser-mot-de-passe?token=' . $token,
        ]);
        $inbox = new SimulatedInbox(getenv('TRANSPORT_INBOX_DIR') ?: PROJECT_ROOT . '/inbox-simulation');
        $pdo = Flight::db();
        $pdo->beginTransaction();
        try {
            PasswordResetToken::issue((int) $client['id'], hash('sha256', $token), $expiry->format('Y-m-d H:i:s'));
            if (!$inbox->write($client['mail'], $html)) {
                $pdo->rollBack();
                return false;
            }
            $pdo->commit();
            return true;
        } catch (Throwable $error) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $error;
        }
    }

    private static function validateCsrf(): bool
    {
        if (!AuthController::hasValidToken()) {
            Flight::halt(403, 'Jeton de formulaire invalide. Rechargez la page.');
            return false;
        }
        return true;
    }
}
