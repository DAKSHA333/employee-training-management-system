<?php
require_once __DIR__ . '/functions.php';
start_session_if_needed();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle ?? 'Employee Training DBMS') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/dbms/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/dbms/index.php">Training DBMS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/dbms/index.php">Home</a></li>
                <?php if (is_logged_in()): ?>
                    <li class="nav-item"><a class="nav-link" href="/dbms/dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link <?= active_class('employee') ?>" href="/dbms/employee/index.php">Employees</a></li>
                    <li class="nav-item"><a class="nav-link <?= active_class('trainer') ?>" href="/dbms/trainer/index.php">Trainers</a></li>
                    <li class="nav-item"><a class="nav-link <?= active_class('training') ?>" href="/dbms/training/index.php">Training</a></li>
                    <li class="nav-item"><a class="nav-link <?= active_class('schedule') ?>" href="/dbms/schedule/index.php">Schedule</a></li>
                    <li class="nav-item"><a class="nav-link <?= active_class('enrollment') ?>" href="/dbms/enrollment/index.php">Enrollments</a></li>
                    <li class="nav-item"><a class="nav-link <?= active_class('feedback') ?>" href="/dbms/feedback/index.php">Feedback</a></li>
                    <li class="nav-item"><a class="nav-link <?= active_class('reports') ?>" href="/dbms/reports/index.php">Reports</a></li>
                    <li class="nav-item"><a class="nav-link" href="/dbms/logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="/dbms/login.php">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="container py-4">
    <?php foreach (get_flashes() as $message): ?>
        <div class="alert alert-<?= h($message['type']) ?> alert-dismissible fade show" role="alert">
            <?= h($message['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endforeach; ?>
    <?php if (isset($_GET['error']) && $_GET['error'] === 'unauthorized'): ?>
        <div class="alert alert-warning">You do not have permission to access that page.</div>
    <?php endif; ?>
