<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/css/app.css">
    <title><?= htmlspecialchars($task['title'], ENT_QUOTES, 'UTF-8') ?></title>
    <script src="/js/tasks.js" nonce="<?= htmlspecialchars(Flight::get('csp_nonce'), ENT_QUOTES, 'UTF-8') ?>" defer></script>
</head>
<body class="app-page">
    <div class="app-layout">
        <?php Flight::render('partials/sidebar'); ?>
        <main class="task-page">
            <a href="/tasks">All tasks</a>
            <h1><?= htmlspecialchars($task['title'], ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="status"><?= $task['done'] ? 'Done' : 'In progress' ?></p>
            <div class="actions">
                <button type="button" data-open-dialog="add-subtask">Add new subtask</button>
                <a href="/tasks/<?= htmlspecialchars($task['id'], ENT_QUOTES, 'UTF-8') ?>/edit?page=<?= $page ?>">Edit</a>
                <button type="button" class="button-danger" data-open-dialog="delete-task-<?= htmlspecialchars($task['id'], ENT_QUOTES, 'UTF-8') ?>">Delete</button>
            </div>
            <?php Flight::render('tasks/delete', ['task' => $task]); ?>
            <?php if ($details): ?>
                <ul class="subtask-list" role="list">
                    <?php foreach ($details as $detail): ?>
                        <li>
                            <form class="subtask" method="post" action="/tasks/<?= htmlspecialchars($task['id'], ENT_QUOTES, 'UTF-8') ?>/details/<?= htmlspecialchars($detail['id'], ENT_QUOTES, 'UTF-8') ?>/complete?page=<?= $page ?>">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="completed" value="0">
                                <label>
                                    <input type="checkbox" name="completed" value="1" data-completion <?= $detail['completion_date'] !== null ? 'checked' : '' ?>>
                                    <?= htmlspecialchars($detail['description'], ENT_QUOTES, 'UTF-8') ?>
                                </label>
                                <?php if ($detail['completion_date'] !== null): ?>
                                    <small>Completed <?= htmlspecialchars($detail['completion_date'], ENT_QUOTES, 'UTF-8') ?> UTC</small>
                                <?php endif; ?>
                                <noscript><button type="submit">Update completion</button></noscript>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="empty-state">Aucun détail pour cette tâche pour le moment.</p>
            <?php endif; ?>
            <?php Flight::render('tasks/pagination', ['baseUrl' => '/tasks/' . $task['id'], 'page' => $page, 'pages' => $pages]); ?>
            <?php Flight::render('tasks/add-dialog', [
                'dialogId' => 'add-subtask', 'heading' => 'Add new subtask', 'label' => 'Subtask name',
                'action' => '/tasks/' . $task['id'] . '/details?page=' . $page,
                'field' => 'description', 'value' => $description, 'error' => $error,
            ]); ?>
        </main>
    </div>
</body>
</html>
