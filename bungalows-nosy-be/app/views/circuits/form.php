<?php $editing = $id !== null; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/css/app.css">
    <title><?= $editing ? 'Modifier un circuit' : 'Créer un circuit' ?></title>
</head>
<body class="app-page">
    <div class="app-layout">
        <?php Flight::render('partials/sidebar'); ?>
        <main>
            <h1><?= $editing ? 'Modifier un circuit' : 'Créer un circuit' ?></h1>
            <?php if ($error !== ''): ?>
                <p class="error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <form method="post" action="<?= $editing ? '/backoffice/circuits/' . htmlspecialchars($id, ENT_QUOTES, 'UTF-8') . '/edit' : '/backoffice/circuits/create' ?>">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                <label for="label">Libellé</label>
                <input id="label" name="label" type="text" required maxlength="200" value="<?= htmlspecialchars($circuit['label'], ENT_QUOTES, 'UTF-8') ?>">
                <label for="duration">Durée estimée (minutes)</label>
                <input id="duration" name="duree_estimee_minutes" type="number" min="1" step="1" required value="<?= htmlspecialchars($circuit['duree_estimee_minutes'], ENT_QUOTES, 'UTF-8') ?>">
                <label for="price">Prix (Ar)</label>
                <input id="price" name="prix_ar" type="number" min="0" step="1" required value="<?= htmlspecialchars($circuit['prix_ar'], ENT_QUOTES, 'UTF-8') ?>">
                <div class="actions">
                    <button type="submit" class="button-success"><?= $editing ? 'Enregistrer' : 'Créer' ?></button>
                    <a class="button button-danger" href="/backoffice/circuits">Annuler</a>
                </div>
            </form>
        </main>
    </div>
</body>
</html>
