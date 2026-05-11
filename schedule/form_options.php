<?php
$programs = $conn->query('SELECT training_id, title FROM training_programs ORDER BY title');
$trainers = $conn->query('SELECT trainer_id, name FROM trainers ORDER BY name');
?>
