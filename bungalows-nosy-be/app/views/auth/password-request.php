<?php
$pageTitle = 'Mot de passe oublié';
$activePage = 'login';
require __DIR__ . '/../partials/client-header.php';
require __DIR__ . '/../partials/client-field-errors.php';
?>
<main class="shell auth-page">
    <section class="panel auth-panel">
        <h1>Mot de passe oublié</h1>
        <?php if (isset($errors['form'])): ?>
            <p class="form-error" role="alert"><?= $escape($errors['form']) ?></p>
        <?php endif; ?>
        <form class="client-form" method="post" action="/mot-de-passe-oublie">
            <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_token']) ?>">
            <label for="mail">Adresse e-mail du compte</label>
            <input id="mail" name="mail" type="email" autocomplete="email" maxlength="254" required value="<?= $escape($mail) ?>" <?= $invalidField('mail') ?>>
            <?php $fieldError('mail'); ?>
            <button class="button button-primary" type="submit">Demander un changement de mot de passe</button>
        </form>
        <p class="auth-link"><a href="/login">Retour à la connexion</a></p>
    </section>
</main>
</body>
</html>
