<?php
require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/../includes/functions.php';
require_role(['Admin', 'Trainer']);
$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM training_programs WHERE training_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$program = $stmt->get_result()->fetch_assoc();
if (!$program) { header('Location: index.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['skill_category'] ?? '');
    $level = $_POST['skill_level'] ?? '';
    $duration = trim($_POST['duration'] ?? '');
    if ($title !== '' && $category !== '' && in_array($level, ['Beginner', 'Intermediate', 'Advanced'], true) && $duration !== '') {
        $stmt = $conn->prepare('UPDATE training_programs SET title = ?, skill_category = ?, skill_level = ?, duration = ? WHERE training_id = ?');
        $stmt->bind_param('ssssi', $title, $category, $level, $duration, $id);
        $stmt->execute();
        flash('success', 'Training program updated successfully.');
        header('Location: index.php');
        exit;
    }
    flash('danger', 'Please enter valid training details.');
}
$pageTitle = 'Edit Training';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="panel">
    <h1 class="page-title">Edit Training</h1>
    <form method="post" class="needs-validation" novalidate>
        <div class="row g-3">
            <div class="col-md-3"><label class="form-label">Title</label><input name="title" value="<?= h($program['title']) ?>" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label">Skill Category</label><input name="skill_category" value="<?= h($program['skill_category']) ?>" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label">Skill Level</label><select name="skill_level" class="form-select" required><?php foreach (['Beginner', 'Intermediate', 'Advanced'] as $level): ?><option <?= $program['skill_level'] === $level ? 'selected' : '' ?>><?= h($level) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-3"><label class="form-label">Duration</label><input name="duration" value="<?= h($program['duration']) ?>" class="form-control" required></div>
        </div>
        <button class="btn btn-primary mt-3">Update</button> <a href="index.php" class="btn btn-secondary mt-3">Back</a>
    </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
