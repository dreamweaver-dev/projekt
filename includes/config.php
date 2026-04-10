<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$users = [
    'admin@college.edu' => [
        'name' => 'Admin User',
        'password' => 'admin123',
        'role' => 'Administrator',
    ],
    'student@college.edu' => [
        'name' => 'Rahul Sharma',
        'password' => 'student123',
        'role' => 'Student',
    ],
    'faculty@college.edu' => [
        'name' => 'Prof. Anita Rao',
        'password' => 'faculty123',
        'role' => 'Faculty',
    ],
];

$summary = [
    'students' => 1248,
    'faculty' => 83,
    'courses' => 42,
    'notices' => 7,
    'pendingFees' => 51,
];

$attendanceRecords = [
    ['course' => 'Data Structures', 'student' => 'Rahul Sharma', 'present' => 43, 'total' => 48],
    ['course' => 'Database Systems', 'student' => 'Aisha Khan', 'present' => 38, 'total' => 45],
    ['course' => 'Operating Systems', 'student' => 'Arjun Patel', 'present' => 40, 'total' => 44],
    ['course' => 'Computer Networks', 'student' => 'Neha Singh', 'present' => 42, 'total' => 46],
];

$notices = [
    ['title' => 'Mid-Semester Exams', 'date' => '2026-04-18', 'audience' => 'All Students'],
    ['title' => 'Placement Drive: TechNova', 'date' => '2026-04-22', 'audience' => 'Final Year'],
    ['title' => 'Library Timing Update', 'date' => '2026-04-12', 'audience' => 'All'],
    ['title' => 'Faculty Meeting', 'date' => '2026-04-14', 'audience' => 'Faculty'],
];

$courses = [
    ['code' => 'CSE201', 'name' => 'Data Structures', 'credits' => 4, 'faculty' => 'Dr. Meera Jain'],
    ['code' => 'CSE203', 'name' => 'Database Systems', 'credits' => 3, 'faculty' => 'Dr. Karan Malhotra'],
    ['code' => 'CSE205', 'name' => 'Operating Systems', 'credits' => 4, 'faculty' => 'Prof. Anita Rao'],
    ['code' => 'CSE207', 'name' => 'Computer Networks', 'credits' => 3, 'faculty' => 'Dr. Nitin Shah'],
];

$feeDetails = [
    ['student' => 'Rahul Sharma', 'semester' => 'Sem 4', 'total' => 85000, 'paid' => 70000],
    ['student' => 'Aisha Khan', 'semester' => 'Sem 6', 'total' => 90000, 'paid' => 90000],
    ['student' => 'Arjun Patel', 'semester' => 'Sem 2', 'total' => 78000, 'paid' => 50000],
    ['student' => 'Neha Singh', 'semester' => 'Sem 8', 'total' => 95000, 'paid' => 95000],
];

$events = [
    ['event' => 'Hackathon 2026', 'date' => '2026-05-05', 'venue' => 'Innovation Lab'],
    ['event' => 'Cultural Fest', 'date' => '2026-05-22', 'venue' => 'Main Auditorium'],
    ['event' => 'Alumni Meet', 'date' => '2026-06-11', 'venue' => 'Conference Hall'],
];
