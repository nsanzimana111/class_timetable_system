<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'teacher') {
    header("Location: login.php");
    exit;
}

require 'db.php';

$teacher_id = $_SESSION['teacher_id'] ?? null;
if (!$teacher_id) {
    $stmt = $conn->prepare("SELECT teacher_id FROM teachers WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        $teacher_id = $row['teacher_id'];
        $_SESSION['teacher_id'] = $teacher_id;
    } else {
        echo "Teacher not found.";
        exit;
    }
}

$teacher_name = $_SESSION['username'] ?? 'Teacher';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Teacher Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #71b7e6, #9b59b6);
            min-height: 100vh;
            color: #fff;
        }
        .navbar {
            background-color: rgba(0,0,0,0.5);
        }
        .dashboard-container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .welcome-text {
            font-weight: 600;
            font-size: 1.8rem;
            margin-bottom: 30px;
            text-align: center;
            text-shadow: 0 2px 6px rgba(0,0,0,0.4);
        }
        .card {
            background-color: rgba(255,255,255,0.15);
            border: none;
            border-radius: 12px;
            color: #fff;
            cursor: pointer;
            transition: transform 0.3s ease, background-color 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            height: 180px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        .card:hover {
            background-color: rgba(255,255,255,0.3);
            transform: translateY(-8px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        }
        .card-icon {
            font-size: 3.5rem;
            margin-bottom: 15px;
            color: #ffd700;
            text-shadow: 0 1px 3px rgba(0,0,0,0.3);
        }
        .card-title {
            font-weight: 700;
            font-size: 1.2rem;
            text-align: center;
            color: #fff;
            user-select: none;
        }
        .logout-btn {
            border-radius: 25px;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }
        .logout-btn:hover {
            background-color: #ff4d4d !important;
            color: white !important;
        }
        @media (max-width: 768px) {
            .dashboard-container {
                margin: 20px 10px;
            }
            .card {
                height: 140px;
            }
            .card-icon {
                font-size: 2.5rem;
            }
            .card-title {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand fs-3 fw-bold" href="#">Teacher Dashboard</a>
    <div class="d-flex align-items-center gap-3">
        <span class="fs-5 text-white">Hello, <strong><?= htmlspecialchars($teacher_name) ?></strong></span>
        <a href="logout.php" class="btn btn-outline-danger logout-btn">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
  </div>
</nav>

<div class="dashboard-container">
    <div class="welcome-text">Welcome back, <?= htmlspecialchars($teacher_name) ?>!</div>

    <div class="row g-4 justify-content-center">

        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <a href="view_timetable.php" class="text-decoration-none">
                <div class="card">
                    <i class="bi bi-calendar3 card-icon"></i>
                    <div class="card-title">My Timetable</div>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <a href="write_teacher_report.php" class="text-decoration-none">
                <div class="card">
                    <i class="bi bi-journal-text card-icon"></i>
                    <div class="card-title">Write Report</div>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <a href="view_student_reports.php" class="text-decoration-none">
                <div class="card">
                    <i class="bi bi-file-earmark-text card-icon"></i>
                    <div class="card-title">View Reports</div>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <a href="add_grade.php" class="text-decoration-none">
                <div class="card">
                    <i class="bi bi-clipboard-check card-icon"></i>
                    <div class="card-title">Add Grades</div>
                </div>
            </a>
        </div>

        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <a href="view_task.php" class="text-decoration-none">
                <div class="card">
                    <i class="bi bi-list-task card-icon"></i>
                    <div class="card-title">View My Tasks</div>
                </div>
            </a>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>