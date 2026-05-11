<?php
require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();

$employeesPerDepartment = $conn->query(
    'SELECT department, COUNT(*) AS total_employees
     FROM employees
     GROUP BY department
     ORDER BY total_employees DESC'
);

$trainingCount = $conn->query(
    'SELECT skill_category, COUNT(*) AS total_programs
     FROM training_programs
     GROUP BY skill_category
     ORDER BY total_programs DESC'
);

$attendanceReport = $conn->query(
    'SELECT tp.title, e.attendance_status, COUNT(*) AS total
     FROM enrollments e
     JOIN schedules s ON e.schedule_id = s.schedule_id
     JOIN training_programs tp ON s.training_id = tp.training_id
     GROUP BY tp.title, e.attendance_status
     ORDER BY tp.title'
);

$averageFeedback = $conn->query(
    'SELECT tp.title, ROUND(AVG(f.rating), 2) AS average_rating, COUNT(f.feedback_id) AS total_feedback
     FROM feedback f
     JOIN enrollments e ON f.enrollment_id = e.enrollment_id
     JOIN schedules s ON e.schedule_id = s.schedule_id
     JOIN training_programs tp ON s.training_id = tp.training_id
     GROUP BY tp.training_id, tp.title
     ORDER BY average_rating DESC'
);

$employeesInTraining = $conn->query(
    'SELECT tp.title, COUNT(e.enrollment_id) AS enrolled_count
     FROM training_programs tp
     LEFT JOIN schedules s ON tp.training_id = s.training_id
     LEFT JOIN enrollments e ON s.schedule_id = e.schedule_id
     GROUP BY tp.training_id, tp.title
     ORDER BY enrolled_count DESC'
);

$pageTitle = 'Reports | Employee Training DBMS';
require_once __DIR__ . '/../includes/header.php';
?>
<h1 class="page-title">Reports Module</h1>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="panel h-100">
            <h4>Employees per Department</h4>
            <table class="table table-bordered mb-0"><thead><tr><th>Department</th><th>Total</th></tr></thead><tbody>
            <?php while ($row = $employeesPerDepartment->fetch_assoc()): ?><tr><td><?= h($row['department']) ?></td><td><?= h($row['total_employees']) ?></td></tr><?php endwhile; ?>
            </tbody></table>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="panel h-100">
            <h4>Training Count by Category</h4>
            <table class="table table-bordered mb-0"><thead><tr><th>Skill Category</th><th>Total</th></tr></thead><tbody>
            <?php while ($row = $trainingCount->fetch_assoc()): ?><tr><td><?= h($row['skill_category']) ?></td><td><?= h($row['total_programs']) ?></td></tr><?php endwhile; ?>
            </tbody></table>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="panel h-100">
            <h4>Attendance Report</h4>
            <table class="table table-bordered mb-0"><thead><tr><th>Training</th><th>Attendance</th><th>Total</th></tr></thead><tbody>
            <?php while ($row = $attendanceReport->fetch_assoc()): ?><tr><td><?= h($row['title']) ?></td><td><?= h($row['attendance_status']) ?></td><td><?= h($row['total']) ?></td></tr><?php endwhile; ?>
            </tbody></table>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="panel h-100">
            <h4>Average Feedback Rating</h4>
            <table class="table table-bordered mb-0"><thead><tr><th>Training</th><th>Average Rating</th><th>Feedback Count</th></tr></thead><tbody>
            <?php while ($row = $averageFeedback->fetch_assoc()): ?><tr><td><?= h($row['title']) ?></td><td><?= h($row['average_rating']) ?></td><td><?= h($row['total_feedback']) ?></td></tr><?php endwhile; ?>
            </tbody></table>
        </div>
    </div>
    <div class="col-12">
        <div class="panel">
            <h4>Employees Enrolled in Each Training</h4>
            <table class="table table-bordered mb-0"><thead><tr><th>Training</th><th>Enrolled Employees</th></tr></thead><tbody>
            <?php while ($row = $employeesInTraining->fetch_assoc()): ?><tr><td><?= h($row['title']) ?></td><td><?= h($row['enrolled_count']) ?></td></tr><?php endwhile; ?>
            </tbody></table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
