<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require 'db.php';

// Reba niba ID yoherejwe
if (!isset($_GET['id'])) {
    header("Location: manage_classrooms.php");
    exit;
}

$classroom_id = $_GET['id'];
$message = '';

// Banza ubone classroom
$stmt = $conn->prepare("SELECT * FROM classrooms WHERE classroom_id = ?");
$stmt->execute([$classroom_id]);
$classroom = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$classroom) {
    $message = "Classroom not found!";
} elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];

    if (!empty($name)) {
        $stmt = $conn->prepare("UPDATE classrooms SET name = ? WHERE classroom_id = ?");
        $stmt->execute([$name, $classroom_id]);
        $message = "Classroom updated successfully!";
        // Refresh data
        $stmt = $conn->prepare("SELECT * FROM classrooms WHERE classroom_id = ?");
        $stmt->execute([$classroom_id]);
        $classroom = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $message = "Please enter a classroom name.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Classroom</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h3>Edit Classroom</h3>

    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($classroom): ?>
        <form method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Classroom Name:</label>
                <input type="text" name="name" id="name" class="form-control" value="<?= htmlspecialchars($classroom['name']) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Update Classroom</button>
            <a href="manage_classrooms.php" class="btn btn-secondary">Back</a>
        </form>
    <?php endif; ?>
</div>

</body>
</html>