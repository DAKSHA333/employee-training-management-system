<?php
$employees = $conn->query('SELECT employee_id, name FROM employees ORDER BY name');
$schedules = $conn->query(
    'SELECT s.schedule_id, tp.title, s.schedule_date
     FROM schedules s
     JOIN training_programs tp ON s.training_id = tp.training_id
     ORDER BY s.schedule_date DESC'
);
?>
