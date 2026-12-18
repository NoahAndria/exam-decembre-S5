<?php
$escape = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$dialogId = 'delete-' . $type . '-' . $id;
?>
<button class="button-danger" type="button" data-open-dialog="<?= $escape($dialogId) ?>" aria-label="Supprimer <?= $escape($label) ?>">Supprimer</button>
<dialog id="<?= $escape($dialogId) ?>" aria-labelledby="<?= $escape($dialogId) ?>-title">
    <h2 id="<?= $escape($dialogId) ?>-title">Supprimer <?= $escape($label) ?> ?</h2>
    <p>Vous pourrez le restaurer depuis « Récemment supprimés ».</p>
    <form method="post" action="/backoffice/<?= $escape($type) ?>/<?= $escape($id) ?>/supprimer">
        <input type="hidden" name="csrf_token" value="<?= $escape($_SESSION['csrf_token']) ?>">
        <div class="actions">
            <button type="button" data-close-dialog>Annuler</button>
            <button class="button-danger" type="submit" name="confirm" value="1">Confirmer la suppression</button>
        </div>
    </form>
</dialog>
