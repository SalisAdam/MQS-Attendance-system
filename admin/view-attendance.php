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
    require_once __DIR__ . '/../vendor/dompdf-config.php';

    $rowHtml = '';
    foreach ($students as $student) {
        $statusClass = strtolower($student['status']);
        $statusLabel = ucfirst($student['status']);
        $remarks = !empty($student['remarks']) ? htmlspecialchars($student['remarks']) : '-';
        $rowHtml .= '<tr>' .
            '<td>' . htmlspecialchars($student['student_id'] ?? 'N/A') . '</td>' .
            '<td>' . htmlspecialchars($student['name']) . '</td>' .
            '<td>' . ucfirst(htmlspecialchars($student['gender'])) . '</td>' .
            '<td class="' . $statusClass . '">' . $statusLabel . '</td>' .
            '<td>' . $remarks . '</td>' .
        '</tr>';
    }

    $presentCount = count(array_filter($students, fn($s) => $s['status'] === 'present'));
    $absentCount = count(array_filter($students, fn($s) => $s['status'] === 'absent'));
    $lateCount = count(array_filter($students, fn($s) => $s['status'] === 'late'));
    $sickCount = count(array_filter($students, fn($s) => $s['status'] === 'sick'));
    $totalCount = count($students);

    $reportDate = date('F d, Y', strtotime($attendance['date']));
    $reportDay = htmlspecialchars($attendance['day']);
    $reportClass = htmlspecialchars($attendance['class_name']);
    $reportTeacher = htmlspecialchars($attendance['teacher_name']);
    $reportTime = date('h:i A', strtotime($attendance['time_submitted']));
    $generatedDate = date('F d, Y h:i A');

    $html = <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Attendance Report</title>
    <style>
        @page {
            margin: 20mm 15mm 20mm 15mm;
        }
        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 10px;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #1a365d;
        }
        .school-name {
            font-size: 16px;
            font-weight: bold;
            color: #1a365d;
            margin: 0 0 3px 0;
        }
        .subheading {
            font-size: 11px;
            color: #555;
            margin: 0 0 3px 0;
        }
        .report-title {
            font-size: 13px;
            font-weight: bold;
            color: #1a365d;
            margin: 8px 0 0 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .info-table {
            width: 100%;
            margin-bottom: 12px;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 4px 8px;
            border: 1px solid #ddd;
            font-size: 10px;
        }
        .info-table td.label {
            font-weight: bold;
            background: #f5f5f5;
            width: 20%;
            color: #1a365d;
        }
        .info-table td.value {
            width: 30%;
        }
        table.attendance {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.attendance th,
        table.attendance td {
            border: 1px solid #ccc;
            padding: 6px 8px;
            text-align: left;
            font-size: 10px;
        }
        table.attendance th {
            background-color: #1a365d;
            color: #fff;
            font-weight: bold;
        }
        table.attendance tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .present { color: #28a745; font-weight: bold; }
        .absent { color: #dc3545; font-weight: bold; }
        .late { color: #e67e22; font-weight: bold; }
        .sick { color: #17a2b8; font-weight: bold; }
        .summary {
            margin-top: 15px;
            padding: 10px;
            background: #f5f5f5;
            border: 1px solid #ddd;
            font-size: 10px;
        }
        .summary strong {
            color: #1a365d;
        }
        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 9px;
            color: #888;
            border-top: 1px solid #ddd;
            padding-top: 8px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="school-name">MU'ASSASAH QUR'ANIC SCHOOL, DAMATURU</div>
        <div class="subheading">Sabon Pegi, Yobe State</div>
        <div class="report-title">Attendance Report</div>
    </div>
    <table class="info-table">
        <tr>
            <td class="label">Date</td>
            <td class="value">{$reportDate}</td>
            <td class="label">Day</td>
            <td class="value">{$reportDay}</td>
        </tr>
        <tr>
            <td class="label">Class</td>
            <td class="value">{$reportClass}</td>
            <td class="label">Time Submitted</td>
            <td class="value">{$reportTime}</td>
        </tr>
        <tr>
            <td class="label">Teacher</td>
            <td class="value" colspan="3">{$reportTeacher}</td>
        </tr>
    </table>
    <table class="attendance">
        <thead>
            <tr>
                <th style="width: 15%;">Student ID</th>
                <th style="width: 35%;">Name</th>
                <th style="width: 15%;">Gender</th>
                <th style="width: 15%;">Status</th>
                <th style="width: 20%;">Remarks</th>
            </tr>
        </thead>
        <tbody>
            {$rowHtml}
        </tbody>
    </table>
    <div class="summary">
        <strong>Summary:</strong>
        Present: {$presentCount} | Absent: {$absentCount} | Late: {$lateCount} | Sick: {$sickCount} | Total: {$totalCount}
    </div>
    <div class="footer">Generated on: {$generatedDate}</div>
</body>
</html>
HTML;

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