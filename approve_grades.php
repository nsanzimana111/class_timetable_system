<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['grade_id'], $_POST['action'])) {
    $grade_id = intval($_POST['grade_id']);
    $action = $_POST['action'];

    if ($action === 'approve') {
        $stmt = $conn->prepare("UPDATE grades SET approved = TRUE WHERE grade_id = ?");
        $stmt->execute([$grade_id]);
        $message = "Grade approved successfully.";
    } elseif ($action === 'reject') {
        $stmt = $conn->prepare("DELETE FROM grades WHERE grade_id = ?");
        $stmt->execute([$grade_id]);
        $message = "Grade rejected and deleted.";
    }
}

// Fata amanota ataramenyeshwa admin (approved = FALSE)
$stmt = $conn->prepare("
    SELECT g.grade_id, s.name AS student_name, sub.name AS subject_name, t.full_name AS teacher_name, g.grade
    FROM grades g
    JOIN students s ON g.student_id = s.student_id
    JOIN subjects sub ON g.subject_id = sub.subject_id
    JOIN teachers t ON g.teacher_id = t.teacher_id
    WHERE g.approved = FALSE
    ORDER BY g.grade_id DESC
");
$stmt->execute();
$pending_grades = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Approve Grades</title>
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
    <h3>Approve Grades</h3>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($pending_grades): ?>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Subject</th>
                    <th>Teacher</th>
                    <th>Grade</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pending_grades as $grade): ?>
                    <tr>
                        <td><?= htmlspecialchars($grade['student_name']) ?></td>
                        <td><?= htmlspecialchars($grade['subject_name']) ?></td>
                        <td><?= htmlspecialchars($grade['teacher_name']) ?></td>
                        <td><?= htmlspecialchars($grade['grade']) ?></td>
                        <td>
                            <form method="POST" style="display:inline-block;">
                                <input type="hidden" name="grade_id" value="<?= $grade['grade_id'] ?>">
                                <button type="submit" name="action" value="approve" class="btn btn-sm btn-success">Approve</button>
                            </form>
                            <form method="POST" style="display:inline-block;">
                                <input type="hidden" name="grade_id" value="<?= $grade['grade_id'] ?>">
                                <button type="submit" name="action" value="reject" class="btn btn-sm btn-danger">Reject</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No pending grades for approval.</p>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
