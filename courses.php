<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php';
?>
<h1>Courses</h1>
<section class="card">
    <table>
        <thead>
        <tr><th>Code</th><th>Course Name</th><th>Credits</th><th>Faculty</th></tr>
        </thead>
        <tbody>
        <?php foreach ($courses as $course): ?>
            <tr>
                <td><?= htmlspecialchars($course['code']) ?></td>
                <td><?= htmlspecialchars($course['name']) ?></td>
                <td><?= $course['credits'] ?></td>
                <td><?= htmlspecialchars($course['faculty']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
