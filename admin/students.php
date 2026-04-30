<?php
define('MQS_ATT', true);
require_once __DIR__ . '/../config/session.php';
require_once __DIR__ . '/../config/db.php';

requireAdmin();

 $pageTitle = 'Manage Students - MQS-ATT';
 $db = Database::getInstance();

 $message = '';
 $messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $classId = intval($_POST['class_id'] ?? 0);
        $rawStudentId = trim($_POST['student_id'] ?? '');
        $studentId = $rawStudentId;
        
        // Auto-generate Student ID if empty (format: STU0001, STU0002...)
        if (empty($studentId)) {
            $maxId = $db->fetchOne("SELECT MAX(CAST(SUBSTRING(student_id, 4) AS UNSIGNED)) as max_num FROM students WHERE student_id LIKE 'STU%'");
            $nextNum = ($maxId && $maxId['max_num'] !== null) ? $maxId['max_num'] + 1 : 1;
            $studentId = 'STU' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
        }
        
        $gender = $_POST['gender'] ?? 'male';
        $parentContact = trim($_POST['parent_contact'] ?? '');
        
        if (empty($name) || $classId === 0) {
            $message = 'Please fill in all required fields';
            $messageType = 'danger';
        } else {
            // Check for duplicate only if user manually provided an ID
            if (!empty($rawStudentId)) {
                $existing = $db->fetchOne("SELECT id FROM students WHERE student_id = ?", [$studentId]);
                if ($existing) {
                    $message = 'Student ID already exists';
                    $messageType = 'danger';
                }
            }
            if (empty($message)) {
                try {
                    $db->query("INSERT INTO students (name, class_id, student_id, gender, parent_contact) VALUES (?, ?, ?, ?, ?)", [$name, $classId, $studentId, $gender, $parentContact]);
                    $message = 'Student added successfully (ID: ' . $studentId . ')';
                    $messageType = 'success';
                } catch (Exception $e) {
                    if ($e->getCode() === '23000') {
                        $message = 'Student ID already exists';
                    } else {
                        $message = 'Failed to add student';
                    }
                    $messageType = 'danger';
                }
            }
        }
    } elseif ($action === 'edit') {
        $id = intval($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $classId = intval($_POST['class_id'] ?? 0);
        $rawStudentId = trim($_POST['student_id'] ?? '');
        $studentId = $rawStudentId;
        
        // Auto-generate Student ID if empty during edit
        if (empty($studentId)) {
            $maxId = $db->fetchOne("SELECT MAX(CAST(SUBSTRING(student_id, 4) AS UNSIGNED)) as max_num FROM students WHERE student_id LIKE 'STU%'");
            $nextNum = ($maxId && $maxId['max_num'] !== null) ? $maxId['max_num'] + 1 : 1;
            $studentId = 'STU' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
        }
        
        $gender = $_POST['gender'] ?? 'male';
        $parentContact = trim($_POST['parent_contact'] ?? '');
        
        if ($id > 0 && $name && $classId > 0) {
            // Check for duplicate only if user manually provided an ID
            if (!empty($rawStudentId)) {
                $existing = $db->fetchOne("SELECT id FROM students WHERE student_id = ? AND id != ?", [$studentId, $id]);
                if ($existing) {
                    $message = 'Student ID already exists';
                    $messageType = 'danger';
                }
            }
            if (empty($message)) {
                try {
                    $db->query("UPDATE students SET name = ?, class_id = ?, student_id = ?, gender = ?, parent_contact = ? WHERE id = ?", [$name, $classId, $studentId, $gender, $parentContact, $id]);
                    $message = 'Student updated successfully (ID: ' . $studentId . ')';
                    $messageType = 'success';
                } catch (Exception $e) {
                    if ($e->getCode() === '23000') {
                        $message = 'Student ID already exists';
                    } else {
                        $message = 'Failed to update student';
                    }
                    $messageType = 'danger';
                }
            }
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        if ($id > 0) {
            try {
                $db->query("DELETE FROM students WHERE id = ?", [$id]);
                $message = 'Student deleted successfully';
                $messageType = 'success';
            } catch (Exception $e) {
                $message = 'Failed to delete student';
                $messageType = 'danger';
            }
        }
    } elseif ($action === 'import' && !empty($_FILES['csv_file']['tmp_name'])) {
        $handle = fopen($_FILES['csv_file']['tmp_name'], 'r');
        $headers = fgetcsv($handle);
        $imported = 0;
        $errors = [];
        
        while (($row = fgetcsv($handle)) !== false) {
            $name = trim($row[0] ?? '');
            $studentId = trim($row[1] ?? '');
            $classId = intval($row[2] ?? 0);
            $gender = trim($row[3] ?? 'male');
            $parentContact = trim($row[4] ?? '');
            
            if ($name && $classId > 0) {
                try {
                    $db->query("INSERT INTO students (name, student_id, class_id, gender, parent_contact) VALUES (?, ?, ?, ?, ?)", 
                        [$name, $studentId, $classId, $gender, $parentContact]);
                    $imported++;
                } catch (Exception $e) {
                    $errors[] = $name;
                }
            }
        }
        fclose($handle);
        
        if ($imported > 0) {
            $message = "Successfully imported $imported student(s)";
            $messageType = 'success';
        } else {
            $message = 'Failed to import students. Check CSV format.';
            $messageType = 'danger';
        }
    }
} elseif (isset($_GET['download_sample']) && $_GET['download_sample'] == '1') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="student_import_sample.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['Name', 'Student ID', 'Class ID', 'Gender', 'Parent Contact']);
    fputcsv($output, ['John Doe', 'STU0001', '1', 'male', '1234567890']);
    fputcsv($output, ['Jane Smith', 'STU0002', '2', 'female', '0987654321']);
    fclose($output);
    exit;
}

