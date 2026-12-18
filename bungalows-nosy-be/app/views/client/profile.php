<?php
$pageTitle = 'Mon profil';
$activePage = 'profile';
require __DIR__ . '/../partials/client-header.php';
require __DIR__ . '/../partials/client-field-errors.php';
?>
<main class="shell auth-page">
    <section class="panel auth-panel">
        <h1>Mon profil</h1>
        <?php if ($client['mail'] !== null): ?>
            <p>Adresse e-mail <strong><?= $escape($client['mail']) ?></strong></p>
        <?php endif; ?>
        <?php if ($notice !== ''): ?>
            <p class="success-message" role="status"><?= $escape($notice) ?></p>
        <?php endif; ?>
        <form class="client-form" method="post" action="/client/profil">
            <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_token']) ?>">
            <label for="nom">Nom</label>
            <input id="nom" name="nom" type="text" autocomplete="name" maxlength="200" required value="<?= $escape($client['nom']) ?>" <?= $invalidField('nom') ?>>
            <?php $fieldError('nom'); ?>
            <label for="tel">Numéro de téléphone</label>
            <input id="tel" name="tel" type="tel" autocomplete="tel" maxlength="40" pattern="\+?[0-9 .\(\)\-]*[0-9][0-9 .\(\)\-]*" required value="<?= $escape($client['tel']) ?>" <?= $invalidField('tel') ?>>
            <?php $fieldError('tel'); ?>
            <button class="button button-primary" type="submit">Sauvegarder</button>
        </form>
        <p class="auth-link"><a href="/client/profil/mot-de-passe">Changer de mot de passe</a></p>
    </section>
</main>
</body>
</html>
