<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/css/app.css">
    <title>Edit task</title>
</head>
<body class="app-page">
    <div class="app-layout">
        <?php Flight::render('partials/sidebar'); ?>
        <main class="task-page">
            <h1>Edit task</h1>
            <?php if ($error !== ''): ?>
                <p class="error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <form method="post" action="/tasks/<?= htmlspecialchars($task['id'], ENT_QUOTES, 'UTF-8') ?>/edit?page=<?= $page ?>">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                <label for="task-title">Task name</label>
                <input id="task-title" type="text" name="title" value="<?= htmlspecialchars($task['title'], ENT_QUOTES, 'UTF-8') ?>" required maxlength="200">
                <?php foreach ($details as $detail): ?>
                    <label for="detail-<?= htmlspecialchars($detail['id'], ENT_QUOTES, 'UTF-8') ?>">Subtask name</label>
                    <input id="detail-<?= htmlspecialchars($detail['id'], ENT_QUOTES, 'UTF-8') ?>" type="text" name="details[<?= htmlspecialchars($detail['id'], ENT_QUOTES, 'UTF-8') ?>]" value="<?= htmlspecialchars($detail['description'], ENT_QUOTES, 'UTF-8') ?>" required maxlength="200">
                <?php endforeach; ?>
                <?php if ($pages > 1): ?>
                    <p>Save before switching pages. Save updates the task name and the subtasks on this page.</p>
                <?php endif; ?>
                <div class="actions">
                    <button type="submit" class="button-success">Save</button>
                    <a class="button button-danger" href="/tasks">Cancel</a>
                </div>
            </form>
            <?php Flight::render('tasks/pagination', ['baseUrl' => '/tasks/' . $task['id'] . '/edit', 'page' => $page, 'pages' => $pages]); ?>
        </main>
    </div>
</body>
</html>
