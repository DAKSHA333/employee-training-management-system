<?php
require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();
$feedback = $conn->query(
    'SELECT f.*, emp.name AS employee_name, tp.title
     FROM feedback f
     JOIN enrollments e ON f.enrollment_id = e.enrollment_id
     JOIN employees emp ON e.employee_id = emp.employee_id
     JOIN schedules s ON e.schedule_id = s.schedule_id
     JOIN training_programs tp ON s.training_id = tp.training_id
     ORDER BY f.feedback_id DESC'
);
$pageTitle = 'Feedback | Employee Training DBMS';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="page-title mb-0">Feedback Module</h1>
    <a href="add.php" class="btn btn-primary">Submit Feedback</a>
</div>
<div class="table-responsive panel">
    <table class="table table-bordered table-hover mb-0">
        <thead><tr><th>ID</th><th>Employee</th><th>Training</th><th>Rating</th><th>Comment</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($row = $feedback->fetch_assoc()): ?>
            <tr>
                <td><?= h($row['feedback_id']) ?></td><td><?= h($row['employee_name']) ?></td><td><?= h($row['title']) ?></td><td><?= h($row['rating']) ?>/5</td><td><?= h($row['comment']) ?></td>
                <td><a class="btn btn-sm btn-warning" href="edit.php?id=<?= h($row['feedback_id']) ?>">Edit</a> <a class="btn btn-sm btn-danger" onclick="return confirm('Delete this feedback?')" href="delete.php?id=<?= h($row['feedback_id']) ?>">Delete</a></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
