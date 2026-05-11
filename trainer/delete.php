<?php
require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/../includes/functions.php';
require_role(['Admin']);
$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare('DELETE FROM trainers WHERE trainer_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
flash('success', 'Trainer deleted successfully.');
header('Location: index.php');
exit;
?>
