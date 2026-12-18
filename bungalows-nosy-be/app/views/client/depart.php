<?php
$pageTitle = $depart['circuit'];
$activePage = 'departs';
require __DIR__ . '/../partials/client-header.php';
require __DIR__ . '/../partials/client-field-errors.php';
$departureUrl = '/client/departs/' . $escape($depart['id']);
$duration = (int) $depart['duree_estimee_minutes'];
$hours = intdiv($duration, 60);
$minutes = $duration % 60;
$durationText = $hours ? $hours . ' h' . ($minutes ? ' ' . $minutes . ' min' : '') : $minutes . ' min';
?>
<main class="shell content-page">
    <a class="back-link" href="/client/departs">← Tous les départs</a>
    <h1><?= $escape($depart['circuit']) ?></h1>
    <div class="detail-grid">
        <section class="panel" aria-labelledby="departure-details">
            <h2 id="departure-details">Détails du départ</h2>
            <dl class="detail-list">
                <div><dt>Date et heure à Madagascar</dt><dd><?= $escape($date($depart['depart'])) ?></dd></div>
                <div><dt>Durée estimée</dt><dd><?= $escape($durationText) ?></dd></div>
                <div><dt>Véhicule</dt><dd><?= $escape($depart['marque']) ?> · <?= $escape($depart['immatriculation']) ?></dd></div>
                <div><dt>Catégorie</dt><dd><?= $escape($depart['categorie']) ?></dd></div>
                <div><dt>Wi-Fi</dt><dd><?= $depart['wifi'] ? 'Disponible' : 'Indisponible' ?></dd></div>
            </dl>
        </section>
        <section class="panel booking-panel" aria-labelledby="booking-title">
            <h2 id="booking-title">Réserver</h2>
            <p class="ticket-price"><strong><?= $escape($price($depart['prix_ar'])) ?></strong> par place</p>
            <p class="booking-availability"><?= $escape($availability($depart)) ?></p>
            <?php if (isset($errors['form'])): ?>
                <p class="form-error" role="alert"><?= $escape($errors['form']) ?></p>
            <?php endif; ?>
            <?php if ($canBook): ?>
                <form class="client-form" id="booking-preview" method="get" action="<?= $departureUrl ?>">
                    <label for="places">Nombre de places</label>
                    <input id="places" name="places" type="number" min="1" max="<?= $remaining ?>" step="1" value="<?= $places ?>" required <?= $invalidField('places') ?>>
                    <?php $fieldError('places'); ?>
                    <button class="button button-primary" type="submit">Réserver <span aria-hidden="true">→</span></button>
                </form>
            <?php endif; ?>
        </section>
    </div>
    <?php if ($canBook): ?>
        <dialog class="booking-dialog" id="booking-dialog" aria-labelledby="confirmation-title" <?= $showConfirmation ? 'open' : '' ?>>
            <h2 id="confirmation-title">Confirmer la réservation</h2>
            <p><strong><?= $escape($depart['circuit']) ?></strong><br><?= $escape($date($depart['depart'])) ?></p>
            <dl class="detail-list confirmation-list">
                <div><dt>Nombre de places</dt><dd id="confirmation-places"><?= $showConfirmation ? $places : '' ?></dd></div>
                <div><dt>Total</dt><dd id="confirmation-total" data-unit-price="<?= $escape($depart['prix_ar']) ?>"><?= $showConfirmation ? $escape($price($places * $depart['prix_ar'])) : '' ?></dd></div>
            </dl>
            <form id="booking-confirmation" method="post" action="<?= $departureUrl ?>/reserver">
                <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="confirmation_token" value="<?= $escape(bin2hex(random_bytes(16))) ?>">
                <input id="confirmed-places" type="hidden" name="places" value="<?= $showConfirmation ? $places : '' ?>">
                <div class="dialog-actions">
                    <a class="button button-outline" id="booking-cancel" href="<?= $departureUrl ?>">Annuler</a>
                    <button class="button button-primary" type="submit">Confirmer</button>
                </div>
            </form>
        </dialog>
        <script nonce="<?= $escape(Flight::get('csp_nonce')) ?>" src="/js/booking.js" defer></script>
    <?php endif; ?>
</main>
</body>
</html>
