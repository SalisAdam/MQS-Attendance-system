<?php
define('MQS_ATT', true);
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';

requireAdmin();

$pageTitle = 'View Attendance - MQS-ATT';
$db = Database::getInstance();

$attendanceId = intval($_GET['id'] ?? 0);

if ($attendanceId === 0) {
    header('Location: reports.php');
    exit;
}

$attendance = $db->fetchOne("
    SELECT a.*, c.class_name, u.name as teacher_name
    FROM attendance a
    JOIN classes c ON a.class_id = c.id
    JOIN users u ON a.teacher_id = u.id
    WHERE a.id = ?
", [$attendanceId]);

if (!$attendance) {
    header('Location: reports.php');
    exit;
}

$students = $db->fetchAll("
    SELECT ar.*, s.name, s.student_id, s.gender
    FROM attendance_records ar
    JOIN students s ON ar.student_id = s.id
    WHERE ar.attendance_id = ?
    ORDER BY s.name
", [$attendanceId]);

if (isset($_GET['download']) && $_GET['download'] === 'pdf') {
    require_once __DIR__ . '/../vendor/dompdf/autoload.inc.php';

    $fontPath = realpath(__DIR__ . '/../vendor/dompdf/vendor/dompdf/dompdf/lib/fonts/DejaVuSans.ttf');
    if ($fontPath) {
        $fontPath = str_replace('\\', '/', $fontPath);
    }

    $html = <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Attendance Report</title>
    <style>
        @font-face {
            font-family: 'DejaVu Sans';
            font-style: normal;
            font-weight: normal;
            src: url('file://{$fontPath}') format('truetype');
        }
        body { font-family: 'DejaVu Sans', sans-serif; margin: 40px; }
        .header { text-align: center; margin-bottom: 30px; }
        .school-name { font-size: 24px; font-weight: bold; margin-bottom: 5px; }
        .school-name.arabic { direction: rtl; unicode-bidi: embed; }
        .subheading { font-size: 16px; margin-bottom: 20px; }
        .info { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f0f0f0; }
        .present { color: green; }
        .absent { color: red; }
        .late { color: orange; }
        .footer { margin-top: 30px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <div class="school-name">MU'ASSASAH QUR'ANIC SCHOOL, DAMATURU</div>
        <div class="subheading">SABON PEGI, YOBE STATE</div>
        <p>ATTENDANCE REPORT</p>
    </div>
    <div class="info">
        <p><strong>Date:</strong> {{DATE}}</p>
        <p><strong>Class:</strong> {{CLASS}}</p>
        <p><strong>Teacher:</strong> {{TEACHER}}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>Student ID</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            {{ROWS}}
        </tbody>
    </table>
    <div class="info" style="margin-top: 20px;">
        <p><strong>Summary:</strong></p>
        <p>Present: {{PRESENT}} | Absent: {{ABSENT}} | Late: {{LATE}} | Total: {{TOTAL}}</p>
    </div>
    <div class="footer">
        <p>Generated on: {{GENERATED}}</p>
    </div>
</body>
</html>
HTML;

    $rowHtml = '';
    foreach ($students as $student) {
        $statusClass = htmlspecialchars(strtolower($student['status']));
        $statusLabel = htmlspecialchars(ucfirst($student['status']));
        $rowHtml .= '<tr>' .
            '<td>' . htmlspecialchars($student['student_id'] ?? 'N/A') . '</td>' .
            '<td>' . htmlspecialchars($student['name']) . '</td>' .
            '<td>' . htmlspecialchars(ucfirst($student['gender'])) . '</td>' .
            '<td class="' . $statusClass . '">' . $statusLabel . '</td>' .
        '</tr>';
    }

    $presentCount = count(array_filter($students, fn($s) => $s['status'] === 'present'));
    $absentCount = count(array_filter($students, fn($s) => $s['status'] === 'absent'));
    $lateCount = count(array_filter($students, fn($s) => $s['status'] === 'late'));
    $totalCount = count($students);

    $html = str_replace([
        '{{DATE}}',
        '{{CLASS}}',
        '{{TEACHER}}',
        '{{ROWS}}',
        '{{PRESENT}}',
        '{{ABSENT}}',
        '{{LATE}}',
        '{{TOTAL}}',
        '{{GENERATED}}'
    ], [
        date('F d, Y', strtotime($attendance['date'])),
        htmlspecialchars($attendance['class_name']),
        htmlspecialchars($attendance['teacher_name']),
        $rowHtml,
        $presentCount,
        $absentCount,
        $lateCount,
        $totalCount,
        date('F d, Y h:i A')
    ], $html);

    $dompdf = new Dompdf\Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $dompdf->stream('attendance_report_' . $attendanceId . '.pdf', ['Attachment' => true]);
    exit;
}
?>
<?php include_once '../includes/header.php'; ?>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2>View Attendance</h2>
                    <p class="text-muted mb-0">Attendance details for <?php echo htmlspecialchars($attendance['class_name']); ?></p>
                </div>
                <div class="d-flex gap-2">
                    <a href="?id=<?php echo $attendanceId; ?>&download=pdf" class="btn btn-primary-custom" target="_blank">
                        <i class="fas fa-download me-2"></i>Download PDF
                    </a>
                </div>
            </div>

            <div class="data-card mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <p class="text-muted mb-1">Day</p>
                            <h5><?php echo htmlspecialchars($attendance['day']); ?></h5>
                        </div>
                        <div class="col-md-3">
                            <p class="text-muted mb-1">Date</p>
                            <h5><?php echo date('F d, Y', strtotime($attendance['date'])); ?></h5>
                        </div>
                        <div class="col-md-3">
                            <p class="text-muted mb-1">Class</p>
                            <h5><?php echo htmlspecialchars($attendance['class_name']); ?></h5>
                        </div>
                        <div class="col-md-3">
                            <p class="text-muted mb-1">Teacher</p>
                            <h5><?php echo htmlspecialchars($attendance['teacher_name']); ?></h5>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-3">
                            <p class="text-muted mb-1">Time Submitted</p>
                            <h5><?php echo date('h:i A', strtotime($attendance['time_submitted'])); ?></h5>
                        </div>
                    </div>
                </div>
            </div>

            <div class="data-card">
                <div class="card-body">
                    <?php if ($students): ?>
                        <div class="table-responsive">
                            <table class="table-custom">
                                <thead>
                                    <tr>
                                        <th>Student ID</th>
                                        <th>Name</th>
                                        <th>Gender</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($students as $student): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($student['student_id'] ?? 'N/A'); ?></td>
                                            <td><?php echo htmlspecialchars($student['name']); ?></td>
                                            <td><?php echo ucfirst($student['gender']); ?></td>
                                            <td>
                                                <?php 
                                                $statusClass = $student['status'] === 'present' ? 'success' : ($student['status'] === 'absent' ? 'danger' : 'warning');
                                                ?>
                                                <span class="badge-custom <?php echo $statusClass; ?>"><?php echo ucfirst($student['status']); ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-users"></i>
                            <h4>No Students</h4>
                            <p>No students found in this attendance record</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

<?php include_once '../includes/footer.php'; ?>