<dialog id="delete-task-<?= htmlspecialchars($task['id'], ENT_QUOTES, 'UTF-8') ?>" aria-labelledby="delete-heading-<?= htmlspecialchars($task['id'], ENT_QUOTES, 'UTF-8') ?>">
    <h2 id="delete-heading-<?= htmlspecialchars($task['id'], ENT_QUOTES, 'UTF-8') ?>">Delete task?</h2>
    <p>Delete “<?= htmlspecialchars($task['title'], ENT_QUOTES, 'UTF-8') ?>” and all its subtasks? This cannot be undone.</p>
    <form method="post" action="/tasks/<?= htmlspecialchars($task['id'], ENT_QUOTES, 'UTF-8') ?>/delete">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <div class="actions">
            <button type="button" data-close-dialog autofocus>Cancel</button>
            <button type="submit" class="button-danger" name="confirm" value="1">Confirm delete</button>
        </div>
    </form>
</dialog>
