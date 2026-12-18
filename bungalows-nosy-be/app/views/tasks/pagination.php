<?php if ($pages > 1): ?>
    <nav class="pagination" aria-label="Subtask pages">
        <?php if ($page > 1): ?>
            <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>?page=<?= $page - 1 ?>" rel="prev">Previous</a>
        <?php endif; ?>
        <span>Page <?= $page ?> of <?= $pages ?></span>
        <?php if ($page < $pages): ?>
            <a href="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>?page=<?= $page + 1 ?>" rel="next">Next</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
