<?php
session_start();
require 'db.php';

// Reba niba ari student winjiye
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: login.php");
    exit;
}

$student_id = $_SESSION['student_id']; // Ensure this is set when logging in

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $report_text = trim($_POST['report_text']);

    if (!empty($report_text)) {
        $stmt = $conn->prepare("INSERT INTO student_reports (student_id, report_text) VALUES (?, ?)");
        if ($stmt->execute([$student_id, $report_text])) {
            $message = "Report submitted successfully.";
        } else {
            $message = "Failed to submit report.";
        }
    } else {
        $message = "Please enter a report.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submit Report to Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="text-primary mb-4">Submit Report to Admin</h2>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label for="report_text" class="form-label">Your Report</label>
            <textarea name="report_text" id="report_text" class="form-control" rows="5" required></textarea>
        </div>

        <button type="submit" class="btn btn-success">Submit Report</button>
        <a href="student_dashboard.php" class="btn btn-secondary">← Back</a>
    </form>
</div>

</body>
</html>
