<?php
Tracy\Debugger::$showBar = false;
$escape = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$price = static fn ($value): string => number_format($value, 0, ',', "\u{202F}") . ' Ar';
$date = static function (string $value): string {
    $date = new DateTimeImmutable($value, new DateTimeZone('Indian/Antananarivo'));
    return $date->format('d/m/Y') . ' à ' . $date->format('H\hi');
};
$availability = static function (array $depart): string {
    if (!$depart['a_venir']) {
        return 'Départ passé';
    }
    if ($depart['archive'] || !$depart['disponible'] || $depart['nombre_places'] === null) {
        return 'Réservation indisponible';
    }
    $places = (int) $depart['places_restantes'];
    return $places === 0 ? 'Complet' : ($places === 1 ? '1 place libre' : $places . ' places libres');
};
$connected = isset($_SESSION['client']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $escape($pageTitle) ?> · Transport</title>
    <link rel="stylesheet" href="/css/transport.css">
</head>
<body>
<header class="site-header">
    <div class="shell site-header-inner">
        <a class="brand" href="<?= $connected ? '/client/departs' : '/' ?>">
            <span class="brand-mark" aria-hidden="true">↗</span> Transport
        </a>
        <?php if ($connected): ?>
            <nav class="site-nav" aria-label="Espace client">
                <a href="/client/departs" <?= $activePage === 'departs' ? 'aria-current="page"' : '' ?>>Départs</a>
                <a href="/client/reservations" <?= $activePage === 'reservations' ? 'aria-current="page"' : '' ?>>Mes réservations</a>
                <a href="/client/profil" <?= $activePage === 'profile' ? 'aria-current="page"' : '' ?>>Profil</a>
            </nav>
            <form class="logout-form" method="post" action="/client/logout">
                <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_token']) ?>">
                <button class="text-button" type="submit">Se déconnecter</button>
            </form>
        <?php else: ?>
            <nav class="site-nav guest-nav" aria-label="Compte client">
                <a href="/login" <?= $activePage === 'login' ? 'aria-current="page"' : '' ?>>Se connecter</a>
                <a class="button button-outline" href="/inscription" <?= $activePage === 'register' ? 'aria-current="page"' : '' ?>>Créer un compte</a>
            </nav>
        <?php endif; ?>
    </div>
</header>
