<?php
$pageTitle = 'Connexion client';
$activePage = 'login';
require __DIR__ . '/../partials/client-header.php';
require __DIR__ . '/../partials/client-field-errors.php';
?>
<main class="shell auth-page">
    <section class="panel auth-panel">
        <h1>Connexion client</h1>
        <?php if (!empty($passwordReset)): ?>
            <p class="success-message" role="status">Votre mot de passe a été réinitialisé. Vous pouvez vous connecter.</p>
        <?php endif; ?>
        <form class="client-form" method="post" action="/login">
            <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_token']) ?>">
            <label for="mail">Adresse e-mail</label>
            <input id="mail" name="mail" type="email" autocomplete="username" maxlength="254" required value="<?= $escape($mail) ?>" <?= $invalidField('mail') ?>>
            <?php $fieldError('mail'); ?>
            <label for="password">Mot de passe</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required <?= $invalidField('password') ?>>
            <?php $fieldError('password'); ?>
            <button class="button button-primary" type="submit">Se connecter <span aria-hidden="true">→</span></button>
        </form>
        <p class="auth-link"><a href="/mot-de-passe-oublie">Mot de passe oublié</a></p>
        <p class="auth-link">Première visite ? <a href="/inscription">Créer un compte</a></p>
    </section>
    <a class="backoffice-link" href="/backoffice/login">Accès au back-office</a>
</main>
</body>
</html>
