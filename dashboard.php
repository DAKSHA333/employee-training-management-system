<?php
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$counts = [];
foreach ([
    'Employees' => 'employees',
    'Trainers' => 'trainers',
    'Training Programs' => 'training_programs',
    'Schedules' => 'schedules',
    'Enrollments' => 'enrollments',
    'Feedback Entries' => 'feedback'
] as $label => $table) {
    $result = $conn->query("SELECT COUNT(*) AS total FROM $table");
    $counts[$label] = $result->fetch_assoc()['total'];
}

$pageTitle = 'Dashboard | Employee Training DBMS';
require_once __DIR__ . '/includes/header.php';
?>
<h1 class="page-title">Dashboard</h1>
<p>Welcome, <?= h($_SESSION['username']) ?>. Role: <strong><?= h($_SESSION['role']) ?></strong></p>

<div class="row g-3 mb-4">
    <?php foreach ($counts as $label => $count): ?>
        <div class="col-sm-6 col-lg-4">
            <div class="stat-box">
                <div class="text-muted"><?= h($label) ?></div>
                <div class="stat-number"><?= h((string) $count) ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="panel">
    <h4>System Flow</h4>
    <p class="mb-0">
        Home -> Login -> Dashboard -> Employee, Trainer, Training, Schedule,
        Enrollment, Feedback, and Reports modules.
    </p>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
