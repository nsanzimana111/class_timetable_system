<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require 'db.php';

if (!isset($_GET['id'])) {
    header("Location: manage_tasks.php");
    exit;
}

$task_id = intval($_GET['id']);
$message = '';
$errors = [];

// Fata amakuru ya task
$stmt = $conn->prepare("SELECT * FROM tasks WHERE task_id = ?");
$stmt->execute([$task_id]);
$task = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    die("Task not found.");
}

// Fata abarimu bose
$stmt = $conn->prepare("SELECT teacher_id, full_name FROM teachers ORDER BY full_name");
$stmt->execute();
$teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $teacher_id = $_POST['teacher_id'] ?? '';
    $task_date = $_POST['task_date'] ?? '';
    $description = trim($_POST['description'] ?? '');

    if (empty($teacher_id)) {
        $errors[] = "Teacher selection is required.";
    }
    if (empty($task_date)) {
        $errors[] = "Task date is required.";
    }
    if (empty($description)) {
        $errors[] = "Task description is required.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE tasks SET teacher_id = ?, task_date = ?, description = ? WHERE task_id = ?");
        if ($stmt->execute([$teacher_id, $task_date, $description, $task_id])) {
            $message = "Task updated successfully.";
            // Refresh data
            $stmt = $conn->prepare("SELECT * FROM tasks WHERE task_id = ?");
            $stmt->execute([$task_id]);
            $task = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $errors[] = "Failed to update task.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Edit Task</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="manage_tasks.php">Manage Tasks</a>
    <div>
      <a href="logout.php" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4" style="max-width: 600px;">
    <h3>Edit Task</h3>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="edit_task.php?id=<?= $task_id ?>">
        <div class="mb-3">
            <label for="teacher_id" class="form-label">Teacher</label>
            <select id="teacher_id" name="teacher_id" class="form-select" required>
                <option value="">-- Select Teacher --</option>
                <?php foreach ($teachers as $teacher): 
                    $sel = (($teacher['teacher_id'] == ($_POST['teacher_id'] ?? $task['teacher_id'])) ? 'selected' : '');
                ?>
                    <option value="<?= $teacher['teacher_id'] ?>" <?= $sel ?>>
                        <?= htmlspecialchars($teacher['full_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="task_date" class="form-label">Task Date</label>
            <input type="date" id="task_date" name="task_date" class="form-control" required value="<?= htmlspecialchars($_POST['task_date'] ?? $task['task_date']) ?>" />
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Task Description</label>
            <textarea id="description" name="description" class="form-control" rows="4" required><?= htmlspecialchars($_POST['description'] ?? $task['description']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update Task</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>