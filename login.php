<?php
session_start();
require 'db.php';

$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $message = "Please fill in both email and password.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
                $stmt_log = $conn->prepare("INSERT INTO user_logs (user_id, login_time, ip_address) VALUES (?, NOW(), ?)");
                $stmt_log->execute([$user['user_id'], $ip_address]);

                switch ($user['role']) {
                    case 'admin':
                        header("Location: admin_dashboard.php");
                        exit;
                    case 'teacher':
                        header("Location: teacher_dashboard.php");
                        exit;
                    case 'student':
                        header("Location: student_dashboard.php");
                        exit;
                    default:
                        $message = "User role not recognized.";
                }
            } else {
                $message = "Invalid email or password.";
            }
        } else {
            $message = "Invalid email or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Login - Class Timetable System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Font Awesome CDN for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <style>
        body {
            background: linear-gradient(135deg, #302c35ff 0%, #b7cef5ff 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-container {
            background: #fff;
            padding: 2rem 3rem;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 400px;
        }
        .login-title {
            font-weight: 700;
            color: #2575fc;
            margin-bottom: 1.5rem;
            text-align: center;
            letter-spacing: 1px;
        }
        .form-control:focus {
            box-shadow: 0 0 8px #2575fc;
            border-color: #2575fc;
        }
        .btn-primary {
            background: #2575fc;
            border: none;
            font-weight: 600;
        }
        .btn-primary:hover {
            background: #1a52d1;
        }
        .input-group-text {
            background: #2575fc;
            color: white;
            border: none;
        }
        .alert {
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
<div class="login-container shadow">
    <h2 class="login-title"><i class="fa-solid fa-user-lock me-2"></i>Login</h2>
    <?php if ($message): ?>
        <div class="alert alert-danger d-flex align-items-center" role="alert">
            <i class="fa-solid fa-triangle-exclamation me-2"></i>
            <div><?= htmlspecialchars($message) ?></div>
        </div>
    <?php endif; ?>
    <form method="POST" action="login.php" novalidate>
        <div class="mb-3">
            <label for="email" class="form-label"><i class="fa-solid fa-envelope me-1"></i>Email address</label>
            <input type="email" class="form-control" id="email" name="email" required autofocus placeholder="Enter your email" />
        </div>
        <div class="mb-4">
            <label for="password" class="form-label"><i class="fa-solid fa-key me-1"></i>Password</label>
            <input type="password" class="form-control" id="password" name="password" required placeholder="Enter your password" />
        </div>
        <button type="submit" class="btn btn-primary w-100">
            <i class="fa-solid fa-right-to-bracket me-1"></i> Login
        </button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<h5>Myname is nsanzimana</h5>
</body>
</html>