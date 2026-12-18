<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/css/app.css">
    <title>My account</title>
</head>
<body class="app-page">
    <div class="app-layout">
        <?php Flight::render('partials/sidebar'); ?>
        <main>
            <h1>My account</h1>
            <dl class="account-info">
                <dt>User ID</dt>
                <dd><?= htmlspecialchars($user['id'], ENT_QUOTES, 'UTF-8') ?></dd>
                <dt>Email</dt>
                <dd><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></dd>
                <dt>Role</dt>
                <dd><?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?></dd>
            </dl>
        </main>
    </div>
</body>
</html>
