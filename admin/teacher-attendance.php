<?php
define('MQS_ATT', true);
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';

requireAdmin();

$pageTitle = 'Teacher Attendance - MQS-ATT';
$db = Database::getInstance();

$dateFrom = $_GET['date_from'] ?? date('Y-m-01');
$dateTo = $_GET['date_to'] ?? date('Y-m-d');
$teacherId = intval($_GET['teacher_id'] ?? 0);

$message = '';
$messageType = '';

if (isset($_GET['download_pdf']) && $_GET['download_pdf'] === '1' && $teacherId > 0) {
    require_once __DIR__ . '/../vendor/dompdf-config.php';

    $teacherInfo = $db->fetchOne("SELECT * FROM users WHERE id = ?", [$teacherId]);
    
    $records = $db->fetchAll("
        SELECT ta.*, u.name as teacher_name
        FROM teacher_attendance ta
        JOIN users u ON ta.teacher_id = u.id
        WHERE ta.teacher_id = ? AND ta.date BETWEEN ? AND ?
        ORDER BY ta.date DESC, ta.time_submitted DESC
    ", [$teacherId, $dateFrom, $dateTo]);

    $tableRows = '';
    foreach ($records as $record) {
        $adminDec = $record['admin_decision'] ?? $record['teacher_status'];
        $complaint = !empty($record['complaint']) ? htmlspecialchars($record['complaint']) : '-';
        $tableRows .= '
            <tr>
                <td>' . date('M d, Y', strtotime($record['date'])) . '</td>
                <td>' . date('h:i A', strtotime($record['time_submitted'])) . '</td>
                <td class="' . $record['teacher_status'] . '">' . ucfirst($record['teacher_status']) . '</td>
                <td class="' . $adminDec . '">' . ucfirst($adminDec) . '</td>
                <td>' . $complaint . '</td>
            </tr>';
    }

    $teacherName = htmlspecialchars($teacherInfo['name']);
    $periodFrom = date('M d, Y', strtotime($dateFrom));
    $periodTo = date('M d, Y', strtotime($dateTo));
    $generatedDate = date('F d, Y h:i A');

    $html = <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Teacher Attendance Report</title>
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
        .info-box {
            margin-bottom: 15px;
            padding: 10px;
            background: #f5f5f5;
            border-left: 3px solid #1a365d;
            font-size: 10px;
        }
        .info-box strong {
            color: #1a365d;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table th,
        table td {
            border: 1px solid #ccc;
            padding: 5px 8px;
            text-align: left;
            font-size: 9px;
        }
        table th {
            background-color: #1a365d;
            color: #fff;
            font-weight: bold;
        }
        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .present { color: #22c55e; font-weight: bold; }
        .late { color: #f59e0b; font-weight: bold; }
        .absent { color: #ef4444; font-weight: bold; }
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
        <div class="report-title">Teacher Attendance Report</div>
    </div>
    <div class="info-box">
        <strong>Teacher:</strong> {$teacherName}<br>
        <strong>Period:</strong> {$periodFrom} — {$periodTo}
    </div>
    <table>
        <thead>
            <tr>
                <th style="width: 20%;">Date</th>
                <th style="width: 15%;">Time</th>
                <th style="width: 15%;">Teacher's Status</th>
                <th style="width: 15%;">Admin Decision</th>
                <th style="width: 35%;">Complaint</th>
            </tr>
        </thead>
        <tbody>
            {$tableRows}
        </tbody>
    </table>
    <div class="footer">Generated on: {$generatedDate} | MQS-ATT System</div>
</body>
</html>
HTML;

    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    
    $filename = 'attendance_' . str_replace(' ', '_', $teacherInfo['name']) . '_' . date('Ymd') . '.pdf';
    $dompdf->stream($filename, ['Attachment' => true]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $attendanceId = intval($_POST['id'] ?? 0);
    
    if ($action === 'update_status') {
        $newStatus = $_POST['status'] ?? 'present';
        
        if ($attendanceId > 0) {
            try {
                $db->query("UPDATE teacher_attendance SET admin_decision = ? WHERE id = ?", [$newStatus, $attendanceId]);
                $message = 'Decision updated successfully';
                $messageType = 'success';
            } catch (Exception $e) {
                $message = 'Failed to update decision';
                $messageType = 'danger';
            }
        }
    }
}

$where = "WHERE ta.date BETWEEN ? AND ?";
$params = [$dateFrom, $dateTo];

if ($teacherId > 0) {
    $where .= " AND ta.teacher_id = ?";
    $params[] = $teacherId;
}

$attendanceRecords = $db->fetchAll("
    SELECT ta.*, u.name as teacher_name
    FROM teacher_attendance ta
    JOIN users u ON ta.teacher_id = u.id
    {$where}
    ORDER BY ta.date DESC, ta.time_submitted DESC
", $params);

$teachers = $db->fetchAll("SELECT * FROM users WHERE role = 'teacher' ORDER BY name");

$stats = [
    'present' => $db->fetchOne("
        SELECT COUNT(*) as count FROM teacher_attendance 
        WHERE date BETWEEN ? AND ? AND (teacher_status = 'present' OR admin_decision = 'present')
    ", [$dateFrom, $dateTo])['count'],
    'late' => $db->fetchOne("
        SELECT COUNT(*) as count FROM teacher_attendance 
        WHERE date BETWEEN ? AND ? AND (teacher_status = 'late' OR admin_decision = 'late')
    ", [$dateFrom, $dateTo])['count'],
    'absent' => $db->fetchOne("
        SELECT COUNT(*) as count FROM teacher_attendance 
        WHERE date BETWEEN ? AND ? AND (teacher_status = 'absent' OR admin_decision = 'absent')
    ", [$dateFrom, $dateTo])['count']
];
?>
<?php include_once '../includes/header.php'; ?>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2>Teacher Attendance</h2>
                    <p class="text-muted mb-0">Manage teacher personal attendance</p>
                </div>
            </div>

            <?php if ($message): ?>
                <div class="alert-custom <?php echo $messageType; ?> mb-4">
                    <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                    <span><?php echo htmlspecialchars($message); ?></span>
                </div>
            <?php endif; ?>

            <div class="data-card mb-4">
                <div class="card-header">
                    <h4><i class="fas fa-filter me-2"></i>Filters</h4>
                </div>
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Date From</label>
                            <input type="date" class="form-control" name="date_from" value="<?php echo $dateFrom; ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Date To</label>
                            <input type="date" class="form-control" name="date_to" value="<?php echo $dateTo; ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Teacher</label>
                            <select class="form-control" name="teacher_id">
                                <option value="">All Teachers</option>
                                <?php foreach ($teachers as $t): ?>
                                    <option value="<?php echo $t['id']; ?>" <?php echo $teacherId === $t['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($t['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary-custom">
                                <i class="fas fa-search me-2"></i>Filter
                            </button>
                            <?php if ($teacherId > 0): ?>
                            <a href="?date_from=<?php echo $dateFrom; ?>&date_to=<?php echo $dateTo; ?>&teacher_id=<?php echo $teacherId; ?>&download_pdf=1" class="btn btn-primary-custom ms-2">
                                <i class="fas fa-download me-2"></i>Download Report
                            </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['present']; ?></div>
                        <div class="stat-label">Approved (Present)</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon warning">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['late']; ?></div>
                        <div class="stat-label">Late</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon danger">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="stat-number"><?php echo $stats['absent']; ?></div>
                        <div class="stat-label">Absent</div>
                    </div>
                </div>
            </div>

            <div class="data-card">
                <div class="card-header">
                    <h4><i class="fas fa-list me-2"></i>Attendance Records</h4>
                </div>
                <div class="card-body">
                    <?php if ($attendanceRecords): ?>
                        <div class="table-responsive">
                            <table class="table-custom">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Timestamp</th>
                                        <th>Teacher's Name</th>
                                        <th>Teacher's Status</th>
                                        <th>Admin Decision</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($attendanceRecords as $record): ?>
                                        <tr>
                                            <td><?php echo date('M d, Y', strtotime($record['date'])); ?></td>
                                            <td><?php echo date('h:i A', strtotime($record['time_submitted'])); ?></td>
                                            <td><strong><?php echo htmlspecialchars($record['teacher_name']); ?></strong></td>
                                            <td>
                                                <?php 
                                                $teacherStatusClass = $record['teacher_status'] === 'present' ? 'success' : ($record['teacher_status'] === 'late' ? 'warning' : 'danger');
                                                ?>
                                                <span class="badge-custom <?php echo $teacherStatusClass; ?>"><?php echo ucfirst($record['teacher_status']); ?></span>
                                            </td>
                                            <td>
                                                <?php 
                                                $finalStatus = $record['admin_decision'] ?? $record['teacher_status'];
                                                $statusClass = $finalStatus === 'present' ? 'success' : ($finalStatus === 'late' ? 'warning' : 'danger');
                                                $statusLabel = $finalStatus === 'present' ? 'Approved' : ucfirst($finalStatus);
                                                ?>
                                                <span class="badge-custom <?php echo $statusClass; ?>"><?php echo $statusLabel; ?></span>
                                            </td>
                                            <td>
                                                <button class="btn-action view" data-bs-toggle="modal" data-bs-target="#attendanceModal<?php echo $record['id']; ?>" title="Review Attendance">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <div class="modal fade" id="attendanceModal<?php echo $record['id']; ?>" tabindex="-1">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">
                                                                    <i class="fas fa-user-check me-2"></i>
                                                                    Teacher Attendance Review
                                                                </h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <form method="POST">
                                                                <div class="modal-body">
                                                                    <input type="hidden" name="action" value="update_status">
                                                                    <input type="hidden" name="id" value="<?php echo $record['id']; ?>">
                                                                    
                                                                    <div class="review-card mb-4">
                                                                        <div class="row">
                                                                            <div class="col-6">
                                                                                <p class="mb-1"><strong>Teacher Name</strong></p>
                                                                                <p class="text-muted"><?php echo htmlspecialchars($record['teacher_name']); ?></p>
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <p class="mb-1"><strong>Date</strong></p>
                                                                                <p class="text-muted"><?php echo date('F d, Y', strtotime($record['date'])); ?></p>
                                                                            </div>
                                                                        </div>
                                                                        <div class="row mt-2">
                                                                            <div class="col-6">
                                                                                <p class="mb-1"><strong>Submitted At</strong></p>
                                                                                <p class="text-muted"><?php echo date('h:i A', strtotime($record['time_submitted'])); ?></p>
                                                                            </div>
                                                                            <div class="col-6">
                                                                                <p class="mb-1"><strong>Teacher's Status</strong></p>
                                                                                <span class="badge-custom <?php echo $teacherStatusClass; ?>"><?php echo ucfirst($record['teacher_status']); ?></span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    
                                                                    <?php if ($record['complaint']): ?>
                                                                        <div class="complaint-box mb-4">
                                                                            <p class="mb-2"><strong><i class="fas fa-comment-alt me-2"></i>Teacher's Reason:</strong></p>
                                                                            <p class="text-muted"><?php echo nl2br(htmlspecialchars($record['complaint'])); ?></p>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                    
                                                                    <div class="decision-section">
                                                                        <p class="mb-3"><strong><i class="fas fa-gavel me-2"></i>Make Your Decision:</strong></p>
                                                                        <div class="d-flex flex-column gap-2">
                                                                            <?php $currentDecision = $record['admin_decision'] ?? $record['teacher_status']; ?>
                                                                            <label class="decision-btn <?php echo $currentDecision === 'present' ? 'selected' : ''; ?>">
                                                                                <input type="radio" name="status" value="present" <?php echo $currentDecision === 'present' ? 'checked' : ''; ?>>
                                                                                <i class="fas fa-check-circle"></i> Approve (Present)
                                                                            </label>
                                                                            <label class="decision-btn warning <?php echo $currentDecision === 'late' ? 'selected' : ''; ?>">
                                                                                <input type="radio" name="status" value="late" <?php echo $currentDecision === 'late' ? 'checked' : ''; ?>>
                                                                                <i class="fas fa-clock"></i> Mark as Late
                                                                            </label>
                                                                            <label class="decision-btn danger <?php echo $currentDecision === 'absent' ? 'selected' : ''; ?>">
                                                                                <input type="radio" name="status" value="absent" <?php echo $currentDecision === 'absent' ? 'checked' : ''; ?>>
                                                                                <i class="fas fa-times-circle"></i> Mark as Absent
                                                                            </label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                    <button type="submit" class="btn btn-primary-custom">
                                                                        <i class="fas fa-save me-2"></i>Save Decision
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-user-check"></i>
                            <h4>No Records</h4>
                            <p>No teacher attendance records found for the selected filters</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

<script>
document.querySelectorAll('.decision-btn input[type="radio"]').forEach(function(radio) {
    radio.addEventListener('change', function() {
        var modal = this.closest('.modal');
        modal.querySelectorAll('.decision-btn').forEach(function(label) {
            label.classList.remove('selected');
        });
        this.closest('.decision-btn').classList.add('selected');
    });
});
</script>

<?php include_once '../includes/footer.php'; ?>