<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require 'db.php';

$stmt = $conn->prepare("
    SELECT tr.report_id, tr.report_text, tr.report_date,
           t.full_name AS teacher_name,
           s.name AS student_name
    FROM teacher_reports tr
    JOIN teachers t ON tr.teacher_id = t.teacher_id
    JOIN students s ON tr.student_id = s.student_id
    ORDER BY tr.report_date DESC
");
$stmt->execute();
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>View Teacher Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container mt-4">
    <h3>Teacher Reports</h3>

    <?php if ($reports): ?>
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Teacher Name</th>
                    <th>Student Name</th>
                    <th>Report Text</th>
                    <th>Report Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reports as $report): ?>
                <tr>
                    <td><?= htmlspecialchars($report['report_id']) ?></td>
                    <td><?= htmlspecialchars($report['teacher_name']) ?></td>
                    <td><?= htmlspecialchars($report['student_name']) ?></td>
                    <td><?= nl2br(htmlspecialchars($report['report_text'])) ?></td>
                    <td><?= htmlspecialchars($report['report_date']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info">No reports found.</div>
    <?php endif; ?>

    <a href="admin_dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
