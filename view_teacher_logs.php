<?php
session_start();
require 'db.php';

// Reba niba ari admin winjiye
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$stmt = $conn->prepare("
    SELECT ul.*, u.username AS teacher_name 
    FROM user_logs ul 
    INNER JOIN users u ON ul.user_id = u.user_id 
    WHERE u.role = 'teacher' 
    ORDER BY ul.login_time DESC
");
$stmt->execute();
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Teacher Logs</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary">Teacher Login Logs</h2>
        <a href="admin_dashboard.php" class="btn btn-outline-secondary">
            ← Back to Dashboard
        </a>
    </div>

    <?php if (count($logs) > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Teacher</th>
                        <th>Login Time</th>
                        <th>Logout Time</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs as $index => $log): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($log['teacher_name']) ?></td>
                            <td><?= $log['login_time'] ?></td>
                            <td><?= $log['logout_time'] ?? '<span class="text-danger">Still Logged In</span>' ?></td>
                            <td><?= $log['ip_address'] ?? 'N/A' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">No teacher logs found.</div>
    <?php endif; ?>
</div>

</body>
</html>