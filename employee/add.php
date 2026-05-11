<?php
require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/../includes/functions.php';
require_role(['Admin']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $designation = trim($_POST['designation'] ?? '');
    if ($name !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && $department !== '' && $designation !== '') {
        $stmt = $conn->prepare('INSERT INTO employees (name, email, department, designation) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $name, $email, $department, $designation);
        $stmt->execute();
        flash('success', 'Employee added successfully.');
        header('Location: index.php');
        exit;
    }
    flash('danger', 'Please enter valid employee details.');
}
$pageTitle = 'Add Employee';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="panel">
    <h1 class="page-title">Add Employee</h1>
    <form method="post" class="needs-validation" novalidate>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Name</label><input name="name" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Department</label><input name="department" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Designation</label><input name="designation" class="form-control" required></div>
        </div>
        <button class="btn btn-primary mt-3">Save</button> <a href="index.php" class="btn btn-secondary mt-3">Back</a>
    </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
