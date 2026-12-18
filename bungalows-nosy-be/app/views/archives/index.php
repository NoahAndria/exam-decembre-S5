<?php
$escape = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$types = ['taches' => 'Tâche', 'circuits' => 'Circuit', 'vehicules' => 'Véhicule'];
$localZone = new DateTimeZone('Indian/Antananarivo');
$utc = new DateTimeZone('UTC');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/css/app.css">
    <title>Récemment supprimés</title>
</head>
<body class="app-page">
    <div class="app-layout">
        <?php Flight::render('partials/sidebar'); ?>
        <main>
            <h1>Récemment supprimés</h1>
            <?php if ($restored): ?>
                <p role="status">L’élément a été restauré.</p>
            <?php endif; ?>
            <?php if (!$entries): ?>
                <p class="empty-state">Aucun élément supprimé.</p>
            <?php else: ?>
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr><th scope="col">Type</th><th scope="col">Élément</th><th scope="col">Date de suppression</th><th scope="col">Action</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($entries as $entry): ?>
                                <?php $date = new DateTimeImmutable($entry['deleted_at'], $utc); ?>
                                <tr>
                                    <td><?= $escape($types[$entry['type']]) ?></td>
                                    <td><?= $escape($entry['label']) ?></td>
                                    <td><time datetime="<?= $escape($date->format(DATE_ATOM)) ?>"><?= $escape($date->setTimezone($localZone)->format('d/m/Y H:i')) ?></time></td>
                                    <td>
                                        <form method="post" action="/backoffice/suppressions/<?= $escape($entry['type']) ?>/<?= $escape($entry['id']) ?>/restaurer">
                                            <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_token']) ?>">
                                            <button class="button-success" type="submit" aria-label="Restaurer <?= $escape($entry['label']) ?>">Restaurer</button>
                                        </form>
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
