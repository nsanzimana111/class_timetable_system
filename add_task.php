<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require 'db.php';

$message = '';
$errors = [];

// Fata abarimu bose kugira ngo uhitemo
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
        $stmt = $conn->prepare("INSERT INTO tasks (teacher_id, task_date, description) VALUES (?, ?, ?)");
        if ($stmt->execute([$teacher_id, $task_date, $description])) {
            $message = "Task added successfully.";
        } else {
            $errors[] = "Failed to add task.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Add Task</title>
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
    <h3>Add Task</h3>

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

    <form method="POST" action="add_task.php">
        <div class="mb-3">
            <label for="teacher_id" class="form-label">Teacher</label>
            <select id="teacher_id" name="teacher_id" class="form-select" required>
                <option value="">-- Select Teacher --</option>
                <?php foreach ($teachers as $teacher): ?>
                    <option value="<?= $teacher['teacher_id'] ?>" <?= (($_POST['teacher_id'] ?? '') == $teacher['teacher_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($teacher['full_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="task_date" class="form-label">Task Date</label>
            <input type="date" id="task_date" name="task_date" class="form-control" required value="<?= htmlspecialchars($_POST['task_date'] ?? '') ?>" />
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Task Description</label>
            <textarea id="description" name="description" class="form-control" rows="4" required><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Add Task</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>