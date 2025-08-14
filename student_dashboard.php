<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}

require 'db.php';
$username = $_SESSION['username'];

// Fata student_id na class
$stmt = $conn->prepare("
    SELECT s.student_id, s.class_id, s.name 
    FROM students s
    JOIN users u ON s.user_id = u.user_id
    WHERE u.username = ?
");
$stmt->execute([$username]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student not found.");
}

$student_id = $student['student_id'];
$class_id = $student['class_id'];

// Fata timetable y'icyiciro cya student
$stmt = $conn->prepare("
    SELECT tt.*, sub.name AS subject_name, t.full_name AS teacher_name, cr.name AS classroom_name
    FROM timetable tt
    JOIN subjects sub ON tt.subject_id = sub.subject_id
    JOIN teachers t ON tt.teacher_id = t.teacher_id
    JOIN classrooms cr ON tt.classroom_id = cr.classroom_id
    WHERE tt.class_id = ?
    ORDER BY FIELD(tt.day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'), tt.time
");
$stmt->execute([$class_id]);
$timetable = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-info">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Student Dashboard</a>
    <div class="d-flex">
      <span class="navbar-text me-3"><?= htmlspecialchars($username) ?></span>
      <a href="logout.php" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <h3>Your Timetable</h3>
    <?php if ($timetable): ?>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Day</th>
                    <th>Time</th>
                    <th>Subject</th>
                    <th>Teacher</th>
                    <th>Classroom</th>
                    
                </tr>
            </thead>
            <tbody>
                <?php foreach ($timetable as $slot): ?>
                    <tr>
                        <td><?= htmlspecialchars($slot['day']) ?></td>
                        <td><?= htmlspecialchars(substr($slot['time'], 0, 5)) ?></td>
                        <td><?= htmlspecialchars($slot['subject_name']) ?></td>
                        <td><?= htmlspecialchars($slot['teacher_name']) ?></td>
                        <td><?= htmlspecialchars($slot['classroom_name']) ?></td>
                    
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No timetable available yet.</p>
    <?php endif; ?>

    <div class="mt-5">
        <h3>Your Grades</h3>
        <a href="view_grades.php" class="btn btn-primary me-2">View Your Grades</a>
        <a href="write_student_report.php" class="btn btn-warning">Write Report to Admin</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>