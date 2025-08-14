<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require 'db.php';

$message = '';

// Siba report
if (isset($_GET['delete'])) {
    $report_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM teacher_reports WHERE teacher_report_id = ?");
    $stmt->execute([$report_id]);
    $message = "Teacher report deleted successfully.";
}

// Fata raporo zose hamwe n'amazina y'abarimu
$stmt = $conn->prepare("
    SELECT tr.report_id, u.username AS teacher_name, s.name AS student_name, tr.report_text, tr.report_date
FROM teacher_reports tr
JOIN users u ON tr.teacher_id = u.user_id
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
    <title>Manage Teacher Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="admin_dashboard.php">Admin Dashboard</a>
    <div>
      <a href="logout.php" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <h3>Manage Teacher Reports</h3>
    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($reports): ?>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Report ID</th>
                    <th>Teacher Name</th>
                    <th>Report Text</th>
                    <th>Date Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reports as $report): ?>
                    <tr>
                        <td><?= $report['teacher_report_id'] ?></td>
                        <td><?= htmlspecialchars($report['teacher_name']) ?></td>
                        <td><?= nl2br(htmlspecialchars($report['report_text'])) ?></td>
                        <td><?= htmlspecialchars($report['created_at']) ?></td>
                        <td>
                            <a href="manage_teacher_reports.php?delete=<?= $report['teacher_report_id'] ?>" onclick="return confirm('Are you sure to delete this report?');" class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No teacher reports found.</p>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>