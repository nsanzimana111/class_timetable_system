<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header("Location: login.php");
    exit;
}

require 'db.php';

$teacher_id = $_SESSION['teacher_id'] ?? null;

// Fata teacher_id niba itari muri session
if (!$teacher_id) {
    $stmt = $conn->prepare("SELECT teacher_id FROM teachers WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $teacher_id = $row['teacher_id'];
        $_SESSION['teacher_id'] = $teacher_id;
    } else {
        echo "Teacher not found.";
        exit;
    }
}

// Fata timetable y'uyu mwarimu
$stmt = $conn->prepare("
    SELECT t.*, s.name AS subject_name, c.name AS class_name, cr.name AS classroom_name
    FROM timetable t
    JOIN subjects s ON t.subject_id = s.subject_id
    JOIN classes c ON t.class_id = c.class_id
    LEFT JOIN classrooms cr ON t.classroom_id = cr.classroom_id
    WHERE t.teacher_id = ?
    ORDER BY FIELD(t.day, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'), t.time ASC
");
$stmt->execute([$teacher_id]);
$timetable = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Timetable</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .timetable-container {
            max-width: 900px;
            margin: auto;
            margin-top: 50px;
        }
        /* Button back style */
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background-color: #0d6efd;
            color: white;
            border: none;
            padding: 8px 14px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            text-decoration: none;
            user-select: none;
            margin-bottom: 20px;
        }
        .btn-back:hover {
            background-color: #0b5ed7;
            transform: translateX(-4px);
            text-decoration: none;
            color: white;
        }
        .btn-back svg {
            width: 18px;
            height: 18px;
            fill: white;
            transition: transform 0.2s ease;
        }
        .btn-back:hover svg {
            transform: translateX(-3px);
        }
    </style>
</head>
<body>

<div class="container timetable-container">
    <a href="teacher_dashboard.php" class="btn-back" title="Back to Dashboard">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/>
        </svg>
        Back
    </a>

    <h2 class="text-center text-primary mb-4">My Teaching Timetable</h2>

    <?php if (count($timetable) > 0): ?>
        <table class="table table-bordered table-striped shadow-sm bg-white">
            <thead class="table-dark">
                <tr>
                    <th>Day</th>
                    <th>Time</th>
                    <th>Subject</th>
                    <th>Class</th>
                    <th>Room</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($timetable as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['day']) ?></td>
                        <td><?= htmlspecialchars($row['time']) ?></td>
                        <td><?= htmlspecialchars($row['subject_name']) ?></td>
                        <td><?= htmlspecialchars($row['class_name']) ?></td>
                        <td><?= htmlspecialchars($row['classroom_name']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info">You have not been assigned any timetable yet.</div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
