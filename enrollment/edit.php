<?php
require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/../includes/functions.php';
require_role(['Admin']);
$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare('SELECT * FROM enrollments WHERE enrollment_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$enrollment = $stmt->get_result()->fetch_assoc();
if (!$enrollment) { header('Location: index.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employeeId = (int) ($_POST['employee_id'] ?? 0);
    $scheduleId = (int) ($_POST['schedule_id'] ?? 0);
    $status = $_POST['status'] ?? 'Pending';
    $attendance = $_POST['attendance_status'] ?? 'Not Marked';
    if ($employeeId > 0 && $scheduleId > 0) {
        $stmt = $conn->prepare('UPDATE enrollments SET employee_id = ?, schedule_id = ?, status = ?, attendance_status = ? WHERE enrollment_id = ?');
        $stmt->bind_param('iissi', $employeeId, $scheduleId, $status, $attendance, $id);
        $stmt->execute();
        flash('success', 'Enrollment updated successfully.');
        header('Location: index.php');
        exit;
    }
    flash('danger', 'Please select valid enrollment details.');
}
require_once __DIR__ . '/form_options.php';
$pageTitle = 'Edit Enrollment';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="panel">
    <h1 class="page-title">Edit Enrollment</h1>
    <form method="post" class="needs-validation" novalidate>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Employee</label><select name="employee_id" class="form-select" required><?php while ($e = $employees->fetch_assoc()): ?><option value="<?= h($e['employee_id']) ?>" <?= (int) $enrollment['employee_id'] === (int) $e['employee_id'] ? 'selected' : '' ?>><?= h($e['name']) ?></option><?php endwhile; ?></select></div>
            <div class="col-md-6"><label class="form-label">Schedule</label><select name="schedule_id" class="form-select" required><?php while ($s = $schedules->fetch_assoc()): ?><option value="<?= h($s['schedule_id']) ?>" <?= (int) $enrollment['schedule_id'] === (int) $s['schedule_id'] ? 'selected' : '' ?>><?= h($s['title'] . ' - ' . $s['schedule_date']) ?></option><?php endwhile; ?></select></div>
            <div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select"><?php foreach (['Pending', 'Approved', 'Completed', 'Cancelled'] as $status): ?><option <?= $enrollment['status'] === $status ? 'selected' : '' ?>><?= h($status) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-6"><label class="form-label">Attendance Status</label><select name="attendance_status" class="form-select"><?php foreach (['Not Marked', 'Present', 'Absent'] as $attendance): ?><option <?= $enrollment['attendance_status'] === $attendance ? 'selected' : '' ?>><?= h($attendance) ?></option><?php endforeach; ?></select></div>
        </div>
        <button class="btn btn-primary mt-3">Update</button> <a href="index.php" class="btn btn-secondary mt-3">Back</a>
    </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
