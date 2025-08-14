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

// Fata tasks z'umwarimu
$stmt = $conn->prepare("SELECT task_id, task_title, description, task_date FROM tasks WHERE teacher_id = ? ORDER BY task_date DESC");
$stmt->execute([$teacher_id]);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Tasks</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .task-container {
            max-width: 900px;
            margin: auto;
            margin-top: 50px;
        }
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

<div class="container task-container">
    <a href="teacher_dashboard.php" class="btn-back" title="Back to Dashboard">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/>
        </svg>
        Back
    </a>

    <h2 class="text-center text-primary mb-4">My Tasks</h2>

    <?php if (count($tasks) > 0): ?>
        <table class="table table-bordered table-striped shadow-sm bg-white">
            <thead class="table-dark">
                <tr>
                    <th>Date</th>
                    <th>Title</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $task): ?>
                    <tr>
                        <td><?= htmlspecialchars($task['task_date'] ?? '') ?></td>
                        <td><?= htmlspecialchars($task['task_title']) ?></td>
                        <td><?= htmlspecialchars($task['description'] ?? '') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info">No tasks assigned yet.</div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>