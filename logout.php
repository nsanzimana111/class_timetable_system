NSANZIMANA EMMANUEL IS THE OWNER OF THIS PROJECT


<?php
session_start();
require 'db.php';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("UPDATE user_logs SET logout_time = NOW() WHERE user_id = ? AND logout_time IS NULL ORDER BY login_time DESC LIMIT 1");
    $stmt->execute([$user_id]);
}

session_unset();
session_destroy();

header("Location: login.php");
exit;
?>