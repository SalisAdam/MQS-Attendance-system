<?php
define('MQS_ATT', true);
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';

requireAdmin();

$pageTitle = 'Manage Teachers - MQS-ATT';
$db = Database::getInstance();

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if (empty($name) || empty($email) || empty($password)) {
            $message = 'Please fill in all fields';
            $messageType = 'danger';
        } else {
            try {
                $existing = $db->fetchOne("SELECT id FROM users WHERE email = ?", [$email]);
                if ($existing) {
                    $message = 'Email already exists';
                    $messageType = 'danger';
                } else {
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $db->query("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'teacher')", [$name, $email, $hashedPassword]);
                    $message = 'Teacher added successfully';
                    $messageType = 'success';
                }
            } catch (Exception $e) {
                $message = 'Failed to add teacher';
                $messageType = 'danger';
            }
        }
    } elseif ($action === 'edit') {
        $id = intval($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        
        if ($id > 0 && $name && $email) {
            try {
                $db->query("UPDATE users SET name = ?, email = ? WHERE id = ? AND role = 'teacher'", [$name, $email, $id]);
                $message = 'Teacher updated successfully';
                $messageType = 'success';
            } catch (Exception $e) {
                $message = 'Failed to update teacher';
                $messageType = 'danger';
            }
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        if ($id > 0) {
            try {
                $db->query("DELETE FROM users WHERE id = ? AND role = 'teacher'", [$id]);
                $message = 'Teacher deleted successfully';
                $messageType = 'success';
            } catch (Exception $e) {
                $message = 'Failed to delete teacher';
                $messageType = 'danger';
            }
        }
    }
}

$teachers = $db->fetchAll("SELECT * FROM users WHERE role = 'teacher' ORDER BY name");
?>
<?php include_once '../includes/header.php'; ?>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2>Manage Teachers</h2>
                    <p class="text-muted mb-0">Add, edit, or remove teachers</p>
                </div>
                <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#teacherModal">
                    <i class="fas fa-plus me-2"></i>Add Teacher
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
                    <?php if ($teachers): ?>
                        <div class="table-responsive">
                            <table class="table-custom">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Created At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($teachers as $teacher): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($teacher['name']); ?></td>
                                            <td><?php echo htmlspecialchars($teacher['email']); ?></td>
                                            <td><?php echo date('M d, Y', strtotime($teacher['created_at'])); ?></td>
                                            <td class="actions">
                                                <button class="btn-action edit" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $teacher['id']; ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form method="POST" style="display:inline;">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $teacher['id']; ?>">
                                                    <button type="submit" class="btn-action delete" data-confirm="Are you sure you want to delete this teacher?">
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
                            <i class="fas fa-chalkboard-teacher"></i>
                            <h4>No Teachers</h4>
                            <p>Add your first teacher to get started</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="teacherModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Teacher</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary-custom">Add Teacher</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php foreach ($teachers as $teacher): ?>
    <div class="modal fade" id="editModal<?php echo $teacher['id']; ?>" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Teacher</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="id" value="<?php echo $teacher['id']; ?>">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($teacher['name']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($teacher['email']); ?>" required>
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