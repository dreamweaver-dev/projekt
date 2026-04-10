<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php';
$user = currentUser();
?>
<h1>Profile</h1>
<section class="card profile-card">
    <h2><?= htmlspecialchars($user['name']) ?></h2>
    <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
    <p><strong>Role:</strong> <?= htmlspecialchars($user['role']) ?></p>
    <p><strong>Member Since:</strong> January 2024</p>
    <p>This is a demo profile page. You can connect this to a database for editing details.</p>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
