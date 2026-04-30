<?php
define('MQS_ATT', true);
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';

$userRole = $_SESSION['user_role'] ?? '';
if (!isset($_SESSION['user_id']) || !in_array($userRole, ['teacher', 'admin'])) {
    header('Location: ../login.php');
    exit;
}

$pageTitle = 'Weekly Reports - MQS-ATT';
$db = Database::getInstance();

$teacherId = $_SESSION['user_id'];
$classId = intval($_GET['class_id'] ?? 0);
$weekStart = $_GET['week_start'] ?? date('Y-m-d', strtotime('last friday'));

if ($userRole === 'admin') {
    $myClasses = $db->fetchAll("SELECT * FROM classes ORDER BY class_name");
} else {
    $myClasses = $db->fetchAll("
        SELECT c.* FROM classes c
        JOIN teacher_class tc ON c.id = tc.class_id
        WHERE tc.teacher_id = ?
        ORDER BY c.class_name
    ", [$teacherId]);
}

if ($classId === 0 && !empty($myClasses)) {
    $classId = $myClasses[0]['id'];
}

$classInfo = $classId > 0 ? $db->fetchOne("SELECT * FROM classes WHERE id = ?", [$classId]) : null;

$students = $classId > 0 ? $db->fetchAll("
    SELECT s.* FROM students s
    WHERE s.class_id = ?
    ORDER BY s.name
", [$classId]) : [];

// Calculate the days: Friday, Saturday, Sunday
$friday = date('Y-m-d', strtotime('friday', strtotime($weekStart)));
$saturday = date('Y-m-d', strtotime('saturday', strtotime($weekStart)));
$sunday = date('Y-m-d', strtotime('sunday', strtotime($weekStart)));

$days = [
    'Friday' => $friday,
    'Saturday' => $saturday,
    'Sunday' => $sunday
];

// Function to get status for student on date
function getStatus($db, $classId, $studentId, $date) {
    $status = $db->fetchOne("
        SELECT ar.status FROM attendance_records ar
        JOIN attendance a ON ar.attendance_id = a.id
        WHERE a.class_id = ? AND a.date = ? AND ar.student_id = ?
    ", [$classId, $date, $studentId]);
    return $status ? strtoupper(substr($status['status'], 0, 1)) : '-';
}

$reportData = [];
if ($students) {
    foreach ($students as $student) {
        $row = [
            'student_id' => $student['student_id'],
            'name' => $student['name']
        ];
        foreach ($days as $dayName => $date) {
            $row[$dayName] = getStatus($db, $classId, $student['id'], $date);
        }
        $reportData[] = $row;
    }
}

if (isset($_GET['pdf'])) {
    require_once __DIR__ . '/../vendor/dompdf/autoload.inc.php';
    $html = '<h1 style="text-align:center;">MU\'ASSASAH QUR\'ANIC SCHOOL,DAMATURU</h1>';
    $html .= '<h2 style="text-align:center;">DON ETIBET BRANCH, YOBE STATE</h2>';
    $html .= '<h3 style="text-align:center;">Weekly Attendance Reports</h3>';
    $html .= '<h4 style="text-align:center;">' . htmlspecialchars($classInfo['class_name'] ?? '') . ' - Week of ' . date('M d, Y', strtotime($friday)) . ' to ' . date('M d, Y', strtotime($sunday)) . '</h4>';
    $html .= '<table border="1" style="width:100%; border-collapse:collapse; margin-top:20px;">';
    $html .= '<thead><tr><th style="padding:8px;">Student ID</th><th style="padding:8px;">Name</th><th style="padding:8px;">Friday</th><th style="padding:8px;">Saturday</th><th style="padding:8px;">Sunday</th></tr></thead><tbody>';
    foreach ($reportData as $row) {
        $html .= '<tr>';
        $html .= '<td style="padding:8px;">' . htmlspecialchars($row['student_id']) . '</td>';
        $html .= '<td style="padding:8px;">' . htmlspecialchars($row['name']) . '</td>';
        $html .= '<td style="padding:8px; text-align:center;">' . $row['Friday'] . '</td>';
        $html .= '<td style="padding:8px; text-align:center;">' . $row['Saturday'] . '</td>';
        $html .= '<td style="padding:8px; text-align:center;">' . $row['Sunday'] . '</td>';
        $html .= '</tr>';
    }
    $html .= '</tbody></table>';
    $html .= '<p style="text-align:left; margin-top:20px;">Generated on: ' . date('F d, Y') . '</p>';
    $dompdf = new Dompdf\Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream('weekly_report.pdf');
    exit;
}
?>
<?php include_once '../includes/header.php'; ?>

<style>
.download-report-btn {
    background: linear-gradient(135deg, #1a365d 0%, #2d4a8a 100%);
    border: none;
    color: white;
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
    box-shadow: 0 2px 4px rgba(26, 54, 93, 0.2);
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.download-report-btn:hover {
    background: linear-gradient(135deg, #2d4a8a 0%, #1a365d 100%);
    box-shadow: 0 4px 8px rgba(26, 54, 93, 0.3);
    transform: translateY(-1px);
    color: white;
}
</style>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2>Weekly Attendance Reports</h2>
                    <p class="text-muted mb-0">View weekly attendance for your classes</p>
                </div>
            </div>

            <div class="data-card mb-4">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-filter me-2"></i>Select Class & Week</h4>
                </div>
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Select Class</label>
                            <select class="form-control" name="class_id">
                                <option value="">Select Class</option>
                                <?php foreach ($myClasses as $c): ?>
                                    <option value="<?php echo $c['id']; ?>" <?php echo $classId === $c['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($c['class_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Week Start (Friday)</label>
                            <input type="date" class="form-control" name="week_start" value="<?php echo $weekStart; ?>">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary-custom" name="filtered" value="1">
                                <i class="fas fa-search me-2"></i>Filter
                            </button>
                            <?php if ($classId > 0 && isset($_GET['filtered'])): ?>
                            <a href="?pdf=1&class_id=<?php echo $classId; ?>&week_start=<?php echo $weekStart; ?>" class="download-report-btn ms-2">
                                <i class="fas fa-download me-1"></i>Download Report
                            </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

            <?php if ($classId > 0 && $students): ?>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3><?php echo htmlspecialchars($classInfo['class_name'] ?? ''); ?> - Week of <?php echo date('M d, Y', strtotime($friday)); ?> to <?php echo date('M d, Y', strtotime($sunday)); ?></h3>
                        <p class="text-muted mb-0"><?php echo count($students); ?> Students</p>
                    </div>
                </div>

                <div class="data-card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table-custom">
                                <thead>
                                    <tr>
                                        <th>Student ID</th>
                                        <th>Name</th>
                                        <th>Friday</th>
                                        <th>Saturday</th>
                                        <th>Sunday</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($reportData as $row): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                                            <td><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                                            <td><?php echo $row['Friday']; ?></td>
                                            <td><?php echo $row['Saturday']; ?></td>
                                            <td><?php echo $row['Sunday']; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php elseif ($classId > 0): ?>
                <div class="data-card">
                    <div class="card-body">
                        <div class="empty-state">
                            <i class="fas fa-user-graduate"></i>
                            <h4>No Students</h4>
                            <p>No students enrolled in this class</p>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="data-card">
                    <div class="card-body">
                        <div class="empty-state">
                            <i class="fas fa-hand-pointer"></i>
                            <h4>Select a Class</h4>
                            <p>Choose a class to view the weekly report</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
<?php include_once '../includes/footer.php'; ?>