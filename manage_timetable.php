<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require 'db.php';

$message = '';

// Siba timetable
if (isset($_GET['delete'])) {
    $timetable_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM timetable WHERE timetable_id = ?");
    $stmt->execute([$timetable_id]);
    $message = "Timetable entry deleted successfully.";
}

// Fata timetable yose hamwe na details
$stmt = $conn->prepare("
    SELECT tt.timetable_id, tt.day, tt.time, tt.room,
           sub.name AS subject_name,
           t.full_name AS teacher_name,
           c.name AS class_name,
           cr.name AS classroom_name
    FROM timetable tt
    JOIN subjects sub ON tt.subject_id = sub.subject_id
    JOIN teachers t ON tt.teacher_id = t.teacher_id
    JOIN classes c ON tt.class_id = c.class_id
    JOIN classrooms cr ON tt.classroom_id = cr.classroom_id
    ORDER BY FIELD(tt.day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'), tt.time
");
$stmt->execute();
$timetables = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Manage Timetable</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="admin_dashboard.php">Admin Dashboard</a>
    <div>
      <a href="add_timetable.php" class="btn btn-success">Add Timetable</a>
      <a href="logout.php" class="btn btn-outline-light ms-2">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4">
    <h3>Manage Timetable</h3>
    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($timetables): ?>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Day</th>
                    <th>Time</th>
                    <th>Subject</th>
                    <th>Teacher</th>
                    <th>Class</th>
                    <th>Classroom</th>
                
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($timetables as $tt): ?>
                    <tr>
                        <td><?= htmlspecialchars($tt['day']) ?></td>
                        <td><?= htmlspecialchars(substr($tt['time'], 0, 5)) ?></td>
                        <td><?= htmlspecialchars($tt['subject_name']) ?></td>
                        <td><?= htmlspecialchars($tt['teacher_name']) ?></td>
                        <td><?= htmlspecialchars($tt['class_name']) ?></td>
                        <td><?= htmlspecialchars($tt['classroom_name']) ?></td>
                        
                        <td>
                            <a href="edit_timetable.php?id=<?= $tt['timetable_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="manage_timetable.php?delete=<?= $tt['timetable_id'] ?>" onclick="return confirm('Are you sure to delete this timetable entry?');" class="btn btn-sm btn-danger">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No timetable entries found.</p>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>