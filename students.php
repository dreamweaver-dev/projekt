<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php';
$students = [
    ['roll' => '2024CSE101', 'name' => 'Rahul Sharma', 'semester' => '4', 'email' => 'rahul.sharma@college.edu'],
    ['roll' => '2023CSE088', 'name' => 'Aisha Khan', 'semester' => '6', 'email' => 'aisha.khan@college.edu'],
    ['roll' => '2025CSE142', 'name' => 'Arjun Patel', 'semester' => '2', 'email' => 'arjun.patel@college.edu'],
];
?>
<h1>Students</h1>
<section class="card">
    <table>
        <thead><tr><th>Roll No.</th><th>Name</th><th>Semester</th><th>Email</th></tr></thead>
        <tbody>
        <?php foreach ($students as $student): ?>
            <tr>
                <td><?= htmlspecialchars($student['roll']) ?></td>
                <td><?= htmlspecialchars($student['name']) ?></td>
                <td><?= htmlspecialchars($student['semester']) ?></td>
                <td><?= htmlspecialchars($student['email']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
