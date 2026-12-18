<?php

use flight\debug\tracy\TracyExtensionLoader;
use flight\database\SimplePdo;
use Tracy\Debugger;

Debugger::enable(null, PROJECT_ROOT . '/app/log');
Debugger::$strictMode = true;
if (Debugger::$showBar && PHP_SAPI !== 'cli' && class_exists(TracyExtensionLoader::class)) {
    new TracyExtensionLoader($app);
}

$app->register('db', SimplePdo::class, [
    'sqlite:' . $config['database']['path'],
    null,
    null,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::SQLITE_ATTR_OPEN_FLAGS => PDO::SQLITE_OPEN_READWRITE,
    ],
], function (PDO $db) {
    $db->exec('PRAGMA foreign_keys = ON');
});
