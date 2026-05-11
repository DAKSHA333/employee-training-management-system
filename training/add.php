<?php
require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/../includes/functions.php';
require_role(['Admin', 'Trainer']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['skill_category'] ?? '');
    $level = $_POST['skill_level'] ?? '';
    $duration = trim($_POST['duration'] ?? '');
    if ($title !== '' && $category !== '' && in_array($level, ['Beginner', 'Intermediate', 'Advanced'], true) && $duration !== '') {
        $stmt = $conn->prepare('INSERT INTO training_programs (title, skill_category, skill_level, duration) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $title, $category, $level, $duration);
        $stmt->execute();
        flash('success', 'Training program added successfully.');
        header('Location: index.php');
        exit;
    }
    flash('danger', 'Please enter valid training details.');
}
$pageTitle = 'Add Training';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="panel">
    <h1 class="page-title">Add Training</h1>
    <form method="post" class="needs-validation" novalidate>
        <div class="row g-3">
            <div class="col-md-3"><label class="form-label">Title</label><input name="title" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label">Skill Category</label><input name="skill_category" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label">Skill Level</label><select name="skill_level" class="form-select" required><option value="">Select</option><option>Beginner</option><option>Intermediate</option><option>Advanced</option></select></div>
            <div class="col-md-3"><label class="form-label">Duration</label><input name="duration" class="form-control" required></div>
        </div>
        <button class="btn btn-primary mt-3">Save</button> <a href="index.php" class="btn btn-secondary mt-3">Back</a>
    </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
