<?php
define('MQS_ATT', true);
date_default_timezone_set('Africa/Lagos');
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';

requireTeacher();

$pageTitle = 'My Attendance - MQS-ATT';
$db = Database::getInstance();

$teacherId = $_SESSION['user_id'];
$message = '';
$messageType = '';

$todayDate = date('Y-m-d');

$todayRecord = $db->fetchOne("
    SELECT * FROM teacher_attendance 
    WHERE teacher_id = ? AND date = ?
", [$teacherId, $todayDate]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'submit') {
        if ($todayRecord) {
            header("Location: my-attendance.php?error=1&msg=" . urlencode("You have already submitted today's attendance. Try this tomorrow."));
            exit;
        }
        
        $currentTime = date('H:i');
        $hour = (int)date('H');
        $minute = (int)date('i');
        $timeInMinutes = $hour * 60 + $minute;
        
        $sixAM = 6 * 60;
        $eightTwentyAM = 8 * 60 + 20;
        $nineAM = 9 * 60;
        
        if ($timeInMinutes < $eightTwentyAM) {
            $teacher_status = 'present';
            $motivation = '';
        } elseif ($timeInMinutes < $nineAM) {
            $teacher_status = 'late';
            $motivation = 'You attended late today please come early tomorrow';
        } else {
            $teacher_status = 'absent';
            $motivation = "You're too late, this will affected you monthly allowance";
        }
        
        $complaint = trim($_POST['complaint'] ?? '');
        
        $db->query("
            INSERT INTO teacher_attendance (teacher_id, date, teacher_status, complaint, time_submitted)
            VALUES (?, ?, ?, ?, NOW())
        ", [$teacherId, $todayDate, $teacher_status, $complaint]);
        
        if ($motivation) {
            header("Location: my-attendance.php?success=1&status=" . $teacher_status . "&msg=" . urlencode($motivation));
            exit;
        } else {
            header("Location: my-attendance.php?success=1&status=" . $teacher_status);
            exit;
        }
    }
}

if (isset($_GET['error'])) {
    $message = $_GET['msg'] ?? 'You have already submitted today\'s attendance. Try this tomorrow.';
    $messageType = 'danger';
} elseif (isset($_GET['success'])) {
    $status = $_GET['status'] ?? 'present';
    $motivation = $_GET['msg'] ?? '';
    
    $messageType = $status === 'present' ? 'success' : ($status === 'late' ? 'warning' : 'danger');
    
    if ($status === 'present') {
        $message = 'Attendance submitted successfully as PRESENT';
    } elseif ($status === 'late') {
        $message = 'Attendance submitted automatically as LATE. ' . $motivation;
    } else {
        $message = $motivation;
    }
}

