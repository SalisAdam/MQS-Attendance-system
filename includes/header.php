<?php
if (!defined('MQS_ATT')) {
    return;
}

 $scriptPath = $_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? '';
 $isSubfolder = (strpos($scriptPath, '/teacher/') !== false || strpos($scriptPath, '/admin/') !== false);
 $base = $isSubfolder ? '..' : '.';

 $cssPath = $base . '/assets/css/style.css';
 $jsPath = $base . '/assets/js/main.js';
 $logoutPath = $base . '/logout.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle ?? 'MQS-ATT'; ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="<?php echo $cssPath; ?>" rel="stylesheet">
</head>

<body>

<!-- TOPBAR (OUTSIDE - FIXED AT TOP) -->
<div class="topbar-fixed">
    <div class="topbar-left">
        <button class="btn d-lg-none sidebar-toggle">
            <i class="fas fa-bars"></i>
        </button>
        <div class="welcome-text">
            Welcome, <strong><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?></strong>
        </div>
    </div>
    <div class="topbar-right">
        <div class="user-dropdown">
            <div class="dropdown">
                <button class="dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)); ?>
                    </div>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><span class="dropdown-item-text fw-bold"><?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?></span></li>
                    <li><span class="dropdown-item-text text-muted small"><?php echo htmlspecialchars(ucfirst($_SESSION['user_role'] ?? '')); ?></span></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="<?php echo $logoutPath; ?>">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include_once 'sidebar.php'; ?>

<!-- MAIN CONTENT -->
<div class="main-content">
    <div class="page-content">