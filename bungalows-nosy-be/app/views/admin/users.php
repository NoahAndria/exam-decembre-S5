<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/css/app.css">
    <title>Users</title>
</head>
<body class="app-page">
    <div class="app-layout">
        <?php Flight::render('partials/sidebar'); ?>
        <main>
            <h1>Users</h1>
            <?php if (!$users): ?>
                <p class="empty-state">Aucun utilisateur pour le moment.</p>
            <?php else: ?>
                <p>Your own account cannot be deactivated.</p>
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr><th scope="col">Email</th><th scope="col">Role</th><th scope="col">Active</th><th scope="col">Action</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= $user['active'] ? 'true' : 'false' ?></td>
                                    <td>
                                        <form method="post" action="/admin/users/<?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8') ?>/toggle-active">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                                            <button type="submit" <?= $user['id'] == $_SESSION['user']['id'] ? 'disabled' : '' ?>><?= $user['active'] ? 'Deactivate' : 'Activate' ?></button>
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
