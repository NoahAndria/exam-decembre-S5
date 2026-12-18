<?php
$invalidField = static function (string $id) use ($errors, $escape): string {
    return isset($errors[$id]) ? 'aria-invalid="true" aria-describedby="' . $escape($id) . '-error"' : '';
};
$fieldError = static function (string $id) use ($errors, $escape): void {
    if (isset($errors[$id])) {
        ?>
        <p class="field-error" id="<?= $escape($id) ?>-error" role="alert"><?= $escape($errors[$id]) ?></p>
        <?php
    }
};
