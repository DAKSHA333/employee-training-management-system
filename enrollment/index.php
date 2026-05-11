<?php
require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();
$enrollments = $conn->query(
    'SELECT e.*, emp.name AS employee_name, tp.title, s.schedule_date
     FROM enrollments e
     JOIN employees emp ON e.employee_id = emp.employee_id
     JOIN schedules s ON e.schedule_id = s.schedule_id
     JOIN training_programs tp ON s.training_id = tp.training_id
     ORDER BY e.enrollment_id DESC'
);
$pageTitle = 'Enrollments | Employee Training DBMS';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="page-title mb-0">Enrollment Module</h1>
    <a href="add.php" class="btn btn-primary">Add Enrollment</a>
</div>
<div class="table-responsive panel">
    <table class="table table-bordered table-hover mb-0">
        <thead><tr><th>ID</th><th>Employee</th><th>Training</th><th>Date</th><th>Status</th><th>Attendance</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($row = $enrollments->fetch_assoc()): ?>
            <tr>
                <td><?= h($row['enrollment_id']) ?></td><td><?= h($row['employee_name']) ?></td><td><?= h($row['title']) ?></td><td><?= h($row['schedule_date']) ?></td><td><?= h($row['status']) ?></td><td><?= h($row['attendance_status']) ?></td>
                <td><a class="btn btn-sm btn-warning" href="edit.php?id=<?= h($row['enrollment_id']) ?>">Edit</a> <a class="btn btn-sm btn-danger" onclick="return confirm('Delete this enrollment?')" href="delete.php?id=<?= h($row['enrollment_id']) ?>">Delete</a></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
