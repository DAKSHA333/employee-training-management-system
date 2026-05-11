<?php
require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();
$programs = $conn->query('SELECT * FROM training_programs ORDER BY training_id DESC');
$pageTitle = 'Training Programs | Employee Training DBMS';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="page-title mb-0">Training Program Module</h1>
    <a href="add.php" class="btn btn-primary">Add Training</a>
</div>
<div class="table-responsive panel">
    <table class="table table-bordered table-hover mb-0">
        <thead><tr><th>ID</th><th>Title</th><th>Skill Category</th><th>Skill Level</th><th>Duration</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($row = $programs->fetch_assoc()): ?>
            <tr>
                <td><?= h($row['training_id']) ?></td><td><?= h($row['title']) ?></td><td><?= h($row['skill_category']) ?></td><td><?= h($row['skill_level']) ?></td><td><?= h($row['duration']) ?></td>
                <td><a class="btn btn-sm btn-warning" href="edit.php?id=<?= h($row['training_id']) ?>">Edit</a> <a class="btn btn-sm btn-danger" onclick="return confirm('Delete this training program?')" href="delete.php?id=<?= h($row['training_id']) ?>">Delete</a></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
