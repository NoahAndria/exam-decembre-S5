<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/css/app.css">
    <script src="/js/login-validation.js" nonce="<?= htmlspecialchars(Flight::get('csp_nonce'), ENT_QUOTES, 'UTF-8') ?>" defer></script>
    <title>Backoffice login</title>
</head>
<body>
    <main>
        <h1>Backoffice login</h1>
        <?php if ($error !== ''): ?>
            <p class="error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
        <form id="login-form" method="post" action="/backoffice/login">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" autocomplete="username" required value="admin@example.com">
            <label for="password">Password (User123! for user@example.com)</label>
            <input id="password" name="password" type="password" autocomplete="current-password"  value="Admin123!" required>
            <button type="submit">Log in to backoffice</button>
        </form>
        <a href="/login">Client login</a>
    </main>
</body>
</html>
