<?php
require_once __DIR__ . '/auth.php';
requireLogin();
$user = currentUser();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Management System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <h2>🎓 CMS Portal</h2>
        <p class="user-name"><?= htmlspecialchars($user['name']) ?> <span>(<?= htmlspecialchars($user['role']) ?>)</span></p>
        <nav>
            <a class="<?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">Dashboard</a>
            <a class="<?= $currentPage === 'attendance.php' ? 'active' : '' ?>" href="attendance.php">Attendance</a>
            <a class="<?= $currentPage === 'notices.php' ? 'active' : '' ?>" href="notices.php">Notices</a>
            <a class="<?= $currentPage === 'courses.php' ? 'active' : '' ?>" href="courses.php">Courses</a>
            <a class="<?= $currentPage === 'fees.php' ? 'active' : '' ?>" href="fees.php">Fees</a>
            <a class="<?= $currentPage === 'students.php' ? 'active' : '' ?>" href="students.php">Students</a>
            <a class="<?= $currentPage === 'faculty.php' ? 'active' : '' ?>" href="faculty.php">Faculty</a>
            <a class="<?= $currentPage === 'events.php' ? 'active' : '' ?>" href="events.php">Events</a>
            <a class="<?= $currentPage === 'profile.php' ? 'active' : '' ?>" href="profile.php">Profile</a>
            <a href="logout.php">Logout</a>
        </nav>
    </aside>
    <main class="content">
