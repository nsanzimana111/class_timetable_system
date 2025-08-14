<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require 'db.php';

if (!isset($_GET['id'])) {
    header("Location: manage_subjects.php");
    exit;
}

$subject_id = intval($_GET['id']);
$message = '';
$errors = [];

// Fata amakuru ya subject
$stmt = $conn->prepare("SELECT * FROM subjects WHERE subject_id = ?");
$stmt->execute([$subject_id]);
$subject = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$subject) {
    die("Subject not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');

    if (empty($name)) {
        $errors[] = "Subject name is required.";
    } else {
        // Check niba izina ritariho ku kindi subject
        $stmt = $conn->prepare("SELECT subject_id FROM subjects WHERE name = ? AND subject_id != ?");
        $stmt->execute([$name, $subject_id]);
        if ($stmt->fetch()) {
            $errors[] = "Subject name already exists.";
        }
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE subjects SET name = ? WHERE subject_id = ?");
        if ($stmt->execute([$name, $subject_id])) {
            $message = "Subject updated successfully.";
            // Refresh subject data
            $stmt = $conn->prepare("SELECT * FROM subjects WHERE subject_id = ?");
            $stmt->execute([$subject_id]);
            $subject = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $errors[] = "Failed to update subject.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Edit Subject</title>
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
    <h3>Edit Subject</h3>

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

    <form method="POST" action="edit_subject.php?id=<?= $subject_id ?>">
        <div class="mb-3">
            <label for="name" class="form-label">Subject Name</label>
            <input
                type="text"
                id="name"
                name="name"
                class="form-control"
                required
                value="<?= htmlspecialchars($_POST['name'] ?? $subject['name']) ?>"
            />
        </div>
        <button type="submit" class="btn btn-primary">Update Subject</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>