$recentAttendance = $db->fetchAll("
    SELECT * FROM teacher_attendance
    WHERE teacher_id = ?
    ORDER BY date DESC
    LIMIT 30
", [$teacherId]);

$totalPresent = 0;
$totalLate = 0;
$totalAbsent = 0;
foreach ($recentAttendance as $r) {
    if ($r['teacher_status'] === 'present') $totalPresent++;
    elseif ($r['teacher_status'] === 'late') $totalLate++;
    elseif ($r['teacher_status'] === 'absent') $totalAbsent++;
}
?>
<?php include_once '../includes/header.php'; ?>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2>My Attendance</h2>
                    <p class="text-muted mb-0">Submit your daily attendance</p>
                </div>
            </div>

            <?php if ($message): ?>
                <div class="alert-custom <?php echo $messageType; ?> mb-4">
                    <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                    <span><?php echo htmlspecialchars($message); ?></span>
                </div>
            <?php endif; ?>

            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="stat-number"><?php echo $totalPresent; ?></div>
                        <div class="stat-label">Present</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon warning">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-number"><?php echo $totalLate; ?></div>
                        <div class="stat-label">Late</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card">
                        <div class="stat-icon danger">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="stat-number"><?php echo $totalAbsent; ?></div>
                        <div class="stat-label">Absent</div>
                    </div>
                </div>
            </div>

            <div class="data-card mb-4">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-calendar-check me-2"></i>Submit Today's Attendance</h4>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Date: <strong><?php echo date('F d, Y'); ?></strong></p>
                    <p class="text-muted mb-3">Current Time: <strong><?php echo date('h:i A'); ?></strong></p>
                    
                    <?php if ($todayRecord): ?>
                        <div class="alert-custom info mb-3">
                            <i class="fas fa-info-circle"></i>
                            <span>You have already submitted attendance for today. You can update it below.</span>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <input type="hidden" name="action" value="submit">
                        
                        <div class="mb-4">
                            <?php 
                            $displayStatus = $todayRecord['teacher_status'] ?? 'auto';
                            $displayClass = $displayStatus === 'present' ? 'success' : ($displayStatus === 'late' ? 'warning' : ($displayStatus === 'absent' ? 'danger' : 'success'));
                            ?>
                            <label class="form-label fw-bold mb-2">Your Status (Auto-Detected)</label>
                            <div class="status-buttons">
                                <div class="status-btn <?php echo $displayClass; ?> full active" id="status_display">
                                    <i class="fas fa-<?php echo $displayStatus === 'late' ? 'clock' : ($displayStatus === 'absent' ? 'times' : 'check'); ?>"></i> 
                                    <span id="status_text"><?php echo $todayRecord ? ucfirst($todayRecord['teacher_status']) . ' (Submitted)' : 'System will detect based on time'; ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">
                                <i class="fas fa-exclamation-triangle me-2 text-warning"></i>
                                Reason (Optional)
                            </label>
                            <textarea class="form-control" name="complaint" rows="4" placeholder="Add any notes if needed..."><?php echo htmlspecialchars($todayRecord['complaint'] ?? ''); ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary-custom btn-lg">
                            <i class="fas fa-save me-2"></i>Submit Attendance
                        </button>
                    </form>
                </div>
            </div>

            <div class="data-card">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-history me-2"></i>My Attendance History</h4>
                </div>
                <div class="card-body">
                    <?php if ($recentAttendance): ?>
                        <div class="table-responsive">
                            <table class="table-custom">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>My Status</th>
                                        <th>Admin Decision</th>
                                        <th>Time</th>
                                        <th>Complaint</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentAttendance as $record): ?>
                                        <tr>
                                            <td><?php echo date('M d, Y', strtotime($record['date'])); ?></td>
                                            <td>
                                                <?php 
                                                $statusClass = $record['teacher_status'] === 'present' ? 'success' : ($record['teacher_status'] === 'late' ? 'warning' : 'danger');
                                                ?>
                                                <span class="badge-custom <?php echo $statusClass; ?>"><?php echo ucfirst($record['teacher_status']); ?></span>
                                            </td>
                                            <td>
                                                <?php 
                                                $adminDecision = $record['admin_decision'] ?? $record['teacher_status'];
                                                $adminClass = $adminDecision === 'present' ? 'success' : ($adminDecision === 'late' ? 'warning' : 'danger');
                                                $adminLabel = $adminDecision === 'present' ? 'Approved' : ucfirst($adminDecision);
                                                ?>
                                                <span class="badge-custom <?php echo $adminClass; ?>"><?php echo $adminLabel; ?></span>
                                            </td>
                                            <td><?php echo date('h:i A', strtotime($record['time_submitted'])); ?></td>
                                            <td><?php echo htmlspecialchars($record['complaint'] ?? '-'); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-calendar-check"></i>
                            <h4>No Records</h4>
                            <p>You haven't submitted any attendance yet</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

<script>
    function updateStatusDisplay() {
        var now = new Date();
        var hours = now.getHours();
        var minutes = now.getMinutes();
        var timeInMinutes = hours * 60 + minutes;
        
        var statusBtn = document.getElementById('status_display');
        var statusText = document.getElementById('status_text');
        
        if (timeInMinutes < 500) {
            statusBtn.className = 'status-btn present full active';
            statusText.textContent = 'Present (Before 8:20 AM)';
        } else if (timeInMinutes < 540) {
            statusBtn.className = 'status-btn late full active';
            statusText.textContent = 'Late (8:20 AM - 8:59 AM)';
        } else {
            statusBtn.className = 'status-btn absent full active';
            statusText.textContent = 'Absent (9:00 AM onwards)';
        }
    }
    
    setInterval(updateStatusDisplay, 1000);
    updateStatusDisplay();
</script>

<?php include_once '../includes/footer.php'; ?>