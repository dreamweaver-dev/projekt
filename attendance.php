<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php';
?>
<h1>Attendance</h1>
<section class="card">
    <table>
        <thead>
        <tr><th>Student</th><th>Course</th><th>Present</th><th>Total Classes</th><th>Percentage</th></tr>
        </thead>
        <tbody>
        <?php foreach ($attendanceRecords as $record):
            $percentage = round(($record['present'] / $record['total']) * 100, 1);
            ?>
            <tr>
                <td><?= htmlspecialchars($record['student']) ?></td>
                <td><?= htmlspecialchars($record['course']) ?></td>
                <td><?= $record['present'] ?></td>
                <td><?= $record['total'] ?></td>
                <td><?= $percentage ?>%</td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
