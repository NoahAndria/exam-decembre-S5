<dialog id="<?= $dialogId ?>" aria-labelledby="<?= $dialogId ?>-heading" <?= $error !== '' ? 'open data-reopen' : '' ?>>
    <h2 id="<?= $dialogId ?>-heading"><?= htmlspecialchars($heading, ENT_QUOTES, 'UTF-8') ?></h2>
    <?php if ($error !== ''): ?>
        <p class="error" role="alert" id="<?= $dialogId ?>-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <form method="post" action="<?= htmlspecialchars($action, ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <label for="<?= $dialogId ?>-name"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></label>
        <input id="<?= $dialogId ?>-name" type="text" name="<?= $field ?>" value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>" required maxlength="200" autofocus <?= $error !== '' ? 'aria-invalid="true" aria-describedby="' . $dialogId . '-error"' : '' ?>>
        <div class="actions">
            <button type="submit">Add</button>
            <button type="button" data-close-dialog>Cancel</button>
        </div>
    </form>
</dialog>
