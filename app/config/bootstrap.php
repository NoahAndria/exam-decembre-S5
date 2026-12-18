<?php

require __DIR__ . '/../../vendor/autoload.php';

if (!file_exists(__DIR__ . '/config.php')) {
    Flight::halt(500, 'Copy app/config/config_sample.php to app/config/config.php first.');
}

$app = Flight::app();
$config = require __DIR__ . '/config.php';
require __DIR__ . '/services.php';

if (PHP_SAPI !== 'cli') {
    session_start([
        'use_strict_mode' => true,
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
}

if (isset($_SESSION['user'])) {
    $user = app\models\User::findActiveById($_SESSION['user']['id']);
    if ($user) {
        $_SESSION['user'] = $user;
    } else {
        $_SESSION = [];
        session_regenerate_id(true);
    }
}
if (isset($_SESSION['client'])) {
    $client = app\models\Client::findById($_SESSION['client']['id']);
    if ($client) {
        $_SESSION['client'] = $client;
    } else {
        $_SESSION = [];
        session_regenerate_id(true);
    }
}
$_SESSION['csrf_token'] = $_SESSION['csrf_token'] ?? bin2hex(random_bytes(32));

$router = $app->router();
require __DIR__ . '/routes.php';
require __DIR__ . '/../api/routes.php';

$app->start();
