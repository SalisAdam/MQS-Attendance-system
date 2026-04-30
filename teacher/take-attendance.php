<?php
define('MQS_ATT', true);
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';

requireTeacher();

$pageTitle = 'Take Attendance - MQS-ATT';
$db = Database::getInstance();

$teacherId = $_SESSION['user_id'];
$classId = intval($_GET['class_id'] ?? 0);
$attendanceDate = $_GET['date'] ?? date('Y-m-d');

$message = '';
$messageType = '';

$myClasses = $db->fetchAll("
    SELECT c.* FROM classes c
    JOIN teacher_class tc ON c.id = tc.class_id
    WHERE tc.teacher_id = ?
    ORDER BY c.class_name
", [$teacherId]);

if ($classId === 0 && !empty($myClasses)) {
    $classId = $myClasses[0]['id'];
}

$classInfo = $classId > 0 ? $db->fetchOne("SELECT * FROM classes WHERE id = ?", [$classId]) : null;

$students = $classId > 0 ? $db->fetchAll("
    SELECT s.* FROM students s
    WHERE s.class_id = ?
    ORDER BY s.name
", [$classId]) : [];

$existingAttendance = null;
if ($classId > 0 && $attendanceDate) {
    $existingAttendance = $db->fetchOne("
        SELECT * FROM attendance
        WHERE class_id = ? AND teacher_id = ? AND date = ?
    ", [$classId, $teacherId, $attendanceDate]);
}

$existingRecords = [];
if ($existingAttendance) {
    $records = $db->fetchAll("SELECT student_id, status FROM attendance_records WHERE attendance_id = ?", [$existingAttendance['id']]);
    foreach ($records as $rec) {
        $existingRecords[$rec['student_id']] = $rec['status'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $classId = intval($_POST['class_id'] ?? 0);
    $attendanceDate = $_POST['date'] ?? date('Y-m-d');
    $statusData = $_POST['status'] ?? [];

    if ($classId === 0) {
        $message = 'Please select a class';
        $messageType = 'danger';
    } else {
        $validStatuses = ['present', 'absent', 'sick', 'late'];
        $submitStudents = $db->fetchAll("
            SELECT id FROM students WHERE class_id = ? ORDER BY name
        ", [$classId]);

        if (empty($submitStudents)) {
            $message = 'No students found in this class';
            $messageType = 'danger';
        } else {
            try {
                $db->beginTransaction();

                $existing = $db->fetchOne(
                    "SELECT id FROM attendance WHERE class_id = ? AND teacher_id = ? AND date = ?",
                    [$classId, $teacherId, $attendanceDate]
                );

                $day = ucfirst(strtolower(date('l', strtotime($attendanceDate))));
                if ($existing) {
                    $db->query("DELETE FROM attendance_records WHERE attendance_id = ?", [$existing['id']]);
                    $attendanceId = $existing['id'];
                    $db->query("UPDATE attendance SET time_submitted = NOW() WHERE id = ?", [$attendanceId]);
                } else {
                    $db->query("INSERT INTO attendance (class_id, teacher_id, date, day, time_submitted) VALUES (?, ?, ?, ?, NOW())", [$classId, $teacherId, $attendanceDate, $day]);
                    $attendanceId = $db->lastInsertId();
                }

                foreach ($submitStudents as $student) {
                    $status = $statusData[$student['id']] ?? 'present';
                    if (!in_array($status, $validStatuses)) {
                        $status = 'present';
                    }
                    $db->query(
                        "INSERT INTO attendance_records (attendance_id, student_id, status) VALUES (?, ?, ?)",
                        [$attendanceId, $student['id'], $status]
                    );
                }

                $db->commit();
                $message = 'Attendance submitted successfully';
                $messageType = 'success';

                header("Location: take-attendance.php?class_id={$classId}&date={$attendanceDate}&success=1");
                exit;
            } catch (Exception $e) {
                $db->rollBack();
                $message = 'Failed to submit attendance: ' . $e->getMessage();
                $messageType = 'danger';
            }
        }
    }
}

if (isset($_GET['success'])) {
    $message = 'Attendance submitted successfully';
    $messageType = 'success';
}
?>
<?php include_once '../includes/header.php'; ?>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2>Take Attendance</h2>
                    <p class="text-muted mb-0">Mark student attendance for your classes</p>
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
                    <h4 class="mb-0"><i class="fas fa-filter me-2"></i>Select Class & Date</h4>
                </div>
                <div class="card-body">
                    <form method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Select Class</label>
                            <select class="form-control" name="class_id" onchange="this.form.submit()">
                                <option value="">Select Class</option>
                                <?php foreach ($myClasses as $c): ?>
                                    <option value="<?php echo $c['id']; ?>" <?php echo $classId === $c['id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($c['class_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Date</label>
                            <input type="date" class="form-control" name="date" value="<?php echo $attendanceDate; ?>" max="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary-custom">
                                <i class="fas fa-search me-2"></i>Load Students
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <?php if ($classId > 0): ?>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3><?php echo htmlspecialchars($classInfo['class_name'] ?? ''); ?></h3>
                        <p class="text-muted mb-0"><?php echo count($students); ?> Students | Date: <?php echo date('F d, Y', strtotime($attendanceDate)); ?></p>
                    </div>
                    <?php if ($existingAttendance): ?>
                        <span class="badge-custom success"><i class="fas fa-check-circle me-1"></i> Already Submitted</span>
                    <?php endif; ?>
                </div>

                <?php if ($students): ?>
                    <form method="POST">
                        <input type="hidden" name="class_id" value="<?php echo $classId; ?>">
                        <input type="hidden" name="date" value="<?php echo $attendanceDate; ?>">

                        <div class="data-card mb-4">
                            <div class="card-header">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h4 class="mb-0"><i class="fas fa-users me-2"></i>Mark Attendance</h4>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-sm btn-success-custom" onclick="setAllStatus('present')">All Present</button>
                                        <button type="button" class="btn btn-sm btn-sick-custom" onclick="setAllStatus('sick')">All Sick</button>
                                        <button type="button" class="btn btn-sm btn-warning-custom" onclick="setAllStatus('late')">All Late</button>
                                        <button type="button" class="btn btn-sm btn-danger-custom" onclick="setAllStatus('absent')">All Absent</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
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
                                                <?php
                                                $currentStatus = $existingRecords[$student['id']] ?? 'present';
                                                ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($student['student_id'] ?? ''); ?></td>
                                                    <td><strong><?php echo htmlspecialchars($student['name']); ?></strong></td>
                                                    <td><?php echo ucfirst($student['gender'] ?? '-'); ?></td>
                                                    <td>
                                                        <div class="status-buttons">
                                                            <button type="button" class="status-btn small present <?php echo $currentStatus === 'present' ? 'active' : ''; ?>" onclick="setStatus(<?php echo $student['id']; ?>, 'present')">P</button>
                                                            <button type="button" class="status-btn small sick <?php echo $currentStatus === 'sick' ? 'active' : ''; ?>" onclick="setStatus(<?php echo $student['id']; ?>, 'sick')">S</button>
                                                            <button type="button" class="status-btn small late <?php echo $currentStatus === 'late' ? 'active' : ''; ?>" onclick="setStatus(<?php echo $student['id']; ?>, 'late')">L</button>
                                                            <button type="button" class="status-btn small absent <?php echo $currentStatus === 'absent' ? 'active' : ''; ?>" onclick="setStatus(<?php echo $student['id']; ?>, 'absent')">A</button>
                                                        </div>
                                                        <input type="hidden" name="status[<?php echo $student['id']; ?>]" value="<?php echo $currentStatus; ?>" id="status_<?php echo $student['id']; ?>">
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-3">
                            <button type="submit" class="btn btn-success-custom btn-lg">
                                <i class="fas fa-save me-2"></i>Submit Attendance
                            </button>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="data-card">
                        <div class="card-body">
                            <div class="empty-state">
                                <i class="fas fa-user-graduate"></i>
                                <h4>No Students</h4>
                                <p>No students enrolled in this class</p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="data-card">
                    <div class="card-body">
                        <div class="empty-state">
                            <i class="fas fa-hand-pointer"></i>
                            <h4>Select a Class</h4>
                            <p>Choose a class to take attendance</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
<?php include_once '../includes/footer.php'; ?>
<script>
    function setStatus(studentId, status) {
        document.getElementById('status_' + studentId).value = status;
        
        var row = document.getElementById('status_' + studentId).closest('tr');
        row.querySelectorAll('.status-btn').forEach(function(btn) {
            btn.classList.remove('active');
        });
        row.querySelector('.status-btn.' + status).classList.add('active');
    }

    function setAllStatus(status) {
        document.querySelectorAll('[name^="status["]').forEach(function(input) {
            input.value = status;
            var studentId = input.name.match(/\[(\d+)\]/)[1];
            var row = input.closest('tr');
            row.querySelectorAll('.status-btn').forEach(function(btn) {
                btn.classList.remove('active');
            });
            row.querySelector('.status-btn.' + status).classList.add('active');
        });
    }

    document.querySelector('input[name="date"]').addEventListener('change', function() {
        this.form.submit();
    });
</script>