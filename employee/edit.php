<?php
require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/../includes/functions.php';
require_role(['Admin']);

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM employees WHERE employee_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$employee = $stmt->get_result()->fetch_assoc();
if (!$employee) { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $designation = trim($_POST['designation'] ?? '');
    if ($name !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && $department !== '' && $designation !== '') {
        $stmt = $conn->prepare('UPDATE employees SET name = ?, email = ?, department = ?, designation = ? WHERE employee_id = ?');
        $stmt->bind_param('ssssi', $name, $email, $department, $designation, $id);
        $stmt->execute();
        flash('success', 'Employee updated successfully.');
        header('Location: index.php');
        exit;
    }
    flash('danger', 'Please enter valid employee details.');
}
$pageTitle = 'Edit Employee';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="panel">
    <h1 class="page-title">Edit Employee</h1>
    <form method="post" class="needs-validation" novalidate>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Name</label><input name="name" value="<?= h($employee['name']) ?>" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" value="<?= h($employee['email']) ?>" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Department</label><input name="department" value="<?= h($employee['department']) ?>" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Designation</label><input name="designation" value="<?= h($employee['designation']) ?>" class="form-control" required></div>
        </div>
        <button class="btn btn-primary mt-3">Update</button> <a href="index.php" class="btn btn-secondary mt-3">Back</a>
    </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
