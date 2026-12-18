<?php
$pageTitle = 'Réinitialiser mon mot de passe';
$activePage = 'login';
require __DIR__ . '/../partials/client-header.php';
require __DIR__ . '/../partials/client-field-errors.php';
?>
<main class="shell auth-page">
    <section class="panel auth-panel">
        <h1>Réinitialiser mon mot de passe</h1>
        <?php if ($valid): ?>
            <form class="client-form" method="post" action="/reinitialiser-mot-de-passe">
                <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="token" value="<?= $escape($token) ?>">
                <label for="new_password">Nouveau mot de passe <small>8 caractères minimum</small></label>
                <input id="new_password" name="new_password" type="password" autocomplete="new-password" minlength="8" maxlength="72" required <?= $invalidField('new_password') ?>>
                <?php $fieldError('new_password'); ?>
                <label for="confirm_password">Confirmer le nouveau mot de passe</label>
                <input id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" minlength="8" maxlength="72" required <?= $invalidField('confirm_password') ?>>
                <?php $fieldError('confirm_password'); ?>
                <button class="button button-primary" type="submit">Réinitialiser mon mot de passe</button>
            </form>
        <?php else: ?>
            <p class="form-error" role="alert">Ce lien est invalide, a expiré ou a déjà été utilisé.</p>
            <a href="/mot-de-passe-oublie">Demander un nouveau lien</a>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
