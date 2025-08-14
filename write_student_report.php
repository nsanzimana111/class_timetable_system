<?php
session_start();
require 'db.php';

if (!isset($_SESSION['teacher_id'])) {
    header("Location: login.php");
    exit;
}

$teacher_id = $_SESSION['teacher_id'];
$message = "";

// Fetch students that the teacher teaches
$stmt = $conn->prepare("SELECT s.student_id, s.name 
                        FROM students s
                        JOIN timetable t ON s.class_id = t.class_id
                        WHERE t.teacher_id = ?
                        GROUP BY s.student_id");
$stmt->execute([$teacher_id]);
$students = $stmt->fetchAll();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_POST['student_id'];
    $report_text = $_POST['report_text'];
    $report_date = date('Y-m-d H:i:s');

    $stmt = $conn->prepare("INSERT INTO teacher_reports (teacher_id, student_id, report_text, report_date, created_at) VALUES (?, ?, ?, ?, NOW())");
    if ($stmt->execute([$teacher_id, $student_id, $report_text, $report_date])) {

        // ➕ Add notification to admin
        $notifMessage = "A new student report has been submitted.";
        $notifType = "student_report";
        $admin_id = 1; // default admin user_id

        $notifStmt = $conn->prepare("INSERT INTO notifications (user_id, type, message, is_read) VALUES (?, ?, ?, 0)");
        $notifStmt->execute([$admin_id, $notifType, $notifMessage]);

        $message = "<div class='alert alert-success'>Report submitted successfully.</div>";
    } else {
        $message = "<div class='alert alert-danger'>Failed to submit report.</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Write Student Report</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>Write Student Report</h4>
        </div>
        <div class="card-body">
            <?php echo $message; ?>
            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Select Student</label>
                    <select name="student_id" class="form-select" required>
                        <option value="">-- Select Student --</option>
                        <?php foreach ($students as $student): ?>
                            <option value="<?= $student['student_id'] ?>"><?= htmlspecialchars($student['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Report Text</label>
                    <textarea name="report_text" class="form-control" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn btn-success">Submit Report</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>