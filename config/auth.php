<?php
/**
 * Authentication Functions
 * MQS-ATT: Primary School Attendance Management System
 */

require_once __DIR__ . '/db.php';

class Auth {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function login($email, $password) {
        $sql = "SELECT * FROM users WHERE email = ? LIMIT 1";
        $user = $this->db->fetchOne($sql, [$email]);

        if (!$user) {
            return ['success' => false, 'message' => 'Invalid email or password'];
        }

        if (!password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'Invalid email or password'];
        }

$_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['logged_in'] = true;
        $_SESSION['login_time'] = time();

        return [
            'success' => true,
            'message' => 'Login successful',
            'role' => $user['role'],
            'name' => $user['name']
        ];
    }

    public function register($name, $email, $password, $role = 'teacher') {
        $sql = "SELECT id FROM users WHERE email = ?";
        $existing = $this->db->fetchOne($sql, [$email]);

        if ($existing) {
            return ['success' => false, 'message' => 'Email already registered'];
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)";
        
        try {
            $this->db->query($sql, [$name, $email, $hashedPassword, $role]);
            return ['success' => true, 'message' => 'User registered successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Registration failed'];
        }
    }

    public function logout() {
        session_unset();
        session_destroy();
        return true;
    }

    public function isLoggedIn() {
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    public function isAdmin() {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }

    public function isTeacher() {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'teacher';
    }

    public function requireAuth() {
        if (!$this->isLoggedIn()) {
            header('Location: ' . BASE_PATH . '/login.php');
            exit;
        }
    }

    public function requireAdmin() {
        $this->requireAuth();
        if (!$this->isAdmin()) {
            header('Location: ' . BASE_PATH . '/teacher/dashboard.php');
            exit;
        }
    }

    public function requireTeacher() {
        $this->requireAuth();
        if (!$this->isTeacher()) {
            header('Location: ' . BASE_PATH . '/admin/dashboard.php');
            exit;
        }
    }

    public function getUserId() {
        return $_SESSION['user_id'] ?? null;
    }

    public function getUserName() {
        return $_SESSION['user_name'] ?? null;
    }

    public function getUserRole() {
        return $_SESSION['user_role'] ?? null;
    }
}

function isLoggedIn() {
    return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function isTeacher() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'teacher';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_PATH . '/login.php');
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: ' . BASE_PATH . '/teacher/dashboard.php');
        exit;
    }
}

function requireTeacher() {
    requireLogin();
    if (!isTeacher()) {
        header('Location: ' . BASE_PATH . '/admin/dashboard.php');
        exit;
    }
}