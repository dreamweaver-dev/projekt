<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php';
?>
<h1>Fees</h1>
<section class="card">
    <table>
        <thead>
        <tr><th>Student</th><th>Semester</th><th>Total Fee</th><th>Paid</th><th>Due</th></tr>
        </thead>
        <tbody>
        <?php foreach ($feeDetails as $fee):
            $due = $fee['total'] - $fee['paid'];
            ?>
            <tr>
                <td><?= htmlspecialchars($fee['student']) ?></td>
                <td><?= htmlspecialchars($fee['semester']) ?></td>
                <td>₹<?= number_format($fee['total']) ?></td>
                <td>₹<?= number_format($fee['paid']) ?></td>
                <td>₹<?= number_format($due) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
