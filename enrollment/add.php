<?php
require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employeeId = (int) ($_POST['employee_id'] ?? 0);
    $scheduleId = (int) ($_POST['schedule_id'] ?? 0);
    $status = $_POST['status'] ?? 'Pending';
    $attendance = $_POST['attendance_status'] ?? 'Not Marked';
    if ($employeeId > 0 && $scheduleId > 0) {
        $stmt = $conn->prepare('INSERT INTO enrollments (employee_id, schedule_id, status, attendance_status) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('iiss', $employeeId, $scheduleId, $status, $attendance);
        $stmt->execute();
        flash('success', 'Enrollment added successfully.');
        header('Location: index.php');
        exit;
    }
    flash('danger', 'Please select valid enrollment details.');
}
require_once __DIR__ . '/form_options.php';
$pageTitle = 'Add Enrollment';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="panel">
    <h1 class="page-title">Add Enrollment</h1>
    <form method="post" class="needs-validation" novalidate>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Employee</label><select name="employee_id" class="form-select" required><option value="">Select</option><?php while ($e = $employees->fetch_assoc()): ?><option value="<?= h($e['employee_id']) ?>"><?= h($e['name']) ?></option><?php endwhile; ?></select></div>
            <div class="col-md-6"><label class="form-label">Schedule</label><select name="schedule_id" class="form-select" required><option value="">Select</option><?php while ($s = $schedules->fetch_assoc()): ?><option value="<?= h($s['schedule_id']) ?>"><?= h($s['title'] . ' - ' . $s['schedule_date']) ?></option><?php endwhile; ?></select></div>
            <div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select"><option>Pending</option><option>Approved</option><option>Completed</option><option>Cancelled</option></select></div>
            <div class="col-md-6"><label class="form-label">Attendance Status</label><select name="attendance_status" class="form-select"><option>Not Marked</option><option>Present</option><option>Absent</option></select></div>
        </div>
        <button class="btn btn-primary mt-3">Save</button> <a href="index.php" class="btn btn-secondary mt-3">Back</a>
    </form>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
