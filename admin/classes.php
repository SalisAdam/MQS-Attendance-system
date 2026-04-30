<?php
define('MQS_ATT', true);
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';

requireAdmin();

$pageTitle = 'Manage Classes - MQS-ATT';
$db = Database::getInstance();

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $className = trim($_POST['class_name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        
        if (empty($className)) {
            $message = 'Please enter class name';
            $messageType = 'danger';
        } else {
            try {
                $db->query("INSERT INTO classes (class_name, description) VALUES (?, ?)", [$className, $description]);
                $message = 'Class added successfully';
                $messageType = 'success';
            } catch (Exception $e) {
                $message = 'Failed to add class';
                $messageType = 'danger';
            }
        }
    } elseif ($action === 'edit') {
        $id = intval($_POST['id'] ?? 0);
        $className = trim($_POST['class_name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        
        if ($id > 0 && $className) {
            try {
                $db->query("UPDATE classes SET class_name = ?, description = ? WHERE id = ?", [$className, $description, $id]);
                $message = 'Class updated successfully';
                $messageType = 'success';
            } catch (Exception $e) {
                $message = 'Failed to update class';
                $messageType = 'danger';
            }
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        if ($id > 0) {
            try {
                $db->query("DELETE FROM classes WHERE id = ?", [$id]);
                $message = 'Class deleted successfully';
                $messageType = 'success';
            } catch (Exception $e) {
                $message = 'Failed to delete class';
                $messageType = 'danger';
            }
        }
    }
}

$classes = $db->fetchAll("SELECT c.*, (SELECT COUNT(*) FROM students WHERE class_id = c.id) as student_count FROM classes c ORDER BY c.class_name");
?>
<?php include_once '../includes/header.php'; ?>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2>Manage Classes</h2>
                    <p class="text-muted mb-0">Add, edit, or remove classes</p>
                </div>
                <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#classModal">
                    <i class="fas fa-plus me-2"></i>Add Class
                </button>
            </div>

            <?php if ($message): ?>
                <div class="alert-custom <?php echo $messageType; ?> mb-4">
                    <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                    <span><?php echo htmlspecialchars($message); ?></span>
                </div>
            <?php endif; ?>

            <div class="row g-4">
                <?php if ($classes): ?>
                    <?php foreach ($classes as $class): ?>
                        <div class="col-md-6 col-xl-4">
                            <div class="data-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h4 class="mb-1"><?php echo htmlspecialchars($class['class_name']); ?></h4>
                                            <p class="text-muted mb-0 small"><?php echo htmlspecialchars($class['description'] ?? 'No description'); ?></p>
                                        </div>
                                        <div class="dropdown">
                                            <button class="btn btn-link text-dark p-0" data-bs-toggle="dropdown">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li><button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $class['id']; ?>"><i class="fas fa-edit me-2"></i>Edit</button></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <form method="POST">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?php echo $class['id']; ?>">
                                                        <button type="submit" class="dropdown-item text-danger" data-confirm="Are you sure? This will delete all students in this class."><i class="fas fa-trash me-2"></i>Delete</button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-3">
                                        <div>
                                            <div class="stat-number"><?php echo $class['student_count']; ?></div>
                                            <div class="stat-label">Students</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12">
                        <div class="data-card">
                            <div class="card-body">
                                <div class="empty-state">
                                    <i class="fas fa-school"></i>
                                    <h4>No Classes</h4>
                                    <p>Add your first class to get started</p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="modal fade" id="classModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Class</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add">
                        <div class="mb-3">
                            <label class="form-label">Class Name</label>
                            <input type="text" class="form-control" name="class_name" placeholder="e.g., Grade 1" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3" placeholder="Optional description"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary-custom">Add Class</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php foreach ($classes as $class): ?>
    <div class="modal fade" id="editModal<?php echo $class['id']; ?>" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Class</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="id" value="<?php echo $class['id']; ?>">
                        <div class="mb-3">
                            <label class="form-label">Class Name</label>
                            <input type="text" class="form-control" name="class_name" value="<?php echo htmlspecialchars($class['class_name']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3"><?php echo htmlspecialchars($class['description'] ?? ''); ?></textarea>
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

<?php include_once '../includes/footer.php'; ?>