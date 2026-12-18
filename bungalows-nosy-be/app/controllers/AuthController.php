<?php

namespace app\controllers;

use app\models\AuditLog;
use app\services\AuthService;
use Flight;

class AuthController
{
    public static function showLogin(): void
    {
        if (isset($_SESSION['user'])) {
            Flight::redirect('/');
            return;
        }
        Flight::render('auth/login', ['email' => '', 'error' => '']);
    }

    public static function login(): void
    {
        if (!self::hasValidToken()) {
            Flight::halt(403, 'Invalid form token. Reload the login page.');
            return;
        }

        $email = Flight::request()->data->email;
        $password = Flight::request()->data->password;
        if (!is_string($email) || !is_string($password) || trim($email) === '' || $password === '') {
            AuditLog::record('LOGIN_BACKOFFICE_FAILED', null, 'USER', null);
            Flight::response()->status(401);
            Flight::render('auth/login', ['email' => '', 'error' => 'Invalid email or password.']);
            return;
        }

        $auth = new AuthService();
        try {
            $user = $auth->authenticate($email, $password);
        } catch (\DomainException $error) {
            AuditLog::record('LOGIN_BACKOFFICE_FAILED', null, 'USER', null);
            Flight::response()->status(403);
            Flight::render('auth/login', ['email' => $email, 'error' => $error->getMessage()]);
            return;
        }
        if (!$user) {
            AuditLog::record('LOGIN_BACKOFFICE_FAILED', null, 'USER', null);
            Flight::response()->status(401);
            Flight::render('auth/login', ['email' => $email, 'error' => 'Invalid email or password.']);
            return;
        }

        session_regenerate_id(true);
        $_SESSION = [];
        $_SESSION['user'] = $user;
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        Flight::redirect($user['role'] === 'ADMIN' ? '/admin-page' : '/user-page');
    }

    public static function logout(): void
    {
        if (!self::hasValidToken()) {
            Flight::halt(403, 'Invalid form token. Reload the page.');
            return;
        }
        $_SESSION = [];
        session_regenerate_id(true);
        Flight::redirect('/backoffice/login');
    }

    public static function hasValidToken(): bool
    {
        $token = Flight::request()->data->csrf_token;
        return is_string($token) && isset($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }
}
