<?php
require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/../includes/functions.php';
require_role(['Admin']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $expertise = trim($_POST['expertise'] ?? '');
    $email = trim($_POST['email'] ?? '');
    if ($name !== '' && $expertise !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = $conn->prepare('INSERT INTO trainers (name, expertise, email) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $name, $expertise, $email);
        $stmt->execute();
        flash('success', 'Trainer added successfully.');
        header('Location: index.php');
        exit;
    }
    flash('danger', 'Please enter valid trainer details.');
}
$pageTitle = 'Add Trainer';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="panel">
    <h1 class="page-title">Add Trainer</h1>
    <form method="post" class="needs-validation" novalidate>
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">Name</label><input name="name" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Expertise</label><input name="expertise" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
        </div>
        <button class="btn btn-primary mt-3">Save</button> <a href="index.php" class="btn btn-secondary mt-3">Back</a>
    </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
