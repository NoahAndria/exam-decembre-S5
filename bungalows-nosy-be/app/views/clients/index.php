<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/css/app.css">
    <title>Clients</title>
</head>
<body class="app-page">
    <div class="app-layout">
        <?php Flight::render('partials/sidebar'); ?>
        <main>
            <h1>Clients</h1>
            <?php if (!$clients): ?>
                <p class="empty-state">Aucun client pour le moment.</p>
            <?php else: ?>
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr><th scope="col">Nom</th><th scope="col">Téléphone</th><th scope="col">Adresse e-mail</th><th scope="col">Action</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($clients as $client): ?>
                                <tr>
                                    <td><?= htmlspecialchars($client['nom'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($client['tel'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($client['mail'] ?? 'À renseigner', ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><a class="button button-success" href="/backoffice/clients/<?= htmlspecialchars($client['id'], ENT_QUOTES, 'UTF-8') ?>/edit" aria-label="Modifier <?= htmlspecialchars($client['nom'], ENT_QUOTES, 'UTF-8') ?>">Modifier</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
