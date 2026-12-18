<?php $editing = $id !== null; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/css/app.css">
    <title><?= $editing ? 'Modifier un véhicule' : 'Créer un véhicule' ?></title>
</head>
<body class="app-page">
    <div class="app-layout">
        <?php Flight::render('partials/sidebar'); ?>
        <main>
            <h1><?= $editing ? 'Modifier un véhicule' : 'Créer un véhicule' ?></h1>
            <?php if ($error !== ''): ?>
                <p class="error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <form method="post" action="<?= $editing ? '/backoffice/vehicules/' . htmlspecialchars($id, ENT_QUOTES, 'UTF-8') . '/edit' : '/backoffice/vehicules/create' ?>">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                <label for="plate">Immatriculation</label>
                <input id="plate" name="immatriculation" type="text" required maxlength="200" value="<?= htmlspecialchars($vehicule['immatriculation'], ENT_QUOTES, 'UTF-8') ?>">
                <label for="marque">Marque</label>
                <select id="marque" name="id_marque" required>
                    <option value="">Choisir une marque</option>
                    <?php foreach ($marques as $marque): ?>
                        <option value="<?= htmlspecialchars($marque['id'], ENT_QUOTES, 'UTF-8') ?>" <?= $vehicule['id_marque'] == $marque['id'] ? 'selected' : '' ?>><?= htmlspecialchars($marque['libelle'], ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
                <label for="category">Catégorie</label>
                <select id="category" name="id_categorie" required>
                    <option value="">Choisir une catégorie</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= htmlspecialchars($category['id'], ENT_QUOTES, 'UTF-8') ?>" <?= $vehicule['id_categorie'] == $category['id'] ? 'selected' : '' ?>><?= htmlspecialchars($category['label'], ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
                <label for="places">Nombre de places</label>
                <input id="places" name="nombre_places" type="number" min="1" step="1" required value="<?= htmlspecialchars($vehicule['nombre_places'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                <label for="wifi">Wi-Fi</label>
                <select id="wifi" name="wifi" required>
                    <option value="0" <?= $vehicule['wifi'] == '0' ? 'selected' : '' ?>>Non</option>
                    <option value="1" <?= $vehicule['wifi'] == '1' ? 'selected' : '' ?>>Oui</option>
                </select>
                <label for="available">Disponible</label>
                <select id="available" name="disponible" required>
                    <option value="0" <?= $vehicule['disponible'] == '0' ? 'selected' : '' ?>>Non</option>
                    <option value="1" <?= $vehicule['disponible'] == '1' ? 'selected' : '' ?>>Oui</option>
                </select>
                <div class="actions">
                    <button type="submit" class="button-success"><?= $editing ? 'Enregistrer' : 'Créer' ?></button>
                    <a class="button button-danger" href="/backoffice/vehicules">Annuler</a>
                </div>
            </form>
        </main>
    </div>
</body>
</html>
