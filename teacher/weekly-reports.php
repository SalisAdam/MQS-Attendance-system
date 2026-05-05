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
    require_once __DIR__ . '/../vendor/dompdf-config.php';

    $className = htmlspecialchars($classInfo['class_name'] ?? 'All Classes');
    $weekFrom = date('M d, Y', strtotime($friday));
    $weekTo = date('M d, Y', strtotime($sunday));
    $generatedDate = date('F d, Y h:i A');

    $tableRows = '';
    foreach ($reportData as $row) {
        $tableRows .= '<tr>';
        $tableRows .= '<td>' . htmlspecialchars($row['student_id']) . '</td>';
        $tableRows .= '<td><strong>' . htmlspecialchars($row['name']) . '</strong></td>';
        $tableRows .= '<td class="center">' . $row['Friday'] . '</td>';
        $tableRows .= '<td class="center">' . $row['Saturday'] . '</td>';
        $tableRows .= '<td class="center">' . $row['Sunday'] . '</td>';
        $tableRows .= '</tr>';
    }

    $html = <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Weekly Attendance Report</title>
    <style>
        @page {
            margin: 15mm 10mm 15mm 10mm;
        }
        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 9px;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 2px solid #1a365d;
        }
        .school-name {
            font-size: 14px;
            font-weight: bold;
            color: #1a365d;
            margin: 0 0 2px 0;
        }
        .subheading {
            font-size: 10px;
            color: #555;
            margin: 0 0 6px 0;
        }
        .report-title {
            font-size: 12px;
            font-weight: bold;
            color: #1a365d;
            margin: 0;
            text-transform: uppercase;
        }
        .week-info {
            text-align: center;
            font-size: 11px;
            margin: 8px 0 12px 0;
            color: #333;
        }
        table.weekly {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.weekly th,
        table.weekly td {
            border: 1px solid #ccc;
            padding: 5px 8px;
            text-align: left;
            font-size: 9px;
        }
        table.weekly th {
            background-color: #1a365d;
            color: #fff;
            font-weight: bold;
        }
        table.weekly th.center,
        table.weekly td.center {
            text-align: center;
        }
        table.weekly tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            margin-top: 15px;
            text-align: right;
            font-size: 8px;
            color: #888;
            border-top: 1px solid #ddd;
            padding-top: 6px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="school-name">MU'ASSASAH QUR'ANIC SCHOOL, DAMATURU</div>
        <div class="subheading">Sabon Pegi, Yobe State</div>
        <div class="report-title">Weekly Attendance Report</div>
    </div>
    <div class="week-info">
        <strong>{$className}</strong> — Week of {$weekFrom} to {$weekTo}
    </div>
    <table class="weekly">
        <thead>
            <tr>
                <th style="width: 15%;">Student ID</th>
                <th style="width: 40%;">Name</th>
                <th class="center" style="width: 15%;">Friday</th>
                <th class="center" style="width: 15%;">Saturday</th>
                <th class="center" style="width: 15%;">Sunday</th>
            </tr>
        </thead>
        <tbody>
            {$tableRows}
        </tbody>
    </table>
    <div class="footer">Generated on: {$generatedDate}</div>
</body>
</html>
HTML;

    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream('weekly_report_' . ($classInfo['class_name'] ?? 'all') . '.pdf');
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