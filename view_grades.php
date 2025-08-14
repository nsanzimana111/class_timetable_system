<?php
session_start();
if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit;
}

require 'db.php';
$username = $_SESSION['username'];
$role = $_SESSION['role'];

if ($role === 'teacher') {
    // Fata teacher_id
    $stmt = $conn->prepare("
        SELECT t.teacher_id FROM teachers t
        JOIN users u ON t.user_id = u.user_id
        WHERE u.username = ?
    ");
    $stmt->execute([$username]);
    $teacher = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$teacher) {
        die("Teacher not found.");
    }
    $teacher_id = $teacher['teacher_id'];

    // Fata amanota y'umwarimu
    $stmt = $conn->prepare("
        SELECT g.grade_id, g.grade, g.approved, s.name AS student_name, sub.name AS subject_name
        FROM grades g
        JOIN students s ON g.student_id = s.student_id
        JOIN subjects sub ON g.subject_id = sub.subject_id
        WHERE g.teacher_id = ?
        ORDER BY g.grade_id DESC
    ");
    $stmt->execute([$teacher_id]);
    $grades = $stmt->fetchAll(PDO::FETCH_ASSOC);

} elseif ($role === 'student') {
    // Fata student_id
    $stmt = $conn->prepare("
        SELECT student_id FROM students s
        JOIN users u ON s.user_id = u.user_id
        WHERE u.username = ?
    ");
    $stmt->execute([$username]);
    $student = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$student) {
        die("Student not found.");
    }
    $student_id = $student['student_id'];

    // Fata amanota y'umunyeshuri yemejwe na admin gusa
    $stmt = $conn->prepare("
        SELECT g.grade_id, g.grade, s.name AS subject_name, t.full_name AS teacher_name
        FROM grades g
        JOIN subjects s ON g.subject_id = s.subject_id
        JOIN teachers t ON g.teacher_id = t.teacher_id
        WHERE g.student_id = ? AND g.approved = TRUE
        ORDER BY g.grade_id DESC
    ");
    $stmt->execute([$student_id]);
    $grades = $stmt->fetchAll(PDO::FETCH_ASSOC);

} else {
    die("Access denied.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>View Grades</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark <?= $role === 'teacher' ? 'bg-success' : 'bg-info' ?>">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?= $role === 'teacher' ? 'teacher_dashboard.php' : 'student_dashboard.php' ?>">
            <?= ucfirst($role) ?> Dashboard
        </a>
        <div class="d-flex">
            <span class="navbar-text me-3"><?= htmlspecialchars($username) ?></span>
            <a href="logout.php" class="btn btn-outline-light">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <h3>Grades</h3>
    <?php if ($grades): ?>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <?php if ($role === 'teacher'): ?>
                        <th>Student</th>
                        <th>Subject</th>
                        <th>Grade</th>
                        <th>Approved</th>
                    <?php else: ?>
                        <th>Subject</th>
                        <th>Grade</th>
                        <th>Teacher</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($grades as $grade): ?>
                    <tr>
                        <?php if ($role === 'teacher'): ?>
                            <td><?= htmlspecialchars($grade['student_name']) ?></td>
                            <td><?= htmlspecialchars($grade['subject_name']) ?></td>
                            <td><?= htmlspecialchars($grade['grade']) ?></td>
                            <td><?= $grade['approved'] ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-warning text-dark">No</span>' ?></td>
                        <?php else: ?>
                            <td><?= htmlspecialchars($grade['subject_name']) ?></td>
                            <td><?= htmlspecialchars($grade['grade']) ?></td>
                            <td><?= htmlspecialchars($grade['teacher_name']) ?></td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No grades found.</p>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>