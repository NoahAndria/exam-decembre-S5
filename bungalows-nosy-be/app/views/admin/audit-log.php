<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/css/app.css">
    <title>Journal d’audit</title>
</head>
<body class="app-page">
    <div class="app-layout">
        <?php Flight::render('partials/sidebar'); ?>
        <main>
            <h1>Journal d’audit</h1>
            <form method="get" action="/admin/journal" role="search" aria-label="Filtrer le journal d’audit">
                <label for="action-code">Type d’action</label>
                <select id="action-code" name="action_code">
                    <option value="">Toutes les actions</option>
                    <?php foreach ($actions as $action): ?>
                        <option value="<?= htmlspecialchars($action, ENT_QUOTES, 'UTF-8') ?>" <?= $filters['action_code'] === $action ? 'selected' : '' ?>><?= htmlspecialchars($action, ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
                <label for="date-debut">Du (UTC, inclus)</label>
                <input id="date-debut" type="date" name="date_debut" value="<?= htmlspecialchars($filters['date_debut'], ENT_QUOTES, 'UTF-8') ?>">
                <label for="date-fin">Au (UTC, inclus)</label>
                <input id="date-fin" type="date" name="date_fin" value="<?= htmlspecialchars($filters['date_fin'], ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit">Filtrer</button>
                <a href="/admin/journal">Réinitialiser</a>
            </form>
            <?php if (!$entries): ?>
                <p class="empty-state" role="status"><?= array_filter($filters) ? 'Aucune entrée ne correspond à ces filtres.' : 'Aucune entrée pour le moment.' ?></p>
            <?php else: ?>
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr><th scope="col">Action</th><th scope="col">Acteur (ID)</th><th scope="col">Type de cible</th><th scope="col">Cible (ID)</th><th scope="col">Date (UTC)</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($entries as $entry): ?>
                                <tr>
                                    <td><?= htmlspecialchars($entry['action_code'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($entry['acteur_id'] ?? 'NULL', ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($entry['cible_type'] ?? 'NULL', ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($entry['cible_id'] ?? 'NULL', ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($entry['date_action'], ENT_QUOTES, 'UTF-8') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
            <?php if ($pages > 1): ?>
                <nav class="pagination" aria-label="Pages du journal d’audit">
                    <?php if ($page > 1): ?>
                        <a href="<?= htmlspecialchars('/admin/journal?' . http_build_query($filters + ['page' => $page - 1]), ENT_QUOTES, 'UTF-8') ?>" rel="prev">Précédent</a>
                    <?php endif; ?>
                    <span>Page <?= $page ?> sur <?= $pages ?></span>
                    <?php if ($page < $pages): ?>
                        <a href="<?= htmlspecialchars('/admin/journal?' . http_build_query($filters + ['page' => $page + 1]), ENT_QUOTES, 'UTF-8') ?>" rel="next">Suivant</a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
