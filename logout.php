<?php
session_start();
require_once __DIR__ . '/config/db.php';

$userRole = $_SESSION['user_role'] ?? '';
session_unset();
session_destroy();

if ($userRole === 'teacher') {
    header('Location: ' . BASE_PATH . '/teacher/login.php');
} else {
    header('Location: ' . BASE_PATH . '/login.php');
}
exit;