<?php
$pageTitle = 'Changer de mot de passe';
$activePage = 'profile';
require __DIR__ . '/../partials/client-header.php';
require __DIR__ . '/../partials/client-field-errors.php';
?>
<main class="shell auth-page">
    <section class="panel auth-panel">
        <a class="back-link" href="/client/profil">← Mon profil</a>
        <h1>Changer de mot de passe</h1>
        <form class="client-form" method="post" action="/client/profil/mot-de-passe">
            <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_token']) ?>">
            <label for="current_password">Mot de passe actuel</label>
            <input id="current_password" name="current_password" type="password" autocomplete="current-password" required <?= $invalidField('current_password') ?>>
            <?php $fieldError('current_password'); ?>
            <label for="new_password">Nouveau mot de passe <small>8 caractères minimum</small></label>
            <input id="new_password" name="new_password" type="password" autocomplete="new-password" minlength="8" maxlength="72" required <?= $invalidField('new_password') ?>>
            <?php $fieldError('new_password'); ?>
            <label for="confirm_password">Confirmer le nouveau mot de passe</label>
            <input id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" minlength="8" maxlength="72" required <?= $invalidField('confirm_password') ?>>
            <?php $fieldError('confirm_password'); ?>
            <button class="button button-primary" type="submit">Changer de mot de passe</button>
        </form>
    </section>
</main>
</body>
</html>
