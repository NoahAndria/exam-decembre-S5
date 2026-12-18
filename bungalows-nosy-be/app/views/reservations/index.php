<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/css/app.css">
    <title>Réservations</title>
</head>
<body class="app-page">
    <div class="app-layout">
        <?php Flight::render('partials/sidebar'); ?>
        <main>
            <h1>Réservations</h1>
            <?php if (!$reservations): ?>
                <p class="empty-state">Aucune réservation pour le moment.</p>
            <?php else: ?>
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr><th scope="col">N°</th><th scope="col">Client</th><th scope="col">Téléphone</th><th scope="col">Circuit</th><th scope="col">Véhicule</th><th scope="col">Départ (Madagascar)</th><th scope="col">Places</th><th scope="col">Date de réservation</th><th scope="col">Statut</th><th scope="col">Action</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reservations as $reservation): ?>
                                <tr>
                                    <td><?= htmlspecialchars($reservation['id'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($reservation['nom'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($reservation['tel'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($reservation['circuit'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($reservation['immatriculation'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($reservation['depart'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($reservation['nombre_places'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($reservation['dateReservation'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= $reservation['statut'] === 'annule' ? 'Annulée' : 'Envoyée' ?></td>
                                    <td>
                                        <?php if ($reservation['statut'] === 'envoye'): ?>
                                            <form method="post" action="/backoffice/reservations/<?= htmlspecialchars($reservation['id'], ENT_QUOTES, 'UTF-8') ?>/annuler">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                                                <button type="submit" class="button-danger" aria-label="Annuler la réservation n° <?= htmlspecialchars($reservation['id'], ENT_QUOTES, 'UTF-8') ?>">Annuler</button>
                                            </form>
                                        <?php endif; ?>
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
