<?php
define('MQS_ATT', true);
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';

requireAdmin();

$pageTitle = 'Manage Users - MQS-ATT';
$db = Database::getInstance();
$currentUserId = $_SESSION['user_id'] ?? 0;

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
        } elseif (strlen($password) < 6) {
            $message = 'Password must be at least 6 characters';
            $messageType = 'danger';
        } else {
            try {
                $existing = $db->fetchOne("SELECT id FROM users WHERE email = ?", [$email]);
                if ($existing) {
                    $message = 'Email already exists';
                    $messageType = 'danger';
                } else {
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    $db->query("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'admin')", [$name, $email, $hashedPassword]);
                    $message = 'Admin user added successfully';
                    $messageType = 'success';
                }
            } catch (Exception $e) {
                $message = 'Failed to add admin user';
                $messageType = 'danger';
            }
        }
    } elseif ($action === 'edit') {
        $id = intval($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($id > 0 && $name && $email) {
            try {
                if (!empty($password)) {
                    if (strlen($password) < 6) {
                        $message = 'Password must be at least 6 characters';
                        $messageType = 'danger';
                    } else {
                        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                        $db->query("UPDATE users SET name = ?, email = ?, password = ? WHERE id = ? AND role = 'admin'", [$name, $email, $hashedPassword, $id]);
                        $message = 'Admin user updated successfully';
                        $messageType = 'success';
                    }
                } else {
                    $db->query("UPDATE users SET name = ?, email = ? WHERE id = ? AND role = 'admin'", [$name, $email, $id]);
                    $message = 'Admin user updated successfully';
                    $messageType = 'success';
                }
            } catch (Exception $e) {
                $message = 'Failed to update admin user';
                $messageType = 'danger';
            }
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        if ($id > 0) {
            if ($id == $currentUserId) {
                $message = 'You cannot delete your own account';
                $messageType = 'danger';
            } else {
                try {
                    $db->query("DELETE FROM users WHERE id = ? AND role = 'admin'", [$id]);
                    $message = 'Admin user deleted successfully';
                    $messageType = 'success';
                } catch (Exception $e) {
                    $message = 'Failed to delete admin user';
                    $messageType = 'danger';
                }
            }
        }
    }
}

$admins = $db->fetchAll("SELECT id, name, email, created_at, updated_at FROM users WHERE role = 'admin' ORDER BY created_at DESC");
?>
<?php include_once '../includes/header.php'; ?>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2>Manage Users</h2>
                    <p class="text-muted mb-0">Add, edit, or remove admin users with full access</p>
                </div>
                <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#addUserModal">
                    <i class="fas fa-user-plus me-2"></i>Add Admin User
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
                    <?php if ($admins): ?>
                        <div class="table-responsive">
                            <table class="table-custom">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Created At</th>
                                        <th>Last Updated</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($admins as $admin): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" style="width:36px;height:36px;font-weight:600;">
                                                        <?php echo strtoupper(substr($admin['name'], 0, 1)); ?>
                                                    </div>
                                                    <?php echo htmlspecialchars($admin['name']); ?>
                                                    <?php if ($admin['id'] == $currentUserId): ?>
                                                        <span class="badge-custom primary ms-2">You</span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars($admin['email']); ?></td>
                                            <td><?php echo date('M d, Y', strtotime($admin['created_at'])); ?></td>
                                            <td><?php echo date('M d, Y', strtotime($admin['updated_at'])); ?></td>
                                            <td class="actions">
                                                <button class="btn-action edit" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $admin['id']; ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <?php if ($admin['id'] != $currentUserId): ?>
                                                    <form method="POST" style="display:inline;">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="id" value="<?php echo $admin['id']; ?>">
                                                        <button type="submit" class="btn-action delete" data-confirm="Are you sure you want to delete this admin user?">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-users-cog"></i>
                            <h4>No Admin Users</h4>
                            <p>Add your first admin user to get started</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addUserModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i>Add New Admin User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="name" required placeholder="Enter full name">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" name="email" required placeholder="Enter email address">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" required minlength="6" placeholder="Minimum 6 characters">
                        </div>
                        <div class="alert alert-info d-flex align-items-start mb-0" style="font-size:0.875rem;">
                            <i class="fas fa-info-circle me-2 mt-1"></i>
                            <div>New admin users will have full access to the entire administration dashboard.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary-custom"><i class="fas fa-user-plus me-1"></i>Add Admin User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php foreach ($admins as $admin): ?>
    <div class="modal fade" id="editModal<?php echo $admin['id']; ?>" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-user-edit me-2"></i>Edit Admin User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="id" value="<?php echo $admin['id']; ?>">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($admin['name']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($admin['email']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Password <span class="text-muted">(leave blank to keep current)</span></label>
                            <input type="password" class="form-control" name="password" minlength="6" placeholder="Enter new password or leave blank">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary-custom"><i class="fas fa-save me-1"></i>Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

<?php include_once '../includes/footer.php'; ?>
