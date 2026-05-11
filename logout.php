<?php
require_once __DIR__ . '/includes/functions.php';
start_session_if_needed();
session_destroy();
header('Location: /dbms/login.php');
exit;
?>
