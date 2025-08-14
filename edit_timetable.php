<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require 'db.php';

if (!isset($_GET['id'])) {
    header("Location: manage_timetable.php");
    exit;
}

$timetable_id = intval($_GET['id']);
$message = '';
$errors = [];

// Fata timetable isanzweho
$stmt = $conn->prepare("SELECT * FROM timetable WHERE timetable_id = ?");
$stmt->execute([$timetable_id]);
$entry = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$entry) {
    die("Timetable entry not found.");
}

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
    $room = trim($_POST['room'] ?? '');

    // Validate inputs
    $valid_days = ['Monday','Tuesday','Wednesday','Thursday','Friday'];
    if (!in_array($day, $valid_days)) {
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
    if (empty($room)) {
        $errors[] = "Room is required.";
    }

    if (empty($errors)) {
        // Update timetable entry
        $stmt = $conn->prepare("
            UPDATE timetable SET day = ?, time = ?, subject_id = ?, teacher_id = ?, class_id = ?, classroom_id = ?, room = ?
            WHERE timetable_id = ?
        ");
        if ($stmt->execute([$day, $time, $subject_id, $teacher_id, $class_id, $classroom_id, $room, $timetable_id])) {
            $message = "Timetable entry updated successfully.";
            // Refresh data
            $stmt = $conn->prepare("SELECT * FROM timetable WHERE timetable_id = ?");
            $stmt->execute([$timetable_id]);
            $entry = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $errors[] = "Failed to update timetable entry.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Edit Timetable Entry</title>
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
    <h3>Edit Timetable Entry</h3>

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

    <form method="POST" action="edit_timetable.php?id=<?= $timetable_id ?>">
        <div class="mb-3">
            <label for="day" class="form-label">Day</label>
            <select id="day" name="day" class="form-select" required>
                <?php
                $days = ['Monday','Tuesday','Wednesday','Thursday','Friday'];
                $selected_day = $_POST['day'] ?? $entry['day'];
                foreach ($days as $d) {
                    $sel = ($selected_day === $d) ? 'selected' : '';
                    echo "<option value=\"$d\" $sel>$d</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="time" class="form-label">Time (HH:MM:SS)</label>
            <input type="time" id="time" name="time" class="form-control" required value="<?= htmlspecialchars($_POST['time'] ?? $entry['time']) ?>" />
        </div>

        <div class="mb-3">
            <label for="subject_id" class="form-label">Subject</label>
            <select id="subject_id" name="subject_id" class="form-select" required>
                <option value="">-- Select Subject --</option>
                <?php
                $selected_subject = $_POST['subject_id'] ?? $entry['subject_id'];
                foreach ($subjects as $sub) {
                    $sel = ($selected_subject == $sub['subject_id']) ? 'selected' : '';
                    echo '<option value="'.$sub['subject_id'].'" '.$sel.'>'.htmlspecialchars($sub['name']).'</option>';
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="teacher_id" class="form-label">Teacher</label>
            <select id="teacher_id" name="teacher_id" class="form-select" required>
                <option value="">-- Select Teacher --</option>
                <?php
                $selected_teacher = $_POST['teacher_id'] ?? $entry['teacher_id'];
                foreach ($teachers as $teacher) {
                    $sel = ($selected_teacher == $teacher['teacher_id']) ? 'selected' : '';
                    echo '<option value="'.$teacher['teacher_id'].'" '.$sel.'>'.htmlspecialchars($teacher['full_name']).'</option>';
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="class_id" class="form-label">Class</label>
            <select id="class_id" name="class_id" class="form-select" required>
                <option value="">-- Select Class --</option>
                <?php
                $selected_class = $_POST['class_id'] ?? $entry['class_id'];
                foreach ($classes as $class) {
                    $sel = ($selected_class == $class['class_id']) ? 'selected' : '';
                    echo '<option value="'.$class['class_id'].'" '.$sel.'>'.htmlspecialchars($class['name']).'</option>';
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="classroom_id" class="form-label">Classroom</label>
            <select id="classroom_id" name="classroom_id" class="form-select" required>
                <option value="">-- Select Classroom --</option>
                <?php
                $selected_classroom = $_POST['classroom_id'] ?? $entry['classroom_id'];
                foreach ($classrooms as $classroom) {
                    $sel = ($selected_classroom == $classroom['classroom_id']) ? 'selected' : '';
                    echo '<option value="'.$classroom['classroom_id'].'" '.$sel.'>'.htmlspecialchars($classroom['name']).'</option>';
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="room" class="form-label">Room</label>
            <input type="text" id="room" name="room" class="form-control" required value="<?= htmlspecialchars($_POST['room'] ?? $entry['room']) ?>" />
        </div>

        <button type="submit" class="btn btn-primary">Update Entry</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>