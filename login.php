<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require_once 'config/db.php';
require_once 'config/auth.php';

$auth = new Auth();

if ($auth->isLoggedIn()) {
    $auth->logout();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password';
    } else {
        $result = $auth->login($email, $password);
        if ($result['success']) {
            if ($result['role'] === 'admin') {
                header('Location: ' . BASE_PATH . '/admin/dashboard.php');
                exit;
            } else {
                header('Location: ' . BASE_PATH . '/teacher/dashboard.php');
                exit;
            }
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | MQS-ATT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <style>
        .login-card { padding: 1.5rem 2rem; }
        .login-card .brand { margin-bottom: 1rem; }
        .login-card .brand img { width: 80px; height: 80px; border-radius: 50%; border: 3px solid #1a365d; padding: 0; background: none; }
        .login-card .subtitle { margin-bottom: 1rem; }
        .login-card h3 { margin-bottom: 0.25rem; font-size: 1.25rem; }
        .mb-3 { margin-bottom: 0.75rem !important; }
        .btn-login { margin-top: 0.5rem; padding: 0.625rem; }
    </style>
</head>
<body>
    <div class="login-page">
        <div class="login-container">
            <div class="login-card fade-in">
                <div class="brand">
                    <img src="assets/images/badge.jpg" alt="MQS Logo">
                </div>
                <h3>Admin Login</h3>
                <p class="subtitle">Sign in to MQS-ATT</p>
                
                <?php if ($error): ?>
                    <div class="alert-custom danger mb-4">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_GET['timeout'])): ?>
                    <div class="alert-custom warning mb-4">
                        <i class="fas fa-clock"></i>
                        <span>Your session has expired. Please login again.</span>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-control" name="email" required placeholder="Enter your email">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" required placeholder="Enter your password">
                    </div>
                    <button type="submit" class="btn btn-primary-custom btn-login">
                        <i class="fas fa-sign-in-alt me-2"></i>Sign In
                    </button>
                </form>
                
                <a href="index.php" class="forgot-link mt-3">
                    <i class="fas fa-arrow-left me-1"></i>Back to Home
                </a>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>