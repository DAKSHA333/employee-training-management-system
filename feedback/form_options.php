<?php
$enrollments = $conn->query(
    'SELECT e.enrollment_id, emp.name, tp.title
     FROM enrollments e
     JOIN employees emp ON e.employee_id = emp.employee_id
     JOIN schedules s ON e.schedule_id = s.schedule_id
     JOIN training_programs tp ON s.training_id = tp.training_id
     ORDER BY e.enrollment_id DESC'
);
?>
