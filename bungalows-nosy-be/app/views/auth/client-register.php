<?php
$pageTitle = 'Créer un compte';
$activePage = 'register';
require __DIR__ . '/../partials/client-header.php';
require __DIR__ . '/../partials/client-field-errors.php';
?>
<main class="shell auth-page">
    <section class="panel auth-panel">
        <h1>Créer un compte</h1>
        <form class="client-form" method="post" action="/inscription">
            <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_token']) ?>">
            <label for="name">Nom</label>
            <input id="name" name="name" type="text" autocomplete="name" maxlength="100" required value="<?= $escape($name) ?>" <?= $invalidField('name') ?>>
            <?php $fieldError('name'); ?>
            <label for="mail">Adresse e-mail</label>
            <input id="mail" name="mail" type="email" autocomplete="username" maxlength="254" required value="<?= $escape($mail) ?>" <?= $invalidField('mail') ?>>
            <?php $fieldError('mail'); ?>
            <label for="tel">Numéro de téléphone</label>
            <input id="tel" name="tel" type="tel" autocomplete="tel" maxlength="40" pattern="\+?[0-9 .\(\)\-]{7,40}" required value="<?= $escape($tel) ?>" <?= $invalidField('tel') ?>>
            <?php $fieldError('tel'); ?>
            <label for="password">Mot de passe <small>8 caractères minimum</small></label>
            <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" maxlength="72" required <?= $invalidField('password') ?>>
            <?php $fieldError('password'); ?>
            <button class="button button-primary" type="submit">Créer mon compte <span aria-hidden="true">→</span></button>
        </form>
        <p class="auth-link">Déjà un compte ? <a href="/login">Se connecter</a></p>
    </section>
</main>
</body>
</html>
