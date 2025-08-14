<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require 'db.php';

$message = '';

// Gusiba subject
if (isset($_GET['delete'])) {
    $subject_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM subjects WHERE subject_id = ?");
    $stmt->execute([$subject_id]);
    $message = "Subject deleted successfully.";
}

// Fata subjects zose
$stmt = $conn->prepare("SELECT * FROM subjects ORDER BY name");
$stmt->execute();
$subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Manage Subjects</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="admin_dashboard.php">Admin Dashboard</a>
    <div>
      <a href="add_subject.php" class="btn btn-success">Add Subject</a>
      <a href="logout.php" class="btn btn-outline-light ms-2">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <h3>Manage Subjects</h3>
    
    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($subjects): ?>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Subject ID</th>
                    <th>Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($subjects as $subject): ?>
                    <tr>
                        <td><?= $subject['subject_id'] ?></td>
                        <td><?= htmlspecialchars($subject['name']) ?></td>
                        <td>
                            <a href="edit_subject.php?id=<?= $subject['subject_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="manage_subjects.php?delete=<?= $subject['subject_id'] ?>" onclick="return confirm('Are you sure you want to delete this subject?');" class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No subjects found.</p>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>