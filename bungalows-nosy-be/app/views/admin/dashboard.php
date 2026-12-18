<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/css/app.css">
    <title>Dashboard</title>
</head>
<body class="app-page">
    <a class="skip-link" href="#main-content">Aller au contenu</a>
    <div class="app-layout">
        <?php Flight::render('partials/sidebar'); ?>
        <main class="dashboard-page" id="main-content">
            <header class="dashboard-heading">
                <div>
                    <p class="dashboard-eyebrow">PILOTAGE DE L’ACTIVITÉ</p>
                    <h1>Dashboard</h1>
                    <p class="dashboard-intro">Une vue d’ensemble de vos réservations et de votre activité.</p>
                </div>
                <div class="dashboard-date">
                    <span>Journée du</span>
                    <time datetime="<?= htmlspecialchars($stats['jour'], ENT_QUOTES, 'UTF-8') ?>"><?= (new DateTimeImmutable($stats['jour']))->format('d/m/Y') ?></time>
                    <small>heure de Madagascar</small>
                </div>
            </header>
            <div class="dashboard-section-heading">
                <h2>Les chiffres clés</h2>
                <a href="/backoffice/reservations">Voir les réservations <span aria-hidden="true">↗</span></a>
            </div>
            <dl class="dashboard-stats">
                <div class="metric-card">
                    <dt><span class="metric-symbol" aria-hidden="true">↗</span>Total des réservations</dt>
                    <dd><?= number_format($stats['total_reservations'], 0, ',', ' ') ?></dd>
                    <dd class="metric-description">Depuis le début de l’activité</dd>
                </div>
                <div class="metric-card">
                    <dt><span class="metric-symbol" aria-hidden="true">◷</span>Réservations du jour</dt>
                    <dd><?= number_format($stats['reservations_du_jour'], 0, ',', ' ') ?></dd>
                    <dd class="metric-description">Créées aujourd’hui, heure locale</dd>
                </div>
                <div class="metric-card metric-card-revenue">
                    <dt><span class="metric-symbol" aria-hidden="true">Ar</span>Chiffre d’affaires</dt>
                    <dd><?= number_format($stats['chiffre_affaires'], 0, ',', ' ') ?> Ar</dd>
                    <dd class="metric-description">Réservations envoyées, toutes dates</dd>
                </div>
            </dl>
            <section class="dashboard-notes" aria-labelledby="dashboard-notes-title">
                <div class="dashboard-notes-heading">
                    <span class="dashboard-eyebrow">POUR BIEN LIRE CES DONNÉES</span>
                    <h2 id="dashboard-notes-title">Comprendre les indicateurs</h2>
                </div>
                <div>
                    <h3>Quelles réservations sont comptées ?</h3>
                    <p>Le total et les réservations du jour incluent les réservations annulées. La journée suit l’heure de Madagascar.</p>
                </div>
                <div>
                    <h3>Comment est calculé le chiffre d’affaires ?</h3>
                    <p>Nombre de places × tarif actuel du circuit, pour les réservations envoyées uniquement. Les annulations sont exclues ; un changement de tarif modifie aussi ce montant.</p>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
