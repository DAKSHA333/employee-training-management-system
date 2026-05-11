<?php
require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $enrollmentId = (int) ($_POST['enrollment_id'] ?? 0);
    $rating = (int) ($_POST['rating'] ?? 0);
    $comment = trim($_POST['comment'] ?? '');
    if ($enrollmentId > 0 && $rating >= 1 && $rating <= 5) {
        $stmt = $conn->prepare('INSERT INTO feedback (enrollment_id, rating, comment) VALUES (?, ?, ?)');
        $stmt->bind_param('iis', $enrollmentId, $rating, $comment);
        $stmt->execute();
        flash('success', 'Feedback submitted successfully.');
        header('Location: index.php');
        exit;
    }
    flash('danger', 'Please select enrollment and rating.');
}
require_once __DIR__ . '/form_options.php';
$pageTitle = 'Submit Feedback';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="panel">
    <h1 class="page-title">Submit Feedback</h1>
    <form method="post" class="needs-validation" novalidate>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Enrollment</label><select name="enrollment_id" class="form-select" required><option value="">Select</option><?php while ($e = $enrollments->fetch_assoc()): ?><option value="<?= h($e['enrollment_id']) ?>"><?= h($e['name'] . ' - ' . $e['title']) ?></option><?php endwhile; ?></select></div>
            <div class="col-md-6"><label class="form-label">Rating</label><select name="rating" class="form-select" required><option value="">Select</option><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option></select></div>
            <div class="col-12"><label class="form-label">Comment</label><textarea name="comment" class="form-control" rows="4"></textarea></div>
        </div>
        <button class="btn btn-primary mt-3">Save</button> <a href="index.php" class="btn btn-secondary mt-3">Back</a>
    </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
