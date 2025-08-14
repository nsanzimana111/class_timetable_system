<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require 'db.php';

// Fata raporo zose
$stmt = $conn->prepare("
    SELECT 
        r.id, 
        r.report_text, 
        r.report_date,
        s.name AS student_name,
        t.full_name AS teacher_name,
        sub.name AS subject_name
    FROM student_reports_to_admin r
    JOIN students s ON r.student_id = s.student_id
    JOIN teachers t ON r.teacher_id = t.teacher_id
    JOIN subjects sub ON r.subject_id = sub.subject_id
    ORDER BY r.report_date DESC
");
$stmt->execute();
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Reports About Teachers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <span class="navbar-brand">Admin Panel</span>
    <div class="d-flex">
      <a href="admin_dashboard.php" class="btn btn-secondary me-2">Back</a>
      <a href="logout.php" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <h3 class="mb-4">Reports from Students About Teachers</h3>

    <?php if (count($reports) > 0): ?>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Student</th>
                    <th>Teacher</th>
                    <th>Subject</th>
                    <th>Report</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reports as $index => $report): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($report['student_name']) ?></td>
                        <td><?= htmlspecialchars($report['teacher_name']) ?></td>
                        <td><?= htmlspecialchars($report['subject_name']) ?></td>
                        <td><?= nl2br(htmlspecialchars($report['report_text'])) ?></td>
                        <td><?= $report['report_date'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info">No student reports submitted yet.</div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
