<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require 'db.php';

$message = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');

    if (empty($name)) {
        $errors[] = "Subject name is required.";
    } else {
        // Check if subject already exists
        $stmt = $conn->prepare("SELECT subject_id FROM subjects WHERE name = ?");
        $stmt->execute([$name]);
        if ($stmt->fetch()) {
            $errors[] = "This subject already exists.";
        }
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO subjects (name) VALUES (?)");
        if ($stmt->execute([$name])) {
            $message = "Subject added successfully.";
        } else {
            $errors[] = "Failed to add subject.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Add Subject</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="manage_subjects.php">Manage Subjects</a>
    <div>
      <a href="logout.php" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4" style="max-width: 600px;">
    <h3>Add Subject</h3>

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

    <form method="POST" action="add_subject.php" novalidate>
        <div class="mb-3">
            <label for="name" class="form-label">Subject Name</label>
            <input
                type="text"
                id="name"
                name="name"
                class="form-control"
                required
                value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
            />
        </div>
        <button type="submit" class="btn btn-primary">Add Subject</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>