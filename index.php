<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/header.php';
?>

<h1>Dashboard</h1>
<div class="grid cards">
    <section class="card"><h3>Total Students</h3><p><?= $summary['students'] ?></p></section>
    <section class="card"><h3>Total Faculty</h3><p><?= $summary['faculty'] ?></p></section>
    <section class="card"><h3>Courses Offered</h3><p><?= $summary['courses'] ?></p></section>
    <section class="card"><h3>Active Notices</h3><p><?= $summary['notices'] ?></p></section>
    <section class="card"><h3>Pending Fees</h3><p><?= $summary['pendingFees'] ?></p></section>
</div>

<section class="card">
    <h2>Quick Links</h2>
    <div class="quick-links">
        <a href="attendance.php">Manage Attendance</a>
        <a href="notices.php">View Notices</a>
        <a href="courses.php">Browse Courses</a>
        <a href="fees.php">Track Fees</a>
        <a href="events.php">Upcoming Events</a>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
