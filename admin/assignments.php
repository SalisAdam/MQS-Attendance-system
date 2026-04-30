<?php
define('MQS_ATT', true);
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';

requireAdmin();

 $pageTitle = 'Assign Teachers - MQS-ATT';
 $db = Database::getInstance();

 $message = '';
 $messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'assign') {
        $teacherId = intval($_POST['teacher_id'] ?? 0);
        $classId = intval($_POST['class_id'] ?? 0);
        
        if ($teacherId === 0 || $classId === 0) {
            $message = 'Please select both teacher and class';
            $messageType = 'danger';
        } else {
            try {
                $existing = $db->fetchOne("SELECT id FROM teacher_class WHERE teacher_id = ? AND class_id = ?", [$teacherId, $classId]);
                if ($existing) {
                    $message = 'This assignment already exists';
                    $messageType = 'danger';
                } else {
                    $db->query("INSERT INTO teacher_class (teacher_id, class_id) VALUES (?, ?)", [$teacherId, $classId]);
                    $message = 'Teacher assigned successfully';
                    $messageType = 'success';
                }
            } catch (Exception $e) {
                $message = 'Failed to assign teacher';
                $messageType = 'danger';
            }
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        if ($id > 0) {
            try {
                $db->query("DELETE FROM teacher_class WHERE id = ?", [$id]);
                $message = 'Assignment removed successfully';
                $messageType = 'success';
            } catch (Exception $e) {
                $message = 'Failed to remove assignment';
                $messageType = 'danger';
            }
        }
    } elseif ($action === 'edit') {
        $id = intval($_POST['id'] ?? 0);
        $teacherId = intval($_POST['teacher_id'] ?? 0);
        $classId = intval($_POST['class_id'] ?? 0);

        if ($teacherId === 0 || $classId === 0) {
            $message = 'Please select both teacher and class';
            $messageType = 'danger';
        } else {
            try {
                $existing = $db->fetchOne("SELECT id FROM teacher_class WHERE teacher_id = ? AND class_id = ? AND id != ?", [$teacherId, $classId, $id]);
                if ($existing) {
                    $message = 'This assignment already exists';
                    $messageType = 'danger';
                } else {
                    $db->query("UPDATE teacher_class SET teacher_id = ?, class_id = ? WHERE id = ?", [$teacherId, $classId, $id]);
                    $message = 'Assignment updated successfully';
                    $messageType = 'success';
                }
            } catch (Exception $e) {
                $message = 'Failed to update assignment';
                $messageType = 'danger';
            }
        }
    }
}

 $assignments = $db->fetchAll("
    SELECT tc.id, tc.teacher_id, tc.class_id, u.name as teacher_name, c.class_name
    FROM teacher_class tc
    JOIN users u ON tc.teacher_id = u.id
    JOIN classes c ON tc.class_id = c.id
    ORDER BY c.class_name, u.name
");
 $teachers = $db->fetchAll("SELECT * FROM users WHERE role = 'teacher' ORDER BY name");
 $classes = $db->fetchAll("SELECT * FROM classes ORDER BY class_name");
?>
<?php include_once '../includes/header.php'; ?>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2>Assign Teachers to Classes</h2>
                    <p class="text-muted mb-0">Manage teacher class assignments</p>
                </div>
                <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#assignModal">
                    <i class="fas fa-plus me-2"></i>New Assignment
                </button>
            </div>

            <?php if ($message): ?>
                <div class="alert-custom <?php echo $messageType; ?> mb-4">
                    <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                    <span><?php echo htmlspecialchars($message); ?></span>
                </div>
            <?php endif; ?>

            <div class="data-card">
                <div class="card-body">
                    <?php if ($assignments): ?>
                        <div class="table-responsive">
                            <table class="table-custom">
                                <thead>
                                    <tr>
                                        <th>Teacher</th>
                                        <th>Class</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($assignments as $assign): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($assign['teacher_name']); ?></td>
                                            <td><?php echo htmlspecialchars($assign['class_name']); ?></td>
                                            <td class="actions">
                                                <button class="btn-action edit" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $assign['id']; ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form method="POST" style="display:inline;">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $assign['id']; ?>">
                                                    <button type="submit" class="btn-action delete" data-confirm="Remove this assignment?">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-user-tag"></i>
                            <h4>No Assignments</h4>
                            <p>Assign a teacher to a class to get started</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

    <?php foreach ($assignments as $assign): ?>
    <div class="modal fade" id="editModal<?php echo $assign['id']; ?>" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Assignment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="id" value="<?php echo $assign['id']; ?>">
                        <div class="mb-3">
                            <label class="form-label">Teacher</label>
                            <select class="form-control" name="teacher_id" required>
                                <?php foreach ($teachers as $teacher): ?>
                                    <option value="<?php echo $teacher['id']; ?>" <?php echo $teacher['id'] == $assign['teacher_id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($teacher['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Class</label>
                            <select class="form-control" name="class_id" required>
                                <?php foreach ($classes as $class): ?>
                                    <option value="<?php echo $class['id']; ?>" <?php echo $class['id'] == $assign['class_id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($class['class_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary-custom">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <div class="modal fade" id="assignModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Assign Teacher to Class</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="assign">
                        <div class="mb-3">
                            <label class="form-label">Teacher</label>
                            <select class="form-control" name="teacher_id" required>
                                <option value="">Select Teacher</option>
                                <?php foreach ($teachers as $teacher): ?>
                                    <option value="<?php echo $teacher['id']; ?>"><?php echo htmlspecialchars($teacher['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Class</label>
                            <select class="form-control" name="class_id" required>
                                <option value="">Select Class</option>
                                <?php foreach ($classes as $class): ?>
                                    <option value="<?php echo $class['id']; ?>"><?php echo htmlspecialchars($class['class_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary-custom">Assign</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<?php include_once '../includes/footer.php'; ?>