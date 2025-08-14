<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require 'db.php';

if (!isset($_GET['id'])) {
    header("Location: manage_students.php");
    exit;
}

$student_id = intval($_GET['id']);
$message = '';
$errors = [];

// Fata amakuru y'umunyeshuri hamwe na user_id
$stmt = $conn->prepare("SELECT s.*, u.email AS user_email, u.user_id FROM students s JOIN users u ON s.user_id = u.user_id WHERE s.student_id = ?");
$stmt->execute([$student_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student not found.");
}

// Fata classes zose
$stmt = $conn->prepare("SELECT class_id, name FROM classes ORDER BY name");
$stmt->execute();
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $class_id = $_POST['class_id'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($name)) {
        $errors[] = "Name is required.";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required.";
    }
    if (empty($class_id)) {
        $errors[] = "Class is required.";
    }

    // Reba niba email itarakoreshwa n'undi user utari uyu
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ? AND user_id != ?");
    $stmt->execute([$email, $student['user_id']]);
    if ($stmt->fetch()) {
        $errors[] = "Email already used by another user.";
    }

    if (empty($errors)) {
        try {
            $conn->beginTransaction();

            // Update users table (email na password niba bahinduye)
            if (!empty($password)) {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET email = ?, password = ? WHERE user_id = ?");
                $stmt->execute([$email, $hashedPassword, $student['user_id']]);
            } else {
                $stmt = $conn->prepare("UPDATE users SET email = ? WHERE user_id = ?");
                $stmt->execute([$email, $student['user_id']]);
            }

            // Update students table (name, email, class)
            $stmt = $conn->prepare("UPDATE students SET name = ?, email = ?, class_id = ? WHERE student_id = ?");
            $stmt->execute([$name, $email, $class_id, $student_id]);

            $conn->commit();

            $message = "Student updated successfully.";

            // Refresh data
            $stmt = $conn->prepare("SELECT s.*, u.email AS user_email, u.user_id FROM students s JOIN users u ON s.user_id = u.user_id WHERE s.student_id = ?");
            $stmt->execute([$student_id]);
            $student = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            $conn->rollBack();
            $errors[] = "Failed to update student: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="manage_students.php">Manage Students</a>
    <div>
      <a href="logout.php" class="btn btn-outline-light">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-4" style="max-width: 600px;">
    <h3>Edit Student</h3>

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

    <form method="POST" action="edit_student.php?id=<?= $student_id ?>">
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" id="name" name="name" class="form-control" required value="<?= htmlspecialchars($_POST['name'] ?? $student['name']) ?>" />
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" class="form-control" required value="<?= htmlspecialchars($_POST['email'] ?? $student['user_email']) ?>" />
        </div>
        <div class="mb-3">
            <label for="class_id" class="form-label">Class</label>
            <select id="class_id" name="class_id" class="form-select" required>
                <option value="">-- Select Class --</option>
                <?php foreach ($classes as $class):
                    $sel = (($_POST['class_id'] ?? $student['class_id']) == $class['class_id']) ? 'selected' : ''; ?>
                    <option value="<?= $class['class_id'] ?>" <?= $sel ?>><?= htmlspecialchars($class['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Password (Leave blank to keep current)</label>
            <input type="password" id="password" name="password" class="form-control" />
        </div>
        <button type="submit" class="btn btn-primary">Update Student</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>