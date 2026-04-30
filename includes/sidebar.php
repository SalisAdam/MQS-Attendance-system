<?php
if (!defined('MQS_ATT')) {
    return;
}

 $currentPage = basename($_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? '');
 $userRole = $_SESSION['user_role'] ?? '';
 $scriptPath = $_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? '';
 $isSubfolder = (strpos($scriptPath, '/teacher/') !== false || strpos($scriptPath, '/admin/') !== false);
 $base = $isSubfolder ? '..' : '.';
 $imgPath = $base . '/assets/images/badge.jpg';
?>
<div class="dashboard-wrapper">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <img src="<?php echo $imgPath; ?>" alt="MQS Logo">
            <span>MQS-ATT</span>
        </div>
        <nav class="sidebar-menu">
            <?php if ($userRole === 'admin'): ?>
                <a class="menu-item <?php echo $currentPage === 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
                    <i class="fas fa-home"></i>Dashboard
                </a>
                <a class="menu-item <?php echo $currentPage === 'teachers.php' ? 'active' : ''; ?>" href="teachers.php">
                    <i class="fas fa-chalkboard-teacher"></i>Manage Teachers
                </a>
                <a class="menu-item <?php echo $currentPage === 'classes.php' ? 'active' : ''; ?>" href="classes.php">
                    <i class="fas fa-school"></i>Manage Classes
                </a>
                <a class="menu-item <?php echo $currentPage === 'students.php' ? 'active' : ''; ?>" href="students.php">
                    <i class="fas fa-user-graduate"></i>Manage Students
                </a>
                <a class="menu-item <?php echo $currentPage === 'assignments.php' ? 'active' : ''; ?>" href="assignments.php">
                    <i class="fas fa-user-tag"></i>Assign Teachers
                </a>
                <a class="menu-item <?php echo $currentPage === 'reports.php' ? 'active' : ''; ?>" href="reports.php">
                    <i class="fas fa-chart-line"></i>Attendance Reports
                </a>
                <a class="menu-item <?php echo $currentPage === 'teacher-attendance.php' ? 'active' : ''; ?>" href="teacher-attendance.php">
                    <i class="fas fa-user-check"></i>Teacher Attendance
                </a>
                <a class="menu-item <?php echo $currentPage === 'manage-users.php' ? 'active' : ''; ?>" href="manage-users.php">
                    <i class="fas fa-users-cog"></i>Manage Users
                </a>
                <div class="sidebar-footer">
                    <a class="menu-item logout-btn" href="<?php echo $base; ?>/logout.php">
                        <i class="fas fa-sign-out-alt"></i>Logout
                    </a>
                </div>
            <?php elseif ($userRole === 'teacher'): ?>
                <a class="menu-item <?php echo $currentPage === 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
                    <i class="fas fa-home"></i>Dashboard
                </a>
                <a class="menu-item <?php echo $currentPage === 'my-attendance.php' ? 'active' : ''; ?>" href="my-attendance.php">
                    <i class="fas fa-user-check"></i>My Attendance
                </a>
                <a class="menu-item <?php echo $currentPage === 'take-attendance.php' ? 'active' : ''; ?>" href="take-attendance.php">
                    <i class="fas fa-clipboard-check"></i>Take Attendance
                </a>
                <a class="menu-item <?php echo $currentPage === 'history.php' ? 'active' : ''; ?>" href="history.php">
                    <i class="fas fa-history"></i>Attendance History
                </a>
                <a class="menu-item <?php echo $currentPage === 'weekly-reports.php' ? 'active' : ''; ?>" href="weekly-reports.php">
                    <i class="fas fa-calendar-week"></i>Weekly Reports
                </a>
                <div class="sidebar-footer">
                    <a class="menu-item logout-btn" href="<?php echo $base; ?>/logout.php">
                        <i class="fas fa-sign-out-alt"></i>Logout
                    </a>
                </div>
            <?php endif; ?>
        </nav>
    </aside>