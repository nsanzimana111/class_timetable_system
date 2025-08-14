<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header("Location: login.php");
    exit;
}

require 'db.php';

$teacher_id = $_SESSION['teacher_id'] ?? null;
if (!$teacher_id) {
    // Fata teacher_id uhereye kuri user_id niba itari muri session
    $stmt = $conn->prepare("SELECT teacher_id FROM teachers WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $teacher_id = $row['teacher_id'];
        $_SESSION['teacher_id'] = $teacher_id;
    } else {
        die("Teacher not found.");
    }
}

// Fata abanyeshuri bigishwa n'uwo mwarimu
$stmt = $conn->prepare("
    SELECT DISTINCT st.student_id, st.name 
    FROM students st
    JOIN timetable tt ON st.class_id = tt.class_id
    WHERE tt.teacher_id = ?
    ORDER BY st.name
");
$stmt->execute([$teacher_id]);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = intval($_POST['student_id'] ?? 0);
    $report_text = trim($_POST['report_text'] ?? '');

    if ($student_id > 0 && $report_text !== '') {
        $stmt = $conn->prepare("INSERT INTO teacher_reports (teacher_id, student_id, report_text, report_date) VALUES (?, ?, ?, NOW())");
        if ($stmt->execute([$teacher_id, $student_id, $report_text])) {
            $message = "Report submitted successfully.";
        } else {
            $message = "Failed to submit report.";
        }
    } else {
        $message = "Please select a student and write a report.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Write Teacher Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container mt-4" style="max-width: 700px;">
    <h3>Write Student Report</h3>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" action="write_teacher_report.php">
        <div class="mb-3">
            <label for="student_id" class="form-label">Select Student</label>
            <select name="student_id" id="student_id" class="form-select" required>
                <option value="">-- Select Student --</option>
                <?php foreach ($students as $student): ?>
                    <option value="<?= $student['student_id'] ?>"><?= htmlspecialchars($student['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="report_text" class="form-label">Report Text</label>
            <textarea name="report_text" id="report_text" rows="5" class="form-control" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Submit Report</button>
        <a href="teacher_dashboard.php" class="btn btn-secondary ms-2">Back to Dashboard</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>