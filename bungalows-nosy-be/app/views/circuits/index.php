<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/css/app.css">
    <script nonce="<?= htmlspecialchars(Flight::get('csp_nonce'), ENT_QUOTES, 'UTF-8') ?>" src="/js/tasks.js" defer></script>
    <title>Circuits</title>
</head>
<body class="app-page">
    <div class="app-layout">
        <?php Flight::render('partials/sidebar'); ?>
        <main>
            <h1>Circuits</h1>
            <p><a class="button button-success" href="/backoffice/circuits/create">Créer un circuit</a></p>
            <?php if (!$circuits): ?>
                <p class="empty-state">Aucun circuit pour le moment.</p>
            <?php else: ?>
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr><th scope="col">Libellé</th><th scope="col">Durée estimée (minutes)</th><th scope="col">Prix (Ar)</th><th scope="col">Action</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($circuits as $circuit): ?>
                                <tr>
                                    <td><?= htmlspecialchars($circuit['label'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($circuit['duree_estimee_minutes'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($circuit['prix_ar'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td>
                                        <div class="actions">
                                            <a class="button button-success" href="/backoffice/circuits/<?= htmlspecialchars($circuit['id'], ENT_QUOTES, 'UTF-8') ?>/edit" aria-label="Modifier <?= htmlspecialchars($circuit['label'], ENT_QUOTES, 'UTF-8') ?>">Modifier</a>
                                            <?php Flight::render('archives/delete', ['type' => 'circuits', 'id' => $circuit['id'], 'label' => $circuit['label']]); ?>
                                        </div>
                                    </td>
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
