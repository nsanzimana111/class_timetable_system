<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require 'db.php';
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        nav.navbar {
            box-shadow: 0 3px 10px rgba(0,0,0,0.12);
            background: #2a9d8f !important; /* tealish */
            animation: slideDown 0.6s ease forwards;
        }
        @keyframes slideDown {
            0% {transform: translateY(-100%); opacity: 0;}
            100% {transform: translateY(0); opacity: 1;}
        }
        .welcome-msg {
            font-weight: 600;
            font-size: 1.25rem;
            color: #ffffff;
            animation: fadeIn 1.2s ease forwards;
        }
        @keyframes fadeIn {
            0% {opacity: 0;}
            100% {opacity: 1;}
        }

        .btn-custom {
            background: #264653; /* dark blue/green */
            border: none;
            color: #e9c46a; /* warm yellow */
            font-weight: 600;
            padding: 25px 0;
            font-size: 1.3rem;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(38,70,83,0.4);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            width: 100%;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 1.2px;
        }
        .btn-custom:hover, .btn-custom:focus {
            background: #2a9d8f; /* lighter teal */
            box-shadow: 0 10px 25px rgba(42,157,143,0.7);
            transform: translateY(-7px) scale(1.07);
            color: #f4a261; /* orange highlight */
            text-decoration: none;
        }
        .btn-custom i {
            font-size: 2.2rem;
            color: #f4a261;
            transition: color 0.3s ease;
        }
        .btn-custom:hover i {
            color: #e76f51; /* deeper orange on hover */
        }

        .container {
            padding-top: 40px;
            padding-bottom: 60px;
            flex-grow: 1;
        }

        h2 {
            color: #264653;
            margin-bottom: 35px;
            font-weight: 700;
            letter-spacing: 2px;
            text-align: center;
            font-size: 2.8rem;
            text-transform: uppercase;
        }

        /* Responsive Grid for bigger buttons with spacing */
        .row.g-4 > [class*="col-"] {
            margin-bottom: 30px;
        }
        @media (max-width: 768px) {
            .btn-custom {
                font-size: 1.15rem;
                padding: 22px 0;
                border-radius: 12px;
            }
            .btn-custom i {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand fs-4 fw-bold" href="#">Admin Dashboard</a>
    <div class="d-flex align-items-center">
      <span class="welcome-msg me-4">Welcome: Admin  [<?= htmlspecialchars($username) ?>]</span>
      <a href="logout.php" class="btn btn-outline-light btn-sm d-flex align-items-center gap-1">
        Logout <i class="bi bi-box-arrow-right"></i>
      </a>
    </div>
  </div>
</nav>

<div class="container">
    <h2>Class timetable Management dashboard</h2>
    <div class="row g-4">
        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
            <a href="manage_users.php" class="btn btn-custom">
                <i class="bi bi-people-fill"></i> Manage Users
            </a>
        </div>
        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
            <a href="manage_students.php" class="btn btn-custom">
                <i class="bi bi-person-badge-fill"></i> Manage Students
            </a>
        </div>
        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
            <a href="manage_teachers.php" class="btn btn-custom">
                <i class="bi bi-person-workspace"></i> Manage Teachers
            </a>
        </div>
        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
            <a href="manage_subjects.php" class="btn btn-custom">
                <i class="bi bi-journal-bookmark-fill"></i> Manage Subjects
            </a>
        </div>

        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
            <a href="manage_classes.php" class="btn btn-custom">
                <i class="bi bi-building"></i> Manage Classes
            </a>
        </div>
        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
            <a href="manage_classrooms.php" class="btn btn-custom">
                <i class="bi bi-door-open-fill"></i> Manage Classrooms
            </a>
        </div>
        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
            <a href="manage_timetable.php" class="btn btn-custom">
                <i class="bi bi-calendar3-event-fill"></i> Manage Timetable
            </a>
        </div>
        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
            <a href="manage_tasks.php" class="btn btn-custom">
                <i class="bi bi-list-task"></i> Manage Tasks
            </a>
        </div>

        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
            <a href="view_student_reports_to_admin.php" class="btn btn-custom">
                <i class="bi bi-file-earmark-text-fill"></i>view Students report about teacher
            </a>
        </div>
        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
            <a href="view_teacher_report.php" class="btn btn-custom">
                <i class="bi bi-file-earmark-person-fill"></i> View Teacher report
            </a>
        </div>
        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
            <a href="approve_grades.php" class="btn btn-custom">
                <i class="bi bi-check2-circle"></i> Approve Grades
            </a>
        </div>
        <div class="col-12 col-md-6 col-lg-4 col-xl-3">
            <a href="view_teacher_logs.php" class="btn btn-custom">
                <i class="bi bi-clock-history"></i> View Teacher Logs
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>