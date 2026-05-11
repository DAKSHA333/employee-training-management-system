<?php
require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();
$schedules = $conn->query(
    'SELECT s.*, tp.title, t.name AS trainer_name
     FROM schedules s
     JOIN training_programs tp ON s.training_id = tp.training_id
     JOIN trainers t ON s.trainer_id = t.trainer_id
     ORDER BY s.schedule_date DESC'
);
$pageTitle = 'Schedules | Employee Training DBMS';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="page-title mb-0">Schedule Module</h1>
    <a href="add.php" class="btn btn-primary">Add Schedule</a>
</div>
<div class="table-responsive panel">
    <table class="table table-bordered table-hover mb-0">
        <thead><tr><th>ID</th><th>Training</th><th>Trainer</th><th>Date</th><th>Time</th><th>Venue</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($row = $schedules->fetch_assoc()): ?>
            <tr>
                <td><?= h($row['schedule_id']) ?></td><td><?= h($row['title']) ?></td><td><?= h($row['trainer_name']) ?></td>
                <td><?= h($row['schedule_date']) ?></td><td><?= h($row['schedule_time']) ?></td><td><?= h($row['venue']) ?></td>
                <td><a class="btn btn-sm btn-warning" href="edit.php?id=<?= h($row['schedule_id']) ?>">Edit</a> <a class="btn btn-sm btn-danger" onclick="return confirm('Delete this schedule?')" href="delete.php?id=<?= h($row['schedule_id']) ?>">Delete</a></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
