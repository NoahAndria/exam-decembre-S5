<?php
$pageTitle = 'Demande de réinitialisation de mot de passe envoyé';
$activePage = 'login';
require __DIR__ . '/../partials/client-header.php';
?>
<main class="shell auth-page">
    <section class="panel auth-panel">
        <h1>Demande de réinitialisation de mot de passe envoyé</h1>
        <p>Nous avons envoyé le mail à l’email que vous avez fourni, avec un lien pour réinitialiser votre mot de passe. Veuillez vérifier votre boite de réception et suivez les instructions du mail.</p>
        <p class="auth-link">En local, ouvrez le message simulé dans le dossier <code>inbox-simulation</code>.</p>
        <p class="auth-link"><a href="/login">Retour à la connexion</a></p>
    </section>
</main>
</body>
</html>
