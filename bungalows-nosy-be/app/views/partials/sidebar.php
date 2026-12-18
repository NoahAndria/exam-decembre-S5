<?php
$backofficeUser = $_SESSION['user'];
$currentPath = parse_url(Flight::request()->url, PHP_URL_PATH) ?? '/';
$currentPath = preg_replace('~/[1-9][0-9]*(?:/edit)?$~', '', $currentPath);
if (in_array($currentPath, ['/admin-page', '/user-page'], true)) {
    $currentPath = '/';
}
$navigation = [];
if ($backofficeUser['role'] === 'ADMIN') {
    $navigation['Administration'] = [
        '/backoffice/dashboard' => 'Dashboard', '/admin/users' => 'Users',
        '/admin/journal' => 'Journal d’audit',
    ];
}
$navigation['Exploitation'] = [
    '/backoffice/reservations' => 'Réservations', '/backoffice/clients' => 'Clients',
    '/backoffice/circuits' => 'Circuits', '/backoffice/vehicules' => 'Véhicules',
];
$navigation['Créer'] = ['/backoffice/circuits/create' => 'Créer un circuit', '/backoffice/vehicules/create' => 'Créer un véhicule'];
$navigation['Espace personnel'] = ['/' => 'My account', '/tasks' => 'Tasks'];
?>
<aside class="sidebar">
    <a class="sidebar-brand" href="/">
        <span class="sidebar-mark" aria-hidden="true">↗</span>
        <span>Transport<small>BACKOFFICE</small></span>
    </a>
    <nav aria-label="Main navigation">
        <?php foreach ($navigation as $heading => $links): ?>
            <div class="sidebar-group">
                <p class="sidebar-label"><?= htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') ?></p>
                <?php foreach ($links as $href => $label): ?>
                    <a href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>"<?= $currentPath === $href ? ' aria-current="page"' : '' ?>><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></a>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </nav>
    <div class="sidebar-footer">
        <div class="sidebar-account">
            <span class="sidebar-account-dot" aria-hidden="true"></span>
            <div>
                <strong><?= $backofficeUser['role'] === 'ADMIN' ? 'Administrateur' : 'Utilisateur' ?></strong>
                <span title="<?= htmlspecialchars($backofficeUser['email'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($backofficeUser['email'], ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        </div>
        <form method="post" action="/logout">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit">Se déconnecter <span aria-hidden="true">↗</span></button>
        </form>
    </div>
</aside>
