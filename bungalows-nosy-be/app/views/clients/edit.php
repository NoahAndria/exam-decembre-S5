<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/css/app.css">
    <title>Modifier un client</title>
</head>
<body class="app-page">
    <div class="app-layout">
        <?php Flight::render('partials/sidebar'); ?>
        <main>
            <h1>Modifier un client</h1>
            <?php if ($error !== ''): ?>
                <p class="error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <form method="post" action="/backoffice/clients/<?= htmlspecialchars($client['id'], ENT_QUOTES, 'UTF-8') ?>/edit">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                <label for="name">Nom</label>
                <input id="name" name="nom" type="text" required maxlength="200" value="<?= htmlspecialchars($client['nom'], ENT_QUOTES, 'UTF-8') ?>">
                <label for="tel">Téléphone</label>
                <input id="tel" name="tel" type="tel" required maxlength="30" value="<?= htmlspecialchars($client['tel'], ENT_QUOTES, 'UTF-8') ?>">
                <?php if ($canSetMail): ?>
                    <label for="mail">Adresse e-mail de connexion</label>
                    <input id="mail" name="mail" type="email" maxlength="254" value="<?= htmlspecialchars($mail, ENT_QUOTES, 'UTF-8') ?>">
                <?php endif; ?>
                <div class="actions">
                    <button type="submit" class="button-success">Enregistrer</button>
                    <a class="button button-danger" href="/backoffice/clients">Annuler</a>
                </div>
            </form>
        </main>
    </div>
</body>
</html>
