<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require 'db.php';

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM classrooms WHERE classroom_id = ?");
    $stmt->execute([$id]);
    header("Location: manage_classrooms.php");
    exit;
}

// Fetch all classrooms
$stmt = $conn->query("SELECT * FROM classrooms");
$classrooms = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Classrooms</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="admin_dashboard.php">Admin Dashboard</a>
    <div>
      <a href="add_classroom.php" class="btn btn-light">Add Classroom</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <h3>Classroom List</h3>

    <?php if (count($classrooms) > 0): ?>
        <table class="table table-bordered">
            <thead class="table-secondary">
                <tr>
                    <th>ID</th>
                    <th>Classroom Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($classrooms as $classroom): ?>
                    <tr>
                        <td><?= htmlspecialchars($classroom['classroom_id']) ?></td>
                        <td><?= htmlspecialchars($classroom['name']) ?></td>
                        <td>
                            <a href="edit_classroom.php?id=<?= $classroom['classroom_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="manage_classrooms.php?delete=<?= $classroom['classroom_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this classroom?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No classrooms found.</p>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>