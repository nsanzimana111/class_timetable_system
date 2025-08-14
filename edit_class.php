<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require 'db.php';

// Reba niba ID yatanzwe
if (!isset($_GET['id'])) {
    header("Location: manage_classes.php");
    exit;
}

$class_id = $_GET['id'];
$message = '';

// Shaka class
$stmt = $conn->prepare("SELECT * FROM classes WHERE class_id = ?");
$stmt->execute([$class_id]);
$class = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$class) {
    $message = "Class not found!";
} elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];

    if (!empty($name)) {
        $stmt = $conn->prepare("UPDATE classes SET name = ? WHERE class_id = ?");
        $stmt->execute([$name, $class_id]);
        $message = "Class updated successfully!";
        // Refresh data
        $stmt = $conn->prepare("SELECT * FROM classes WHERE class_id = ?");
        $stmt->execute([$class_id]);
        $class = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $message = "Please enter a class name.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Class</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h3>Edit Class</h3>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($class): ?>
        <form method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Class Name:</label>
                <input type="text" name="name" id="name" class="form-control" value="<?= htmlspecialchars($class['name']) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Class</button>
            <a href="manage_classes.php" class="btn btn-secondary">Back</a>
        </form>
    <?php endif; ?>
</div>

</body>
</html>