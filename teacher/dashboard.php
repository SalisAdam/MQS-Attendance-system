<?php
define('MQS_ATT', true);
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';

requireTeacher();

$pageTitle = 'Teacher Dashboard - MQS-ATT';
$db = Database::getInstance();

$teacherId = $_SESSION['user_id'];

$myClasses = $db->fetchAll("
    SELECT c.*, 
           (SELECT COUNT(*) FROM students WHERE class_id = c.id) as student_count
    FROM classes c
    JOIN teacher_class tc ON c.id = tc.class_id
    WHERE tc.teacher_id = ?
    ORDER BY c.class_name
", [$teacherId]);

$todayAttendance = $db->fetchAll("
    SELECT a.*, c.class_name 
    FROM attendance a
    JOIN classes c ON a.class_id = c.id
    WHERE a.teacher_id = ? AND a.date = CURDATE()
    ORDER BY a.time_submitted DESC
", [$teacherId]);

$recentHistory = $db->fetchAll("
    SELECT a.date, c.class_name,
           (SELECT COUNT(*) FROM attendance_records WHERE attendance_id = a.id AND status = 'present') as present,
           (SELECT COUNT(*) FROM attendance_records WHERE attendance_id = a.id AND status = 'absent') as absent,
           (SELECT COUNT(*) FROM attendance_records WHERE attendance_id = a.id AND status = 'late') as late
    FROM attendance a
    JOIN classes c ON a.class_id = c.id
    WHERE a.teacher_id = ?
    ORDER BY a.date DESC
    LIMIT 10
", [$teacherId]);

$thisWeekAttendance = $db->fetchAll("
    SELECT a.date, c.class_name,
           (SELECT COUNT(*) FROM attendance_records WHERE attendance_id = a.id AND status = 'present') as present,
           (SELECT COUNT(*) FROM attendance_records WHERE attendance_id = a.id AND status = 'absent') as absent,
           (SELECT COUNT(*) FROM attendance_records WHERE attendance_id = a.id AND status = 'late') as late
    FROM attendance a
    JOIN classes c ON a.class_id = c.id
    WHERE a.teacher_id = ? AND a.date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    ORDER BY a.date DESC
", [$teacherId]);

$totalStudents = 0;
$totalPresent = 0;
$totalAbsent = 0;
$totalLate = 0;
foreach ($myClasses as $c) {
    $totalStudents += $c['student_count'];
}
foreach ($recentHistory as $r) {
    $totalPresent += $r['present'];
    $totalAbsent += $r['absent'];
    $totalLate += $r['late'];
}
$totalSessions = count($recentHistory);

$totalSick = $db->fetchOne("
    SELECT COUNT(*) as count
    FROM attendance_records ar
    JOIN attendance a ON ar.attendance_id = a.id
    WHERE a.teacher_id = ? AND ar.status = 'sick'
", [$teacherId])['count'];
?>
<?php include_once '../includes/header.php'; ?>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2>Teacher Dashboard</h2>
                    <p class="text-muted mb-0">Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="take-attendance.php" class="btn btn-success-custom">
                        <i class="fas fa-clipboard-check me-2"></i>Take Attendance
                    </a>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon primary">
                            <i class="fas fa-school"></i>
                        </div>
                        <div class="stat-number"><?php echo count($myClasses); ?></div>
                        <div class="stat-label">My Classes</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon success">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-number"><?php echo $totalStudents; ?></div>
                        <div class="stat-label">Total Students</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon warning">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="stat-number"><?php echo count($todayAttendance); ?></div>
                        <div class="stat-label">Today's Sessions</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon info">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stat-number"><?php echo $totalSessions; ?></div>
                        <div class="stat-label">This Week</div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-number"><?php echo $totalPresent; ?></div>
                        <div class="stat-label">Total Present</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon danger">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="stat-number"><?php echo $totalAbsent; ?></div>
                        <div class="stat-label">Total Absent</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon warning">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-number"><?php echo $totalLate; ?></div>
                        <div class="stat-label">Total Late</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon info">
                            <i class="fas fa-thermometer-half"></i>
                        </div>
                        <div class="stat-number"><?php echo $totalSick; ?></div>
                        <div class="stat-label">Total Sick</div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="data-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="mb-0"><i class="fas fa-school me-2"></i>My Classes</h4>
                            <a href="take-attendance.php" class="btn btn-sm btn-success-custom">
                                <i class="fas fa-plus me-1"></i>Take Attendance
                            </a>
                        </div>
                        <div class="card-body">
                            <?php if ($myClasses): ?>
                                <div class="table-responsive">
                                    <table class="table-custom">
                                        <thead>
                                            <tr>
                                                <th>Class Name</th>
                                                <th>Students</th>
                                                <th>Description</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($myClasses as $class): ?>
                                                <tr>
                                                    <td>
                                                        <strong><?php echo htmlspecialchars($class['class_name']); ?></strong>
                                                    </td>
                                                    <td><span class="badge-custom primary"><?php echo $class['student_count']; ?></span></td>
                                                    <td><?php echo htmlspecialchars($class['description'] ?? '-'); ?></td>
                                                    <td>
                                                        <a href="take-attendance.php?class_id=<?php echo $class['id']; ?>" class="btn btn-sm btn-success-custom" title="Take Attendance">
                                                            <i class="fas fa-clipboard-check"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="empty-state">
                                    <i class="fas fa-school"></i>
                                    <h4>No Classes Assigned</h4>
                                    <p>Contact admin to assign classes</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="data-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="mb-0"><i class="fas fa-history me-2"></i>Recent Attendance</h4>
                            <a href="history.php" class="btn btn-sm btn-primary-custom">
                                <i class="fas fa-eye me-1"></i>View All
                            </a>
                        </div>
                        <div class="card-body">
                            <?php if ($recentHistory): ?>
                                <div class="table-responsive">
                                    <table class="table-custom">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Class</th>
                                                <th>P</th>
                                                <th>A</th>
                                                <th>L</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recentHistory as $record): ?>
                                                <tr>
                                                    <td><?php echo date('M d', strtotime($record['date'])); ?></td>
                                                    <td><?php echo htmlspecialchars($record['class_name']); ?></td>
                                                    <td><span class="badge-custom success"><?php echo $record['present']; ?></span></td>
                                                    <td><span class="badge-custom danger"><?php echo $record['absent']; ?></span></td>
                                                    <td><span class="badge-custom warning"><?php echo $record['late']; ?></span></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="empty-state">
                                    <i class="fas fa-clipboard"></i>
                                    <h4>No Attendance Yet</h4>
                                    <p>Take attendance for your classes</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mt-2">
                <div class="col-12">
                    <div class="data-card">
                        <div class="card-header">
                            <h4 class="mb-0"><i class="fas fa-info-circle me-2"></i>Help & Support</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="help-item">
                                        <i class="fas fa-clipboard-check text-success"></i>
                                        <strong>Taking Attendance</strong>
                                        <p class="small text-muted mb-0">Select a class and mark each student as Present, Late, or Absent.</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="help-item">
                                        <i class="fas fa-history text-warning"></i>
                                        <strong>Viewing History</strong>
                                        <p class="small text-muted mb-0">Use filters to find past attendance records by date or class.</p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="help-item">
                                        <i class="fas fa-envelope text-primary"></i>
                                        <strong>Need Help?</strong>
                                        <p class="small text-muted mb-0">Contact admin for issues with student enrollment or class assignments.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

<?php include_once '../includes/footer.php'; ?>
