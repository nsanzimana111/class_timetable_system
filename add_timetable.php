<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require 'db.php';

$message = '';
$errors = [];

// Fata data zose z’ingenzi
$stmt = $conn->prepare("SELECT teacher_id, full_name FROM teachers ORDER BY full_name");
$stmt->execute();
$teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("SELECT subject_id, name FROM subjects ORDER BY name");
$stmt->execute();
$subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("SELECT class_id, name FROM classes ORDER BY name");
$stmt->execute();
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $conn->prepare("SELECT classroom_id, name FROM classrooms ORDER BY name");
$stmt->execute();
$classrooms = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $day = $_POST['day'] ?? '';
    $time = $_POST['time'] ?? '';
    $subject_id = $_POST['subject_id'] ?? '';
    $teacher_id = $_POST['teacher_id'] ?? '';
    $class_id = $_POST['class_id'] ?? '';
    $classroom_id = $_POST['classroom_id'] ?? '';
    //$room = trim($_POST['room'] ?? '');

    // Validate inputs
    if (!in_array($day, ['Monday','Tuesday','Wednesday','Thursday','Friday'])) {
        $errors[] = "Invalid day selected.";
    }
    if (empty($time)) {
        $errors[] = "Time is required.";
    }
    if (empty($subject_id)) {
        $errors[] = "Subject is required.";
    }
    if (empty($teacher_id)) {
        $errors[] = "Teacher is required.";
    }
    if (empty($class_id)) {
        $errors[] = "Class is required.";
    }
    if (empty($classroom_id)) {
        $errors[] = "Classroom is required.";
    }

    if (empty($errors)) {
        // Insert timetable entry
        $stmt = $conn->prepare("
            INSERT INTO timetable (day, time, subject_id, teacher_id, class_id, classroom_id)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        if ($stmt->execute([$day, $time, $subject_id, $teacher_id, $class_id, $classroom_id])) {
            $message = "Timetable entry added successfully.";
        } else {
            $errors[] = "Failed to add timetable entry.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Add Timetable Entry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="manage_timetable.php">Manage Timetable</a>
    <div>
      <a href="logout.php" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4" style="max-width: 700px;">
    <h3>Add Timetable Entry</h3>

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

    <form method="POST" action="add_timetable.php">
        <div class="mb-3">
            <label for="day" class="form-label">Day</label>
            <select id="day" name="day" class="form-select" required>
                <option value="">-- Select Day --</option>
                <?php
                $days = ['Monday','Tuesday','Wednesday','Thursday','Friday'];
                foreach ($days as $d) {
                    $sel = (($_POST['day'] ?? '') === $d) ? 'selected' : '';
                    echo "<option value=\"$d\" $sel>$d</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="time" class="form-label">Time (HH:MM:SS)</label>
            <input type="time" id="time" name="time" class="form-control" required value="<?= htmlspecialchars($_POST['time'] ?? '') ?>" />
        </div>

        <div class="mb-3">
            <label for="subject_id" class="form-label">Subject</label>
            <select id="subject_id" name="subject_id" class="form-select" required>
                <option value="">-- Select Subject --</option>
                <?php foreach ($subjects as $sub): ?>
                    <option value="<?= $sub['subject_id'] ?>" <?= (($_POST['subject_id'] ?? '') == $sub['subject_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($sub['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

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
            <label for="class_id" class="form-label">Class</label>
            <select id="class_id" name="class_id" class="form-select" required>
                <option value="">-- Select Class --</option>
                <?php foreach ($classes as $class): ?>
                    <option value="<?= $class['class_id'] ?>" <?= (($_POST['class_id'] ?? '') == $class['class_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($class['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="classroom_id" class="form-label">Classroom</label>
            <select id="classroom_id" name="classroom_id" class="form-select" required>
                <option value="">-- Select Classroom --</option>
                <?php foreach ($classrooms as $classroom): ?>
                    <option value="<?= $classroom['classroom_id'] ?>" <?= (($_POST['classroom_id'] ?? '') == $classroom['classroom_id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($classroom['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        

        <button type="submit" class="btn btn-primary">Add Entry</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>