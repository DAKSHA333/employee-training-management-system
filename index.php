<?php
$pageTitle = 'Home | Employee Training DBMS';
require_once __DIR__ . '/includes/header.php';
?>
<section class="panel mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <h1 class="page-title">Employee Training Management System</h1>
            <p class="lead mb-3">
                A DBMS demonstration system for managing employees, trainers, training programs,
                schedules, enrollments, feedback, and SQL-based reports.
            </p>
            <p>
                This project focuses on relational database design, CRUD operations, validation,
                foreign key relationships, and report queries using PHP and MySQL.
            </p>
            <a href="/dbms/login.php" class="btn btn-primary">Login</a>
        </div>
        <div class="col-lg-4">
            <div class="stat-box">
                <h5>Core Modules</h5>
                <ul class="mb-0">
                    <li>Employee Management</li>
                    <li>Trainer Management</li>
                    <li>Training Scheduling</li>
                    <li>Enrollment and Feedback</li>
                    <li>Reports with Joins</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<div class="row g-3">
    <div class="col-md-4">
        <div class="panel h-100">
            <h4>About System</h4>
            <p class="mb-0">An internal company portal that records training details and demonstrates normalized tables with foreign keys.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="panel h-100">
            <h4>Features</h4>
            <p class="mb-0">Role-based login, forms, CRUD operations, validation, prepared statements, and report generation.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="panel h-100">
            <h4>Modules</h4>
            <p class="mb-0">Employees, trainers, programs, schedules, enrollments, feedback, and reports.</p>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
