<?php
require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();

$search = trim($_GET['search'] ?? '');
if ($search !== '') {
    $like = "%$search%";
    $stmt = $conn->prepare('SELECT * FROM employees WHERE name LIKE ? OR email LIKE ? OR department LIKE ? OR designation LIKE ? ORDER BY employee_id DESC');
    $stmt->bind_param('ssss', $like, $like, $like, $like);
    $stmt->execute();
    $employees = $stmt->get_result();
} else {
    $employees = $conn->query('SELECT * FROM employees ORDER BY employee_id DESC');
}

$pageTitle = 'Employees | Employee Training DBMS';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="page-title mb-0">Employee Management</h1>
    <a href="add.php" class="btn btn-primary">Add Employee</a>
</div>
<form method="get" class="row g-2 mb-3">
    <div class="col-md-10"><input type="search" name="search" value="<?= h($search) ?>" class="form-control" placeholder="Search employee"></div>
    <div class="col-md-2"><button class="btn btn-secondary w-100">Search</button></div>
</form>
<div class="table-responsive panel">
    <table class="table table-bordered table-hover mb-0">
        <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Department</th><th>Designation</th><th>Actions</th></tr></thead>
        <tbody>
        <?php while ($row = $employees->fetch_assoc()): ?>
            <tr>
                <td><?= h($row['employee_id']) ?></td><td><?= h($row['name']) ?></td><td><?= h($row['email']) ?></td>
                <td><?= h($row['department']) ?></td><td><?= h($row['designation']) ?></td>
                <td><a class="btn btn-sm btn-warning" href="edit.php?id=<?= h($row['employee_id']) ?>">Edit</a> <a class="btn btn-sm btn-danger" onclick="return confirm('Delete this employee?')" href="delete.php?id=<?= h($row['employee_id']) ?>">Delete</a></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
