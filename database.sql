DROP DATABASE IF EXISTS employee_training_db;
CREATE DATABASE employee_training_db;
USE employee_training_db;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('Admin', 'Employee', 'Trainer') NOT NULL
);

CREATE TABLE employees (
    employee_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    department VARCHAR(80) NOT NULL,
    designation VARCHAR(80) NOT NULL
);

CREATE TABLE trainers (
    trainer_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    expertise VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);

CREATE TABLE training_programs (
    training_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(120) NOT NULL,
    skill_category VARCHAR(100) NOT NULL,
    skill_level ENUM('Beginner', 'Intermediate', 'Advanced') NOT NULL,
    duration VARCHAR(50) NOT NULL
);

CREATE TABLE schedules (
    schedule_id INT AUTO_INCREMENT PRIMARY KEY,
    training_id INT NOT NULL,
    trainer_id INT NOT NULL,
    schedule_date DATE NOT NULL,
    schedule_time TIME NOT NULL,
    venue VARCHAR(120) NOT NULL,
    CONSTRAINT fk_schedule_training
        FOREIGN KEY (training_id) REFERENCES training_programs(training_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_schedule_trainer
        FOREIGN KEY (trainer_id) REFERENCES trainers(trainer_id)
        ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE enrollments (
    enrollment_id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    schedule_id INT NOT NULL,
    status ENUM('Pending', 'Approved', 'Completed', 'Cancelled') NOT NULL DEFAULT 'Pending',
    attendance_status ENUM('Present', 'Absent', 'Not Marked') NOT NULL DEFAULT 'Not Marked',
    CONSTRAINT fk_enrollment_employee
        FOREIGN KEY (employee_id) REFERENCES employees(employee_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_enrollment_schedule
        FOREIGN KEY (schedule_id) REFERENCES schedules(schedule_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    UNIQUE KEY unique_employee_schedule (employee_id, schedule_id)
);

CREATE TABLE feedback (
    feedback_id INT AUTO_INCREMENT PRIMARY KEY,
    enrollment_id INT NOT NULL UNIQUE,
    rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    CONSTRAINT fk_feedback_enrollment
        FOREIGN KEY (enrollment_id) REFERENCES enrollments(enrollment_id)
        ON UPDATE CASCADE ON DELETE CASCADE
);

INSERT INTO users (username, password_hash, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin'),
('employee', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Employee'),
('trainer', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Trainer');

INSERT INTO employees (name, email, department, designation) VALUES
('Aarav Sharma', 'aarav.sharma@example.com', 'IT', 'Software Engineer'),
('Meera Patil', 'meera.patil@example.com', 'HR', 'HR Executive'),
('Rohan Iyer', 'rohan.iyer@example.com', 'Finance', 'Analyst');

INSERT INTO trainers (name, expertise, email) VALUES
('Nisha Rao', 'SQL and Database Design', 'nisha.rao@example.com'),
('Vikram Singh', 'Python Programming', 'vikram.singh@example.com');

INSERT INTO training_programs (title, skill_category, skill_level, duration) VALUES
('Database Fundamentals', 'Database', 'Beginner', '5 days'),
('Advanced SQL Joins', 'Database', 'Intermediate', '3 days'),
('Workplace Communication', 'Soft Skills', 'Beginner', '2 days');

INSERT INTO schedules (training_id, trainer_id, schedule_date, schedule_time, venue) VALUES
(1, 1, '2026-05-20', '10:00:00', 'Lab 1'),
(2, 1, '2026-05-25', '14:00:00', 'Seminar Hall'),
(3, 2, '2026-05-28', '11:00:00', 'Room 204');

INSERT INTO enrollments (employee_id, schedule_id, status, attendance_status) VALUES
(1, 1, 'Completed', 'Present'),
(2, 1, 'Approved', 'Not Marked'),
(3, 2, 'Completed', 'Present');

INSERT INTO feedback (enrollment_id, rating, comment) VALUES
(1, 5, 'Clear examples and useful practice queries.'),
(3, 4, 'Good session with helpful join demonstrations.');
