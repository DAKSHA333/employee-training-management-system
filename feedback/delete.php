<?php
require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();
$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare('DELETE FROM feedback WHERE feedback_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
flash('success', 'Feedback deleted successfully.');
header('Location: index.php');
exit;
?>
