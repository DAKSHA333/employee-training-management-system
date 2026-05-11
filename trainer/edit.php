<?php
require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/../includes/functions.php';
require_role(['Admin']);
$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM trainers WHERE trainer_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$trainer = $stmt->get_result()->fetch_assoc();
if (!$trainer) { header('Location: index.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $expertise = trim($_POST['expertise'] ?? '');
    $email = trim($_POST['email'] ?? '');
    if ($name !== '' && $expertise !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $stmt = $conn->prepare('UPDATE trainers SET name = ?, expertise = ?, email = ? WHERE trainer_id = ?');
        $stmt->bind_param('sssi', $name, $expertise, $email, $id);
        $stmt->execute();
        flash('success', 'Trainer updated successfully.');
        header('Location: index.php');
        exit;
    }
    flash('danger', 'Please enter valid trainer details.');
}
$pageTitle = 'Edit Trainer';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="panel">
    <h1 class="page-title">Edit Trainer</h1>
    <form method="post" class="needs-validation" novalidate>
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">Name</label><input name="name" value="<?= h($trainer['name']) ?>" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Expertise</label><input name="expertise" value="<?= h($trainer['expertise']) ?>" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Email</label><input type="email" name="email" value="<?= h($trainer['email']) ?>" class="form-control" required></div>
        </div>
        <button class="btn btn-primary mt-3">Update</button> <a href="index.php" class="btn btn-secondary mt-3">Back</a>
    </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
