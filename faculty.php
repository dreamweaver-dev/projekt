<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php';
$facultyList = [
    ['name' => 'Dr. Meera Jain', 'department' => 'Computer Science', 'email' => 'meera.jain@college.edu'],
    ['name' => 'Prof. Anita Rao', 'department' => 'Computer Science', 'email' => 'anita.rao@college.edu'],
    ['name' => 'Dr. Nitin Shah', 'department' => 'Electronics', 'email' => 'nitin.shah@college.edu'],
];
?>
<h1>Faculty</h1>
<section class="grid cards">
    <?php foreach ($facultyList as $faculty): ?>
        <article class="card">
            <h3><?= htmlspecialchars($faculty['name']) ?></h3>
            <p><strong>Department:</strong> <?= htmlspecialchars($faculty['department']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($faculty['email']) ?></p>
        </article>
    <?php endforeach; ?>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
