<?php
$pageTitle = 'Mes réservations';
$activePage = 'reservations';
require __DIR__ . '/../partials/client-header.php';
?>
<main class="shell content-page">
    <h1>Mes réservations</h1>
    <?php if ($confirmed): ?>
        <p class="success-message" role="status">Votre réservation est confirmée.</p>
    <?php endif; ?>
    <?php if (!$reservations): ?>
        <div class="empty-state">
            <p>Vous n’avez pas encore de réservation.</p>
            <a class="button button-primary" href="/client/departs">Voir les départs <span aria-hidden="true">→</span></a>
        </div>
    <?php else: ?>
        <ul class="departure-grid">
            <?php foreach ($reservations as $reservation): ?>
                <li>
                    <a class="departure-card" href="/client/departs/<?= $escape($reservation['id_depart']) ?>">
                        <div class="card-top">
                            <span class="category"><?= $escape($reservation['categorie']) ?></span>
                            <span class="card-arrow" aria-hidden="true">↗</span>
                        </div>
                        <h2><?= $escape($reservation['circuit']) ?></h2>
                        <p>Statut : <?= $reservation['statut'] === 'annule' ? 'Annulée' : 'Envoyée' ?></p>
                        <p>Départ le <?= $escape($date($reservation['depart'])) ?>
                            <small class="reservation-date">Réservée le <?= $escape($date($reservation['dateReservation'])) ?></small>
                        </p>
                        <div class="card-bottom">
                            <span>Réservation n° <?= $escape($reservation['id']) ?></span>
                            <strong><?= $escape($reservation['nombre_places']) ?> <?= $reservation['nombre_places'] > 1 ? 'places' : 'place' ?></strong>
                        </div>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</main>
</body>
</html>
