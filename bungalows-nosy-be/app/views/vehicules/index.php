<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/css/app.css">
    <script nonce="<?= htmlspecialchars(Flight::get('csp_nonce'), ENT_QUOTES, 'UTF-8') ?>" src="/js/tasks.js" defer></script>
    <title>Véhicules</title>
</head>
<body class="app-page">
    <div class="app-layout">
        <?php Flight::render('partials/sidebar'); ?>
        <main>
            <h1>Véhicules</h1>
            <p><a class="button button-success" href="/backoffice/vehicules/create">Créer un véhicule</a></p>
            <?php if (!$vehicules): ?>
                <p class="empty-state">Aucun véhicule pour le moment.</p>
            <?php else: ?>
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr><th scope="col">Immatriculation</th><th scope="col">Marque</th><th scope="col">Catégorie</th><th scope="col">Places</th><th scope="col">Wi-Fi</th><th scope="col">Disponible</th><th scope="col">Action</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($vehicules as $vehicule): ?>
                                <tr>
                                    <td><?= htmlspecialchars($vehicule['immatriculation'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($vehicule['marque'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($vehicule['categorie'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= $vehicule['nombre_places'] ?? 'À renseigner' ?></td>
                                    <td><?= $vehicule['wifi'] ? 'Oui' : 'Non' ?></td>
                                    <td><?= $vehicule['disponible'] ? 'Oui' : 'Non' ?></td>
                                    <td>
                                        <div class="actions">
                                            <a class="button button-success" href="/backoffice/vehicules/<?= htmlspecialchars($vehicule['id'], ENT_QUOTES, 'UTF-8') ?>/edit" aria-label="Modifier <?= htmlspecialchars($vehicule['immatriculation'], ENT_QUOTES, 'UTF-8') ?>">Modifier</a>
                                            <?php Flight::render('archives/delete', ['type' => 'vehicules', 'id' => $vehicule['id'], 'label' => $vehicule['immatriculation']]); ?>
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
