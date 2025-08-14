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
    $classroom_name = trim($_POST['classroom_name'] ?? '');

    if (empty($classroom_name)) {
        $errors[] = "Classroom name is required.";
    } else {
        // Reba niba classroom name itarakoreshwa
        $stmt = $conn->prepare("SELECT classroom_id FROM classrooms WHERE name = ?");
        $stmt->execute([$classroom_name]);
        if ($stmt->fetch()) {
            $errors[] = "Classroom name already exists.";
        }
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO classrooms (name) VALUES (?)");
        if ($stmt->execute([$classroom_name])) {
            $message = "Classroom added successfully.";
        } else {
            $errors[] = "Failed to add classroom.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Add Classroom</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container mt-4" style="max-width: 600px;">
    <h3>Add Classroom</h3>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="add_classroom.php">
        <div class="mb-3">
            <label for="classroom_name" class="form-label">Classroom Name</label>
            <input type="text" id="classroom_name" name="classroom_name" class="form-control" required
                value="<?= htmlspecialchars($_POST['classroom_name'] ?? '') ?>" />
        </div>
        <button type="submit" class="btn btn-primary">Add Classroom</button>
        <a href="manage_classrooms.php" class="btn btn-secondary ms-2">Back to Manage Classrooms</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
