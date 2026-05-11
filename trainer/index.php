<?php
require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();
$trainers = $conn->query('SELECT * FROM trainers ORDER BY trainer_id DESC');
$pageTitle = 'Trainers | Employee Training DBMS';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="page-title mb-0">Trainer Management</h1>
    <a href="add.php" class="btn btn-primary">Add Trainer</a>
</div>
<div class="table-responsive panel">
    <table class="table table-bordered table-hover mb-0">
        <thead><tr><th>ID</th><th>Name</th><th>Expertise</th><th>Email</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($row = $trainers->fetch_assoc()): ?>
            <tr>
                <td><?= h($row['trainer_id']) ?></td><td><?= h($row['name']) ?></td><td><?= h($row['expertise']) ?></td><td><?= h($row['email']) ?></td>
                <td><a class="btn btn-sm btn-warning" href="edit.php?id=<?= h($row['trainer_id']) ?>">Edit</a> <a class="btn btn-sm btn-danger" onclick="return confirm('Delete this trainer?')" href="delete.php?id=<?= h($row['trainer_id']) ?>">Delete</a></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
