<?php
define('MQS_ATT', true);
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';

requireAdmin();

 $pageTitle = 'Attendance Reports - MQS-ATT';
 $db = Database::getInstance();

 $dateFrom = $_GET['date_from'] ?? date('Y-m-01');
 $dateTo = $_GET['date_to'] ?? date('Y-m-d');
 $teacherId = intval($_GET['teacher_id'] ?? 0);
 $classId = intval($_GET['class_id'] ?? 0);
 $viewMode = $_GET['view'] ?? 'daily';

 $where = "WHERE a.date BETWEEN ? AND ? AND a.day IN ('Friday', 'Saturday', 'Sunday')";
 $params = [$dateFrom, $dateTo];

if ($teacherId > 0) {
     $where .= " AND a.teacher_id = ?";
     $params[] = $teacherId;
 }
if ($classId > 0) {
     $where .= " AND a.class_id = ?";
     $params[] = $classId;
 }

if ($viewMode === 'weekly') {
    $weeklyReports = $db->fetchAll("
        SELECT 
            s.name as student_name,
            s.id as student_id,
            s.student_id as student_code,
            MAX(CASE WHEN a.day = 'Friday' THEN ar.status ELSE NULL END) as friday_status,
            MAX(CASE WHEN a.day = 'Saturday' THEN ar.status ELSE NULL END) as saturday_status,
            MAX(CASE WHEN a.day = 'Sunday' THEN ar.status ELSE NULL END) as sunday_status,
            MAX(CASE WHEN a.day = 'Friday' THEN a.date ELSE NULL END) as friday_date,
            MAX(CASE WHEN a.day = 'Saturday' THEN a.date ELSE NULL END) as saturday_date,
            MAX(CASE WHEN a.day = 'Sunday' THEN a.date ELSE NULL END) as sunday_date,
            COUNT(CASE WHEN a.day = 'Friday' THEN 1 ELSE NULL END) as has_friday,
            COUNT(CASE WHEN a.day = 'Saturday' THEN 1 ELSE NULL END) as has_saturday,
            COUNT(CASE WHEN a.day = 'Sunday' THEN 1 ELSE NULL END) as has_sunday
        FROM attendance a
        JOIN attendance_records ar ON a.id = ar.attendance_id
        JOIN students s ON ar.student_id = s.id
        JOIN classes c ON s.class_id = c.id
        {$where}
        GROUP BY s.id, s.name, s.student_id
        ORDER BY s.name
    ", $params);
} else {
    $weeklyReports = null;
}

 $reports = $db->fetchAll("
     SELECT a.*, c.class_name, u.name as teacher_name,
            (SELECT COUNT(*) FROM attendance_records WHERE attendance_id = a.id AND status = 'present') as present_count,
            (SELECT COUNT(*) FROM attendance_records WHERE attendance_id = a.id AND status = 'absent') as absent_count,
            (SELECT COUNT(*) FROM attendance_records WHERE attendance_id = a.id AND status = 'sick') as sick_count,
            (SELECT COUNT(*) FROM attendance_records WHERE attendance_id = a.id AND status = 'late') as late_count
     FROM attendance a
     JOIN classes c ON a.class_id = c.id
     JOIN users u ON a.teacher_id = u.id
     {$where}
     ORDER BY a.date DESC
     LIMIT 50
 ", $params);

 $teachers = $db->fetchAll("SELECT * FROM users WHERE role = 'teacher' ORDER BY name");
 $classes = $db->fetchAll("SELECT * FROM classes ORDER BY class_name");

 $stats = $db->fetchOne("
     SELECT 
         COUNT(*) as total_records,
         SUM((SELECT COUNT(*) FROM attendance_records ar WHERE ar.attendance_id = a.id AND ar.status = 'present')) as total_present,
         SUM((SELECT COUNT(*) FROM attendance_records ar WHERE ar.attendance_id = a.id AND ar.status = 'absent')) as total_absent,
         SUM((SELECT COUNT(*) FROM attendance_records ar WHERE ar.attendance_id = a.id AND ar.status = 'sick')) as total_sick,
         SUM((SELECT COUNT(*) FROM attendance_records ar WHERE ar.attendance_id = a.id AND ar.status = 'late')) as total_late
     FROM attendance a
     {$where}
 ", $params);
?>
<?php include_once '../includes/header.php'; ?>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2>Attendance Reports</h2>
                    <p class="text-muted mb-0">View and filter attendance records</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="?view=daily&date_from=<?php echo $dateFrom; ?>&date_to=<?php echo $dateTo; ?>&teacher_id=<?php echo $teacherId; ?>&class_id=<?php echo $classId; ?>" class="btn <?php echo $viewMode === 'daily' ? 'btn-primary-custom' : 'btn-outline-secondary'; ?>">
                        <i class="fas fa-calendar-day me-2"></i>Daily View
                    </a>
                    <a href="weekly-reports.php" class="btn btn-primary-custom">
                        <i class="fas fa-calendar-week me-2"></i>Weekly Report
                    </a>
                </div>
            </div>

            <div class="data-card mb-4">
                <div class="card-header">
                    <h4><i class="fas fa-filter me-2"></i>Filters</h4>
                </div>
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Date From</label>
                            <input type="date" class="form-control" name="date_from" value="<?php echo $dateFrom; ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Date To</label>
                            <input type="date" class="form-control" name="date_to" value="<?php echo $dateTo; ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Teacher</label>
                            <select class="form-control" name="teacher_id">
                                <option value="">All Teachers</option>
                                <?php foreach ($teachers as $t): ?>
                                    <option value="<?php echo $t['id']; ?>" <?php echo $teacherId === $t['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($t['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Class</label>
                            <select class="form-control" name="class_id">
                                <option value="">All Classes</option>
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?php echo $c['id']; ?>" <?php echo $classId === $c['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($c['class_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary-custom">
                                <i class="fas fa-search me-2"></i>Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['total_present'] ?? 0; ?></div>
                        <div class="stat-label">Present</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon info">
                            <i class="fas fa-user-injured"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['total_sick'] ?? 0; ?></div>
                        <div class="stat-label">Sick</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon warning">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['total_late'] ?? 0; ?></div>
                        <div class="stat-label">Late</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <div class="stat-icon danger">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['total_absent'] ?? 0; ?></div>
                        <div class="stat-label">Absent</div>
                    </div>
                </div>
            </div>

            <div class="data-card">
                <div class="card-body">
                    <?php if ($viewMode === 'weekly' && $weeklyReports): ?>
                        <div class="table-responsive">
                            <table class="table-custom">
                                <thead>
                                    <tr>
                                        <th>Student Code</th>
                                        <th>Student Name</th>
                                        <th>Friday</th>
                                        <th>Saturday</th>
                                        <th>Sunday</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($weeklyReports as $report): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($report['student_code'] ?? 'N/A'); ?></td>
                                            <td><?php echo htmlspecialchars($report['student_name']); ?></td>
                                            <td>
                                                <?php if ($report['has_friday']): ?>
                                                    <span class="badge-custom <?php echo $report['friday_status'] === 'present' ? 'success' : ($report['friday_status'] === 'absent' ? 'danger' : 'warning'); ?>">
                                                        <?php echo ucfirst($report['friday_status']); ?>
                                                    </span>
                                                    <small class="text-muted d-block"><?php echo date('M d', strtotime($report['friday_date'])); ?></small>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($report['has_saturday']): ?>
                                                    <span class="badge-custom <?php echo $report['saturday_status'] === 'present' ? 'success' : ($report['saturday_status'] === 'absent' ? 'danger' : 'warning'); ?>">
                                                        <?php echo ucfirst($report['saturday_status']); ?>
                                                    </span>
                                                    <small class="text-muted d-block"><?php echo date('M d', strtotime($report['saturday_date'])); ?></small>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($report['has_sunday']): ?>
                                                    <span class="badge-custom <?php echo $report['sunday_status'] === 'present' ? 'success' : ($report['sunday_status'] === 'absent' ? 'danger' : 'warning'); ?>">
                                                        <?php echo ucfirst($report['sunday_status']); ?>
                                                    </span>
                                                    <small class="text-muted d-block"><?php echo date('M d', strtotime($report['sunday_date'])); ?></small>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php elseif ($viewMode === 'weekly'): ?>
                        <div class="empty-state">
                            <i class="fas fa-chart-line"></i>
                            <h4>No Weekly Records</h4>
                            <p>No attendance records found for the selected filters in the weekly view</p>
                        </div>
                    <?php elseif ($reports): ?>
                        <div class="table-responsive">
                            <table class="table-custom">
                                <thead>
                                    <tr>
                                        <th>Day</th>
                                        <th>Date</th>
                                        <th>Class</th>
                                        <th>Teacher</th>
                                        <th>Present</th>
                                        <th>Sick</th>
                                        <th>Late</th>
                                        <th>Absent</th>
                                        <th>Time</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($reports as $report): ?>
                                        <tr>
                                            <td><span class="badge-custom info"><?php echo htmlspecialchars($report['day']); ?></span></td>
                                            <td><?php echo date('M d, Y', strtotime($report['date'])); ?></td>
                                            <td><?php echo htmlspecialchars($report['class_name']); ?></td>
                                            <td><?php echo htmlspecialchars($report['teacher_name']); ?></td>
                                            <td><span class="badge-custom success"><?php echo $report['present_count']; ?></span></td>
                                            <td><span class="badge-custom info"><?php echo $report['sick_count']; ?></span></td>
                                            <td><span class="badge-custom warning"><?php echo $report['late_count']; ?></span></td>
                                            <td><span class="badge-custom danger"><?php echo $report['absent_count']; ?></span></td>
                                            <td><?php echo date('h:i A', strtotime($report['time_submitted'])); ?></td>
                                            <td class="actions">
                                                <a href="view-attendance.php?id=<?php echo $report['id']; ?>" class="btn-action view" title="View Attendance">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-chart-line"></i>
                            <h4>No Records</h4>
                            <p>No attendance records found for the selected filters</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

<?php include_once '../includes/footer.php'; ?>