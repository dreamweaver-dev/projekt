<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php';
?>
<h1>Notices</h1>
<section class="grid cards">
    <?php foreach ($notices as $notice): ?>
        <article class="card">
            <h3><?= htmlspecialchars($notice['title']) ?></h3>
            <p><strong>Date:</strong> <?= htmlspecialchars($notice['date']) ?></p>
            <p><strong>Audience:</strong> <?= htmlspecialchars($notice['audience']) ?></p>
        </article>
    <?php endforeach; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
