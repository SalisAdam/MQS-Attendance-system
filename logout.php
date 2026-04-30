<?php
session_start();
require_once 'config/db.php';

$userRole = $_SESSION['user_role'] ?? '';
session_unset();
session_destroy();

if ($userRole === 'teacher') {
    header('Location: /MQS_ATT/teacher/login.php');
} else {
    header('Location: /MQS_ATT/login.php');
}
exit;