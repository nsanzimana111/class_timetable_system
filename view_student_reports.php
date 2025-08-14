<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header("Location: login.php");
    exit;
}

require 'db.php';
$teacherUsername = $_SESSION['username'];

// Fata teacher_id wifashishije username
$stmt = $conn->prepare("
    SELECT t.teacher_id 
    FROM teachers t 
    JOIN users u ON t.user_id = u.user_id 
    WHERE u.username = ?
");
$stmt->execute([$teacherUsername]);
$teacher = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$teacher) {
    die("Teacher not found.");
}
$teacher_id = $teacher['teacher_id'];

// Fata raporo z'abanyeshuri b'amasomo uyu mwarimu yigisha
$stmt = $conn->prepare("
    SELECT sr.student_report_id, sr.report_text, s.name AS student_name 
    FROM student_reports sr
    JOIN students s ON sr.student_id = s.student_id
    JOIN timetable tt ON s.class_id = tt.class_id
    WHERE tt.teacher_id = ?
    ORDER BY sr.student_report_id DESC
");
$stmt->execute([$teacher_id]);
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>View Student Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container-fluid">
        <a class="navbar-brand" href="teacher_dashboard.php">Teacher Dashboard</a>
        <div class="d-flex">
            <span class="navbar-text me-3"><?= htmlspecialchars($teacherUsername) ?></span>
            <a href="logout.php" class="btn btn-outline-light">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h3>Student Reports</h3>
    <?php if ($reports): ?>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Report</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reports as $report): ?>
                    <tr>
                        <td><?= htmlspecialchars($report['student_name']) ?></td>
                        <td><?= nl2br(htmlspecialchars($report['report_text'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No reports found.</p>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>