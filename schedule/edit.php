<?php
require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/../includes/functions.php';
require_role(['Admin']);
$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM schedules WHERE schedule_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$schedule = $stmt->get_result()->fetch_assoc();
if (!$schedule) { header('Location: index.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $trainingId = (int) ($_POST['training_id'] ?? 0);
    $trainerId = (int) ($_POST['trainer_id'] ?? 0);
    $date = $_POST['schedule_date'] ?? '';
    $time = $_POST['schedule_time'] ?? '';
    $venue = trim($_POST['venue'] ?? '');
    if ($trainingId > 0 && $trainerId > 0 && $date !== '' && $time !== '' && $venue !== '') {
        $stmt = $conn->prepare('UPDATE schedules SET training_id = ?, trainer_id = ?, schedule_date = ?, schedule_time = ?, venue = ? WHERE schedule_id = ?');
        $stmt->bind_param('iisssi', $trainingId, $trainerId, $date, $time, $venue, $id);
        $stmt->execute();
        flash('success', 'Schedule updated successfully.');
        header('Location: index.php');
        exit;
    }
    flash('danger', 'Please enter valid schedule details.');
}
require_once __DIR__ . '/form_options.php';
$pageTitle = 'Edit Schedule';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="panel">
    <h1 class="page-title">Edit Schedule</h1>
    <form method="post" class="needs-validation" novalidate>
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">Training</label><select name="training_id" class="form-select" required><?php while ($p = $programs->fetch_assoc()): ?><option value="<?= h($p['training_id']) ?>" <?= (int) $schedule['training_id'] === (int) $p['training_id'] ? 'selected' : '' ?>><?= h($p['title']) ?></option><?php endwhile; ?></select></div>
            <div class="col-md-4"><label class="form-label">Trainer</label><select name="trainer_id" class="form-select" required><?php while ($t = $trainers->fetch_assoc()): ?><option value="<?= h($t['trainer_id']) ?>" <?= (int) $schedule['trainer_id'] === (int) $t['trainer_id'] ? 'selected' : '' ?>><?= h($t['name']) ?></option><?php endwhile; ?></select></div>
            <div class="col-md-4"><label class="form-label">Venue</label><input name="venue" value="<?= h($schedule['venue']) ?>" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Date</label><input type="date" name="schedule_date" value="<?= h($schedule['schedule_date']) ?>" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Time</label><input type="time" name="schedule_time" value="<?= h($schedule['schedule_time']) ?>" class="form-control" required></div>
        </div>
        <button class="btn btn-primary mt-3">Update</button> <a href="index.php" class="btn btn-secondary mt-3">Back</a>
    </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
