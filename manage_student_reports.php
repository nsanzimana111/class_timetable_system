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
    $stmt = $conn->prepare("DELETE FROM student_reports WHERE student_report_id = ?");
    $stmt->execute([$report_id]);
    $message = "Student report deleted successfully.";
}

// Fata raporo zose hamwe n'amazina y'abanyeshuri
$stmt = $conn->prepare("
    SELECT sr.student_report_id, sr.report_text, sr.created_at, s.name AS student_name
    FROM student_reports sr
    LEFT JOIN students s ON sr.student_id = s.student_id
    ORDER BY sr.created_at DESC
");
$stmt->execute();
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Manage Student Reports</title>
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
    <h3>Manage Student Reports</h3>
    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($reports): ?>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Report ID</th>
                    <th>Student Name</th>
                    <th>Report Text</th>
                    <th>Date Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reports as $report): ?>
                    <tr>
                        <td><?= $report['student_report_id'] ?></td>
                        <td><?= htmlspecialchars($report['student_name']) ?></td>
                        <td><?= nl2br(htmlspecialchars($report['report_text'])) ?></td>
                        <td><?= htmlspecialchars($report['created_at']) ?></td>
                        <td>
                            <a href="manage_student_reports.php?delete=<?= $report['student_report_id'] ?>" onclick="return confirm('Are you sure to delete this report?');" class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No student reports found.</p>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>