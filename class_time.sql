DROP DATABASE IF EXISTS class_time;
CREATE DATABASE class_time;
USE class_time;

-- -----------------------
-- TABLE: users
-- -----------------------
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'teacher', 'student') NOT NULL DEFAULT 'student'
);

-- Hashed passwords (example bcrypt hashes)
INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@class.com', '$2y$10$z0iCn6Bzo0AmEVFEF0zqlOdPaCltRo.LYvNzBDEnU7I4WIKvWjFjm', 'admin'),
('Teacher A', 'teachera@class.com', '$2y$10$g9FScD9hA3LDtvQgxJxzUe.QXEe4IHFLQHxTb2nqMpJTkQ1T4Z.Q2', 'teacher'),
('Student A', 'studenta@class.com', '$2y$10$JwZhrRwNNPHPLibcZKjG4eLJdX4JejR8X4ya9TEQ3YDxHZAFN/WIe', 'student');

-- -----------------------
-- TABLE: teachers
-- -----------------------
CREATE TABLE teachers (
    teacher_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

INSERT INTO teachers (user_id, full_name) VALUES
(2, 'Teacher A');

-- -----------------------
-- TABLE: classes
-- -----------------------
CREATE TABLE classes (
    class_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL
);

INSERT INTO classes (name) VALUES
('Primary 1'), ('Primary 2'), ('Primary 3');

-- -----------------------
-- TABLE: classrooms
-- -----------------------
CREATE TABLE classrooms (
    classroom_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL
);

INSERT INTO classrooms (name) VALUES
('Room A'), ('Room B'), ('Room C');

-- -----------------------
-- TABLE: students
-- -----------------------
CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    class_id INT,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (class_id) REFERENCES classes(class_id) ON DELETE SET NULL
);

INSERT INTO students (user_id, name, email, class_id) VALUES
(3, 'Student A', 'studenta@class.com', 1);

-- -----------------------
-- TABLE: subjects
-- -----------------------
CREATE TABLE subjects (
    subject_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

INSERT INTO subjects (name) VALUES
('Mathematics'), ('English'), ('Science');

-- -----------------------
-- TABLE: timetable
-- -----------------------
CREATE TABLE timetable (
    timetable_id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT NOT NULL,
    subject_id INT NOT NULL,
    class_id INT NOT NULL,
    classroom_id INT NOT NULL,
    time TIME NOT NULL,
    day VARCHAR(20) NOT NULL,
    room VARCHAR(50),
    FOREIGN KEY (teacher_id) REFERENCES teachers(teacher_id),
    FOREIGN KEY (subject_id) REFERENCES subjects(subject_id),
    FOREIGN KEY (class_id) REFERENCES classes(class_id),
    FOREIGN KEY (classroom_id) REFERENCES classrooms(classroom_id)
);

INSERT INTO timetable (teacher_id, subject_id, class_id, classroom_id, time, day, room) VALUES
(1, 1, 1, 1, '08:00:00', 'Monday', 'Room A');

-- -----------------------
-- TABLE: tasks
-- -----------------------
CREATE TABLE tasks (
    task_id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT NOT NULL,
    task_title VARCHAR(255) NOT NULL,
    task_description TEXT,
    due_date DATE,
    FOREIGN KEY (teacher_id) REFERENCES teachers(teacher_id)
);

INSERT INTO tasks (teacher_id, task_title, task_description, due_date) VALUES
(1, 'Mark assignments', 'Mark all math assignments for Primary 1', '2025-07-30');

-- -----------------------
-- TABLE: student_reports
-- -----------------------
CREATE TABLE student_reports (
    student_report_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    report_text TEXT NOT NULL,
    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
);

-- -----------------------
-- TABLE: grades
-- -----------------------
CREATE TABLE grades (
    grade_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    teacher_id INT NOT NULL,
    grade VARCHAR(5) NOT NULL,
    approved BOOLEAN NOT NULL DEFAULT FALSE,
    FOREIGN KEY (student_id) REFERENCES students(student_id),
    FOREIGN KEY (subject_id) REFERENCES subjects(subject_id),
    FOREIGN KEY (teacher_id) REFERENCES teachers(teacher_id)
);

-- -----------------------
-- TABLE: user_logs
-- -----------------------
CREATE TABLE user_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    login_time DATETIME NOT NULL,
    logout_time DATETIME,
    ip_address VARCHAR(45),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);