// Search functionality
$searchClass = trim($_GET['search_class'] ?? '');
if ($searchClass !== '') {
    $students = $db->fetchAll("
        SELECT s.*, c.class_name 
        FROM students s 
        JOIN classes c ON s.class_id = c.id 
        WHERE c.class_name LIKE ? 
        ORDER BY c.class_name, s.name
    ", ["%$searchClass%"]);
} else {
    $students = $db->fetchAll("
        SELECT s.*, c.class_name 
        FROM students s 
        JOIN classes c ON s.class_id = c.id 
        ORDER BY c.class_name, s.name
    ");
}
$classes = $db->fetchAll("SELECT * FROM classes ORDER BY class_name");
?>
<?php include_once '../includes/header.php'; ?>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2>Manage Students</h2>
                    <p class="text-muted mb-0">Add, edit, or remove students</p>
                </div>
                <div>
                    <button class="btn btn-outline-secondary me-2" data-bs-toggle="modal" data-bs-target="#importModal">
                        <i class="fas fa-upload me-2"></i>Import CSV
                    </button>
                    <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#studentModal">
                        <i class="fas fa-plus me-2"></i>Add Student
                    </button>
                </div>
            </div>

            <?php if ($message): ?>
                <div class="alert-custom <?php echo $messageType; ?> mb-4">
                    <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                    <span><?php echo htmlspecialchars($message); ?></span>
                </div>
            <?php endif; ?>

            <form method="GET" class="mb-4">
                <div class="position-relative">
                    <div class="input-group input-group-lg shadow-sm rounded-3 overflow-hidden border-0" style="background: white;">
                        <span class="input-group-text bg-white border-0 ps-4">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" class="form-control border-0 py-3" name="search_class" placeholder="Search by class name..." value="<?php echo htmlspecialchars($searchClass); ?>" style="box-shadow: none; font-size: 15px;">
                        <?php if ($searchClass !== ''): ?>
                            <a href="students.php" class="input-group-text bg-white border-0 pe-4 text-decoration-none" style="cursor: pointer;" title="Clear search">
                                <i class="fas fa-times text-muted"></i>
                            </a>
                        <?php endif; ?>
                        <button class="btn btn-primary-custom px-4 border-0" type="submit" style="border-radius: 0;">
                            <i class="fas fa-search me-2"></i>Search
                        </button>
                    </div>
                    <?php if ($searchClass !== ''): ?>
                        <div class="mt-2 text-muted small">
                            <i class="fas fa-filter me-1"></i>Showing results for: <strong>"<?php echo htmlspecialchars($searchClass); ?>"</strong>
                            <a href="students.php" class="ms-2 text-decoration-none">Clear filter</a>
                        </div>
                    <?php endif; ?>
                </div>
            </form>

            <div class="data-card">
                <div class="card-body">
                    <?php if ($students): ?>
                        <div class="table-responsive">
                            <table class="table-custom">
                                <thead>
                                    <tr>
                                        <th>Student ID</th>
                                        <th>Name</th>
                                        <th>Class</th>
                                        <th>Gender</th>
                                        <th>Parent Contact</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($students as $student): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($student['student_id'] ?? 'N/A'); ?></td>
                                            <td><?php echo htmlspecialchars($student['name']); ?></td>
                                            <td><?php echo htmlspecialchars($student['class_name']); ?></td>
                                            <td><span class="badge-custom <?php echo $student['gender'] === 'male' ? 'primary' : 'danger'; ?>"><?php echo ucfirst($student['gender']); ?></span></td>
                                            <td><?php echo htmlspecialchars($student['parent_contact'] ?? '-'); ?></td>
                                            <td class="actions">
                                                <button class="btn-action edit" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $student['id']; ?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form method="POST" style="display:inline;">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
                                                    <button type="submit" class="btn-action delete" data-confirm="Are you sure you want to delete this student?">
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
                            <i class="fas fa-user-graduate"></i>
                            <h4>No Students</h4>
                            <p>Add your first student to get started</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

    <div class="modal fade" id="studentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Student</h5>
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
                            <label class="form-label">Student ID</label>
                            <input type="text" class="form-control" name="student_id" placeholder="Auto-generated if empty">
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
                        <div class="mb-3">
                            <label class="form-label">Gender</label>
                            <select class="form-control" name="gender">
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Parent Contact</label>
                            <input type="text" class="form-control" name="parent_contact" placeholder="Phone number">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary-custom">Add Student</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php foreach ($students as $student): ?>
    <div class="modal fade" id="editModal<?php echo $student['id']; ?>" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Student</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Student ID</label>
                            <input type="text" class="form-control" name="student_id" value="<?php echo htmlspecialchars($student['student_id'] ?? ''); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Class</label>
                            <select class="form-control" name="class_id" required>
                                <?php foreach ($classes as $class): ?>
                                    <option value="<?php echo $class['id']; ?>" <?php echo $class['id'] == $student['class_id'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($class['class_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Gender</label>
                            <select class="form-control" name="gender">
                                <option value="male" <?php echo $student['gender'] === 'male' ? 'selected' : ''; ?>>Male</option>
                                <option value="female" <?php echo $student['gender'] === 'female' ? 'selected' : ''; ?>>Female</option>
                                <option value="other" <?php echo $student['gender'] === 'other' ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Parent Contact</label>
                            <input type="text" class="form-control" name="parent_contact" value="<?php echo htmlspecialchars($student['parent_contact'] ?? ''); ?>">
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

    <div class="modal fade" id="importModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Import Students from CSV</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="import">
                        <div class="mb-3">
                            <label class="form-label">CSV File</label>
                            <input type="file" class="form-control" name="csv_file" accept=".csv" required>
                        </div>
                        <div class="alert-custom info">
                            <i class="fas fa-info-circle"></i>
                            <span>CSV format: Name, Student ID, Class ID, Gender, Parent Contact</span>
                        </div>
                        <a href="?download_sample=1" class="btn btn-outline-secondary btn-sm mt-2">
                            <i class="fas fa-download me-1"></i>Download Sample CSV
                        </a>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary-custom">Import</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<?php include_once '../includes/footer.php'; ?>