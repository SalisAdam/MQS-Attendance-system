<?php
define('MQS_ATT', true);
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';

requireTeacher();

$pageTitle = 'Attendance History - MQS-ATT';
$db = Database::getInstance();

$teacherId = $_SESSION['user_id'];
$classId = intval($_GET['class_id'] ?? 0);
$dateFrom = $_GET['date_from'] ?? date('Y-m-01');
$dateTo = $_GET['date_to'] ?? date('Y-m-d');

$myClasses = $db->fetchAll("
    SELECT c.* FROM classes c
    JOIN teacher_class tc ON c.id = tc.class_id
    WHERE tc.teacher_id = ?
    ORDER BY c.class_name
", [$teacherId]);

$where = "WHERE a.teacher_id = ? AND a.date BETWEEN ? AND ?";
$params = [$teacherId, $dateFrom, $dateTo];

if ($classId > 0) {
    $where .= " AND a.class_id = ?";
    $params[] = $classId;
}

$history = $db->fetchAll("
    SELECT a.*, c.class_name,
           (SELECT COUNT(*) FROM attendance_records WHERE attendance_id = a.id AND status = 'present') as present,
           (SELECT COUNT(*) FROM attendance_records WHERE attendance_id = a.id AND status = 'absent') as absent,
           (SELECT COUNT(*) FROM attendance_records WHERE attendance_id = a.id AND status = 'sick') as sick,
           (SELECT COUNT(*) FROM attendance_records WHERE attendance_id = a.id AND status = 'late') as late
    FROM attendance a
    JOIN classes c ON a.class_id = c.id
    {$where}
    ORDER BY a.date DESC
    LIMIT 50
", $params);
?>
<?php include_once '../includes/header.php'; ?>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2>Attendance History</h2>
                    <p class="text-muted mb-0">View your past attendance records</p>
                </div>
            </div>

            <div class="data-card mb-4">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-filter me-2"></i>Filters</h4>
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
                            <label class="form-label">Class</label>
                            <select class="form-control" name="class_id">
                                <option value="">All Classes</option>
                                <?php foreach ($myClasses as $c): ?>
                                    <option value="<?php echo $c['id']; ?>" <?php echo $classId === $c['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($c['class_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary-custom">
                                <i class="fas fa-search me-2"></i>Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="data-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0"><i class="fas fa-list me-2"></i>Attendance Records</h4>
                    <span class="badge-custom primary"><?php echo count($history); ?> Records</span>
                </div>
                <div class="card-body">
                    <?php if ($history): ?>
                        <div class="table-responsive">
                            <table class="table-custom">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Class</th>
                                        <th>Present</th>
                                        <th>Absent</th>
                                        <th>Sick</th>
                                        <th>Late</th>
                                        <th>Total</th>
                                        <th>Time Submitted</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($history as $record): 
                                        $total = $record['present'] + $record['absent'] + $record['sick'] + $record['late'];
                                    ?>
                                        <tr>
                                            <td><?php echo date('M d, Y', strtotime($record['date'])); ?></td>
                                            <td><strong><?php echo htmlspecialchars($record['class_name']); ?></strong></td>
                                            <td><span class="badge-custom success"><?php echo $record['present']; ?></span></td>
                                            <td><span class="badge-custom danger"><?php echo $record['absent']; ?></span></td>
                                            <td><span class="badge-custom info"><?php echo $record['sick']; ?></span></td>
                                            <td><span class="badge-custom warning"><?php echo $record['late']; ?></span></td>
                                            <td><strong><?php echo $total; ?></strong></td>
                                            <td><?php echo date('h:i A', strtotime($record['time_submitted'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-history"></i>
                            <h4>No Records</h4>
                            <p>No attendance records found</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
<?php include_once '../includes/footer.php'; ?>