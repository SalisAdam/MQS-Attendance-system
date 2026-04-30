<?php
define('MQS_ATT', true);
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';

requireAdmin();

$pageTitle = 'Admin Dashboard - MQS-ATT';
$db = Database::getInstance();

$stats = [
    'teachers' => $db->fetchOne("SELECT COUNT(*) as count FROM users WHERE role = 'teacher'")['count'],
    'classes' => $db->fetchOne("SELECT COUNT(*) as count FROM classes")['count'],
    'students' => $db->fetchOne("SELECT COUNT(*) as count FROM students")['count'],
    'today_attendance' => $db->fetchOne("SELECT COUNT(*) as count FROM attendance WHERE date = CURDATE()")['count'],
    'classes_assigned' => $db->fetchOne("SELECT COUNT(DISTINCT class_id) as count FROM teacher_class")['count']
];

$teacherStats = [
    'total_teachers' => $db->fetchOne("SELECT COUNT(*) as count FROM users WHERE role = 'teacher'")['count'],
    'today_present' => $db->fetchOne("SELECT COUNT(*) as count FROM teacher_attendance WHERE date = CURDATE() AND (teacher_status = 'present' OR admin_decision = 'present')")['count'],
    'today_late' => $db->fetchOne("SELECT COUNT(*) as count FROM teacher_attendance WHERE date = CURDATE() AND (teacher_status = 'late' OR admin_decision = 'late')")['count'],
    'today_absent' => $db->fetchOne("SELECT COUNT(*) as count FROM teacher_attendance WHERE date = CURDATE() AND (teacher_status = 'absent' OR admin_decision = 'absent')")['count']
];

$teacherAttendance = $db->fetchAll("
    SELECT ta.*, u.name as teacher_name
    FROM teacher_attendance ta
    JOIN users u ON ta.teacher_id = u.id
    ORDER BY ta.date DESC, ta.time_submitted DESC
    LIMIT 20
");

$todayTeacherAttendance = $db->fetchAll("
    SELECT ta.*, u.name as teacher_name
    FROM teacher_attendance ta
    JOIN users u ON ta.teacher_id = u.id
    WHERE ta.date = CURDATE()
    ORDER BY ta.time_submitted DESC
");

$pendingLate = $teacherStats['today_late'];
$pendingAbsent = $teacherStats['today_absent'];
?>
<?php include_once '../includes/header.php'; ?>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2>Dashboard</h2>
                    <p class="text-muted mb-0">Overview of attendance system</p>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon primary">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['teachers']; ?></div>
                        <div class="stat-label">Total Teachers</div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-number"><?php echo $teacherStats['today_present']; ?></div>
                        <div class="stat-label">Present Today</div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon warning">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-number"><?php echo $teacherStats['today_late']; ?></div>
                        <div class="stat-label">Late Today</div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon danger">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="stat-number"><?php echo $teacherStats['today_absent']; ?></div>
                        <div class="stat-label">Absent Today</div>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon success">
                            <i class="fas fa-school"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['classes']; ?></div>
                        <div class="stat-label">Total Classes</div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon warning">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['students']; ?></div>
                        <div class="stat-label">Total Students</div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon primary">
                            <i class="fas fa-clipboard-check"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['classes_assigned']; ?></div>
                        <div class="stat-label">Classes Assigned</div>
                    </div>
                </div>
                <div class="col-md-6 col-xl-3">
                    <div class="stat-card">
                        <div class="stat-icon info">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-number"><?php echo $teacherStats['total_teachers']; ?></div>
                        <div class="stat-label">Teachers Present</div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="data-card">
                        <div class="card-header">
                            <h4><i class="fas fa-clock me-2"></i>Recent Activity</h4>
                        </div>
                        <div class="card-body">
                            <?php
                            $recentAttendance = $db->fetchAll("
                                SELECT a.date, a.time_submitted, c.class_name, u.name as teacher_name
                                FROM attendance a
                                JOIN classes c ON a.class_id = c.id
                                JOIN users u ON a.teacher_id = u.id
                                ORDER BY a.created_at DESC
                                LIMIT 5
                            ");
                            if ($recentAttendance): ?>
                                <div class="table-responsive">
                                    <table class="table-custom">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Class</th>
                                                <th>Teacher</th>
                                                <th>Time</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recentAttendance as $record): ?>
                                                <tr>
                                                    <td><?php echo date('M d, Y', strtotime($record['date'])); ?></td>
                                                    <td><?php echo htmlspecialchars($record['class_name']); ?></td>
                                                    <td><?php echo htmlspecialchars($record['teacher_name']); ?></td>
                                                    <td><?php echo date('h:i A', strtotime($record['time_submitted'])); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="empty-state">
                                    <i class="fas fa-clipboard"></i>
                                    <h4>No Activity Yet</h4>
                                    <p>Attendance records will appear here</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="data-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4><i class="fas fa-chalkboard-teacher me-2"></i>Teacher Attendance</h4>
                            <span class="badge-custom <?php echo ($pendingLate > 0 || $pendingAbsent > 0) ? 'warning' : 'success'; ?>">
                                <?php echo count($todayTeacherAttendance); ?> Today
                            </span>
                        </div>
                        <div class="card-body">
                            <?php if ($teacherAttendance): ?>
                                <div class="table-responsive">
                                    <table class="table-custom">
                                        <thead>
                                            <tr>
                                                <th>Timestamp</th>
                                                <th>Teacher's Name</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach (array_slice($teacherAttendance, 0, 10) as $record): ?>
                                                <tr>
                                                    <td>
                                                        <?php echo date('M d', strtotime($record['date'])); ?><br>
                                                        <small class="text-muted"><?php echo date('h:i A', strtotime($record['time_submitted'])); ?></small>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($record['teacher_name']); ?></td>
                                                    <td>
                                                        <?php 
                                                        $finalStatus = $record['admin_decision'] ?? $record['teacher_status'];
                                                        $statusClass = $finalStatus === 'present' ? 'success' : ($finalStatus === 'late' ? 'warning' : 'danger');
                                                        $statusLabel = $finalStatus === 'present' ? 'Approved' : ucfirst($finalStatus);
                                                        ?>
                                                        <span class="badge-custom <?php echo $statusClass; ?>"><?php echo $statusLabel; ?></span>
                                                        <?php if ($record['complaint']): ?>
                                                            <i class="fas fa-exclamation-triangle text-warning ms-1" title="<?php echo htmlspecialchars($record['complaint']); ?>"></i>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="empty-state">
                                    <i class="fas fa-chalkboard-teacher"></i>
                                    <h4>No Records</h4>
                                    <p>Teacher attendance will appear here</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php include_once '../includes/footer.php'; ?>