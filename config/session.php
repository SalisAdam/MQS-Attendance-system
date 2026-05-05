<?php
/**
 * Session Configuration
 * MQS-ATT: Primary School Attendance Management System
 */

require_once __DIR__ . '/auth.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('SESSION_TIMEOUT', 3600);

if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time'] > SESSION_TIMEOUT)) {
    session_unset();
    session_destroy();
    header('Location: ' . BASE_PATH . '/login.php?timeout=1');
    exit;
}

$_SESSION['last_activity'] = time();

function redirect($path) {
    header("Location: {$path}");
    exit;
}

function flash($key, $message = null) {
    if ($message === null) {
        return $_SESSION['flash'][$key] ?? null;
    }
    $_SESSION['flash'][$key] = $message;
}

function hasFlash($key) {
    return isset($_SESSION['flash'][$key]);
}

function clearFlash() {
    unset($_SESSION['flash']);
}