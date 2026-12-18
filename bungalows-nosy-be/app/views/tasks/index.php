<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/css/app.css">
    <title>Tasks</title>
    <script src="/js/tasks.js" nonce="<?= htmlspecialchars(Flight::get('csp_nonce'), ENT_QUOTES, 'UTF-8') ?>" defer></script>
</head>
<body class="app-page">
    <div class="app-layout">
        <?php Flight::render('partials/sidebar'); ?>
        <main class="task-page">
            <h1>Tasks</h1>
            <button type="button" data-open-dialog="add-task">Add a new task</button>
            <?php if ($tasks): ?>
                <ul>
                    <?php foreach ($tasks as $task): ?>
                        <li class="task-row">
                            <a href="/tasks/<?= htmlspecialchars($task['id'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($task['title'], ENT_QUOTES, 'UTF-8') ?></a>
                            <span class="status"><?= $task['done'] ? 'Done' : 'In progress' ?></span>
                            <a href="/tasks/<?= htmlspecialchars($task['id'], ENT_QUOTES, 'UTF-8') ?>/edit">Edit</a>
                            <button type="button" class="button-danger" data-open-dialog="delete-task-<?= htmlspecialchars($task['id'], ENT_QUOTES, 'UTF-8') ?>">Delete</button>
                            <?php Flight::render('tasks/delete', ['task' => $task]); ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="empty-state">Aucune tâche pour le moment.</p>
            <?php endif; ?>
            <?php Flight::render('tasks/add-dialog', [
                'dialogId' => 'add-task', 'heading' => 'Add a new task', 'label' => 'Task name',
                'action' => '/tasks', 'field' => 'title', 'value' => $title, 'error' => $error,
            ]); ?>
        </main>
    </div>
</body>
</html>
