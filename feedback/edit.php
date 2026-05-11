<?php
require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();
$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM feedback WHERE feedback_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$item = $stmt->get_result()->fetch_assoc();
if (!$item) { header('Location: index.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $enrollmentId = (int) ($_POST['enrollment_id'] ?? 0);
    $rating = (int) ($_POST['rating'] ?? 0);
    $comment = trim($_POST['comment'] ?? '');
    if ($enrollmentId > 0 && $rating >= 1 && $rating <= 5) {
        $stmt = $conn->prepare('UPDATE feedback SET enrollment_id = ?, rating = ?, comment = ? WHERE feedback_id = ?');
        $stmt->bind_param('iisi', $enrollmentId, $rating, $comment, $id);
        $stmt->execute();
        flash('success', 'Feedback updated successfully.');
        header('Location: index.php');
        exit;
    }
    flash('danger', 'Please select enrollment and rating.');
}
require_once __DIR__ . '/form_options.php';
$pageTitle = 'Edit Feedback';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="panel">
    <h1 class="page-title">Edit Feedback</h1>
    <form method="post" class="needs-validation" novalidate>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Enrollment</label><select name="enrollment_id" class="form-select" required><?php while ($e = $enrollments->fetch_assoc()): ?><option value="<?= h($e['enrollment_id']) ?>" <?= (int) $item['enrollment_id'] === (int) $e['enrollment_id'] ? 'selected' : '' ?>><?= h($e['name'] . ' - ' . $e['title']) ?></option><?php endwhile; ?></select></div>
            <div class="col-md-6"><label class="form-label">Rating</label><select name="rating" class="form-select" required><?php for ($i = 1; $i <= 5; $i++): ?><option value="<?= $i ?>" <?= (int) $item['rating'] === $i ? 'selected' : '' ?>><?= $i ?></option><?php endfor; ?></select></div>
            <div class="col-12"><label class="form-label">Comment</label><textarea name="comment" class="form-control" rows="4"><?= h($item['comment']) ?></textarea></div>
        </div>
        <button class="btn btn-primary mt-3">Update</button> <a href="index.php" class="btn btn-secondary mt-3">Back</a>
    </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
