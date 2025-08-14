<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require 'db.php';

$message = '';

// Siba task
if (isset($_GET['delete'])) {
    $task_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM tasks WHERE task_id = ?");
    $stmt->execute([$task_id]);
    $message = "Task deleted successfully.";
}

// Fata imirimo yose hamwe n'amakuru y'abarimu na timetable niba bishoboka
$stmt = $conn->prepare("
    SELECT t.task_id, t.task_date, t.description, tea.full_name AS teacher_name
    FROM tasks t
    LEFT JOIN teachers tea ON t.teacher_id = tea.teacher_id
    ORDER BY t.task_date DESC
");
$stmt->execute();
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Manage Teacher Tasks</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="admin_dashboard.php">Admin Dashboard</a>
    <div>
      <a href="add_task.php" class="btn btn-success">Add Task</a>
      <a href="logout.php" class="btn btn-outline-light ms-2">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <h3>Manage Teacher Tasks</h3>
    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($tasks): ?>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Task ID</th>
                    <th>Task Date</th>
                    <th>Description</th>
                    <th>Teacher</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tasks as $task): ?>
                    <tr>
                        <td><?= $task['task_id'] ?></td>
                        <td><?= htmlspecialchars($task['task_date']) ?></td>
                        <td><?= htmlspecialchars($task['description']) ?></td>
                        <td><?= htmlspecialchars($task['teacher_name']) ?></td>
                        <td>
                            <a href="edit_task.php?id=<?= $task['task_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="manage_tasks.php?delete=<?= $task['task_id'] ?>" onclick="return confirm('Are you sure to delete this task?');" class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No tasks found.</p>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>