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

// Fata amasomo uyu mwarimu yigisha
$stmt = $conn->prepare("
    SELECT DISTINCT s.subject_id, s.name 
    FROM subjects s
    JOIN timetable tt ON s.subject_id = tt.subject_id
    WHERE tt.teacher_id = ?
");
$stmt->execute([$teacher_id]);
$subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

$message = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'] ?? '';
    $subject_id = $_POST['subject_id'] ?? '';
    $grade = trim($_POST['grade'] ?? '');

    if (empty($student_id)) {
        $errors[] = "Please select a student.";
    }
    if (empty($subject_id)) {
        $errors[] = "Please select a subject.";
    }
    if (empty($grade)) {
        $errors[] = "Please enter a grade.";
    }

    // Reba niba student ari mu kiciro uyu mwarimu yigisha (restrict)
    $stmt = $conn->prepare("
        SELECT s.student_id FROM students s
        JOIN timetable tt ON s.class_id = tt.class_id
        WHERE tt.teacher_id = ? AND s.student_id = ?
        LIMIT 1
    ");
    $stmt->execute([$teacher_id, $student_id]);
    $studentExists = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$studentExists) {
        $errors[] = "Selected student is not in your class.";
    }

    if (empty($errors)) {
        // Check niba hari grade isanzweho (update or insert)
        $stmt = $conn->prepare("
            SELECT grade_id FROM grades 
            WHERE student_id = ? AND subject_id = ? AND teacher_id = ?
        ");
        $stmt->execute([$student_id, $subject_id, $teacher_id]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing) {
            // Update grade, reset approved status to false
            $stmt = $conn->prepare("
                UPDATE grades SET grade = ?, approved = FALSE 
                WHERE grade_id = ?
            ");
            $stmt->execute([$grade, $existing['grade_id']]);
            $message = "Grade updated successfully. Waiting for admin approval.";
        } else {
            // Insert new grade
            $stmt = $conn->prepare("
                INSERT INTO grades (student_id, subject_id, teacher_id, grade, approved) 
                VALUES (?, ?, ?, ?, FALSE)
            ");
            $stmt->execute([$student_id, $subject_id, $teacher_id, $grade]);
            $message = "Grade added successfully. Waiting for admin approval.";
        }
    }
}

// Fata abanyeshuri b’amasomo y’umwarimu
$stmt = $conn->prepare("
    SELECT DISTINCT s.student_id, s.name 
    FROM students s
    JOIN timetable tt ON s.class_id = tt.class_id
    WHERE tt.teacher_id = ?
    ORDER BY s.name
");
$stmt->execute([$teacher_id]);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Add Grade</title>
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

<div class="container mt-4" style="max-width: 600px;">
    <h3>Add Grade</h3>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach($errors as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="add_grade.php">
        <div class="mb-3">
            <label for="student_id" class="form-label">Select Student</label>
            <select id="student_id" name="student_id" class="form-select" required>
                <option value="">-- Choose Student --</option>
                <?php foreach ($students as $student): ?>
                    <option value="<?= $student['student_id'] ?>"><?= htmlspecialchars($student['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="subject_id" class="form-label">Select Subject</label>
            <select id="subject_id" name="subject_id" class="form-select" required>
                <option value="">-- Choose Subject --</option>
                <?php foreach ($subjects as $subject): ?>
                    <option value="<?= $subject['subject_id'] ?>"><?= htmlspecialchars($subject['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="grade" class="form-label">Grade</label>
            <input type="text" id="grade" name="grade" class="form-control" required placeholder="E.g., A, B+, 85" />
        </div>

        <button type="submit" class="btn btn-primary">Submit Grade</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>