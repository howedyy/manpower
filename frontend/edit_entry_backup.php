<?php
// Use absolute paths for better reliability
$base_path = dirname(dirname(__FILE__));
require_once $base_path . '/includes/auth.php';
require_once $base_path . '/includes/functions.php';

// Require supervisor role or higher
requireRole(['supervisor', 'section_head', 'manager', 'director', 'admin']);

$entry_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$entry_id) {
    die('معرف الإدخال مطلوب');
}

try {
    $pdo = getDBConnection();
    
    // Get entry details
    $stmt = $pdo->prepare("
        SELECT me.*, 
               p.project_name, p.project_code,
               s.shift_name
        FROM manpower_entries me
        LEFT JOIN projects p ON me.project_id = p.id
        LEFT JOIN shifts s ON me.shift_id = s.id
        WHERE me.id = ?
    ");
    
    $stmt->execute([$entry_id]);
    $entry = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$entry) {
        die('الإدخال غير موجود');
    }
    
    // Check if user has permission to edit this entry
    $current_user = getCurrentUser();
    if (!hasRole(['manager', 'director', 'admin']) && $entry['supervisor_id'] != $current_user['id']) {
        die('غير مصرح لك بتعديل هذا الإدخال');
    }
    
    // Check if entry can be edited (only pending entries)
    if ($entry['approval_status'] !== 'pending') {
        die('لا يمكن تعديل هذا الإدخال لأن حالته: ' . $entry['approval_status']);
    }
    
    // Get personnel details from the personnel_details table
    $stmt = $pdo->prepare("
        SELECT pd.*, sp.point_name as security_point_name
        FROM personnel_details pd 
        LEFT JOIN security_points sp ON pd.security_point_id = sp.id
        WHERE pd.manpower_entry_id = ?
        ORDER BY pd.id
    ");
    $stmt->execute([$entry_id]);
    $personnel_details = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get available projects and shifts
    $projects = getAllProjects();
    $shifts = getAllShifts();
    
    // Get security points for the project
    $security_points = [];
    if ($entry['project_id']) {
        $stmt = $pdo->prepare("SELECT * FROM security_points WHERE project_id = ? AND is_active = 1 ORDER BY point_name");
        $stmt->execute([$entry['project_id']]);
        $security_points = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
} catch (Exception $e) {
    die('خطأ في جلب بيانات الإدخال: ' . $e->getMessage());
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();
        
        $entry_date = $_POST['entry_date'] ?? '';
        $project_id = intval($_POST['project_id'] ?? 0);
        $shift_id = intval($_POST['shift_id'] ?? 0);
        $supervisor_notes = $_POST['supervisor_notes'] ?? '';
        
        // For assigned users, don't allow changing project
        if ($current_user['assigned_project_id'] && $project_id != $current_user['assigned_project_id']) {
            throw new Exception('غير مصرح لك بتغيير المشروع');
        }
        
        // Process personnel data
        $personnel_data = $_POST['personnel_details'] ?? [];
        $personnel_names_array = [];
        
        // Filter valid personnel
        $valid_personnel = [];
        foreach ($personnel_data as $person) {
            if (!empty(trim($person['name']))) {
                $valid_personnel[] = $person;
                $personnel_names_array[] = trim($person['name']);
            }
        }
        
        // Update manpower_entries
        $stmt = $pdo->prepare("
            UPDATE manpower_entries 
            SET entry_date = ?, 
                project_id = ?, 
                shift_id = ?, 
                total_personnel = ?, 
                personnel_names = ?, 
                supervisor_notes = ?,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = ? AND supervisor_id = ?
        ");
        
        $result = $stmt->execute([
            $entry_date,
            $project_id,
            $shift_id,
            count($valid_personnel),
            json_encode($personnel_names_array, JSON_UNESCAPED_UNICODE),
            $supervisor_notes,
            $entry_id,
            $current_user['id']
        ]);
        
        if ($result) {
            // Delete existing personnel details
            $stmt = $pdo->prepare("DELETE FROM personnel_details WHERE manpower_entry_id = ?");
            $stmt->execute([$entry_id]);
            
            // Insert updated personnel details
            $stmt = $pdo->prepare("
                INSERT INTO personnel_details 
                (manpower_entry_id, personnel_name, employee_id, assignment_type, position, 
                 security_point_id, attendance_status, notes)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            foreach ($valid_personnel as $person) {
                $stmt->execute([
                    $entry_id,
                    trim($person['name']),
                    trim($person['employee_id'] ?? ''),
                    trim($person['assignment_type'] ?? ''),
                    trim($person['position'] ?? ''),
                    intval($person['security_point_id'] ?? 0) ?: null,
                    $person['attendance_status'] ?? 'present',
                    trim($person['notes'] ?? '')
                ]);
            }
            
            $pdo->commit();
            $success_message = 'تم تحديث الإدخال بنجاح';
            
            // Reload data
            $stmt = $pdo->prepare("SELECT * FROM manpower_entries WHERE id = ?");
            $stmt->execute([$entry_id]);
            $entry = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Reload personnel details
            $stmt = $pdo->prepare("
                SELECT pd.*, sp.point_name as security_point_name
                FROM personnel_details pd 
                LEFT JOIN security_points sp ON pd.security_point_id = sp.id
                WHERE pd.manpower_entry_id = ?
                ORDER BY pd.id
            ");
            $stmt->execute([$entry_id]);
            $personnel_details = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } else {
            throw new Exception('لم يتم تحديث أي بيانات');
        }
        
    } catch (Exception $e) {
        $pdo->rollback();
        $error_message = 'خطأ في تحديث الإدخال: ' . $e->getMessage();
    }
}

include '../header.php';
?>

<div class="container main-content">
    <div class="row">
        <div class="col-md-12">
            <div class="page-header">
                <h2><i class="fa fa-edit"></i> تعديل الإدخال #<?php echo $entry_id; ?></h2>
                <p class="text-muted">
                    المشروع: <?php echo htmlspecialchars($entry['project_name'] ?? 'غير محدد'); ?>
                    - الوردية: <?php echo htmlspecialchars($entry['shift_name'] ?? 'غير محدد'); ?>
                </p>
            </div>
            
            <?php if (isset($success_message)): ?>
                <div class="alert alert-success">
                    <i class="fa fa-check-circle"></i> <?php echo $success_message; ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($error_message)): ?>
                <div class="alert alert-danger">
                    <i class="fa fa-exclamation-triangle"></i> <?php echo $error_message; ?>
                </div>
            <?php endif; ?>
            
            <div class="panel panel-default">
                <div class="panel-body">
                    <form method="POST" id="editForm">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="entry_date">التاريخ *</label>
                                    <input type="date" class="form-control" id="entry_date" name="entry_date" 
                                           value="<?php echo $entry['entry_date']; ?>" required>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="project_id">المشروع *</label>
                                    <?php if ($current_user['assigned_project_id']): ?>
                                        <!-- For assigned users, show project as readonly -->
                                        <input type="text" class="form-control" 
                                               value="<?php echo htmlspecialchars($entry['project_name'] ?? 'غير محدد'); ?>" 
                                               readonly style="background-color: #f5f5f5;">
                                        <input type="hidden" name="project_id" value="<?php echo $current_user['assigned_project_id']; ?>">
                                        <small class="text-muted">مشروعك المخصص</small>
                                    <?php else: ?>
                                        <!-- For non-assigned users, allow selection -->
                                        <select class="form-control" id="project_id" name="project_id" required>
                                            <option value="">اختر المشروع</option>
                                            <?php foreach ($projects as $project): ?>
                                                <option value="<?php echo $project['id']; ?>" 
                                                        <?php echo ($project['id'] == $entry['project_id']) ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($project['project_name']); ?> 
                                                    (<?php echo htmlspecialchars($project['project_code'] ?? ''); ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="shift_id">الوردية *</label>
                                    <select class="form-control" id="shift_id" name="shift_id" required>
                                        <option value="">اختر الوردية</option>
                                        <?php foreach ($shifts as $shift): ?>
                                            <option value="<?php echo $shift['id']; ?>"
                                                    <?php echo ($shift['id'] == $entry['shift_id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($shift['shift_name']); ?>
                                                (<?php echo $shift['start_time']; ?> - <?php echo $shift['end_time']; ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <h4><i class="fa fa-users"></i> أفراد الأمن</h4>
                        <div id="personnelContainer">
                            <?php if (empty($personnel_names)): ?>
                                <!-- Default empty entry -->
                                <div class="personnel-entry">
                                    <div class="row">
                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label>اسم فرد الأمن</label>
                                                <input type="text" class="form-control" name="personnel_details[0][name]" placeholder="أدخل اسم فرد الأمن">
                                            </div>
                                        </div>
                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <label>ملاحظات</label>
                                                <input type="text" class="form-control" name="personnel_details[0][notes]" placeholder="ملاحظات إضافية">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label>&nbsp;</label>
                                                <button type="button" class="btn btn-danger btn-block remove-personnel" onclick="removePersonnel(this)">
                                                    <i class="fa fa-times"></i> حذف
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <?php foreach ($personnel_names as $index => $person): ?>
                                    <div class="personnel-entry">
                                        <div class="row">
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <label>اسم فرد الأمن</label>
                                                    <input type="text" class="form-control" name="personnel_details[<?php echo $index; ?>][name]" 
                                                           value="<?php echo htmlspecialchars($person['name'] ?? ''); ?>" placeholder="أدخل اسم فرد الأمن">
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <label>ملاحظات</label>
                                                    <input type="text" class="form-control" name="personnel_details[<?php echo $index; ?>][notes]" 
                                                           value="<?php echo htmlspecialchars($person['notes'] ?? ''); ?>" placeholder="ملاحظات إضافية">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>&nbsp;</label>
                                                    <button type="button" class="btn btn-danger btn-block remove-personnel" onclick="removePersonnel(this)">
                                                        <i class="fa fa-times"></i> حذف
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        
                        <div class="form-group">
                            <button type="button" class="btn btn-success" onclick="addPersonnel()">
                                <i class="fa fa-plus"></i> إضافة فرد أمن جديد
                            </button>
                        </div>
                        
                        <div class="form-group">
                            <label for="supervisor_notes">ملاحظات المشرف</label>
                            <textarea class="form-control" id="supervisor_notes" name="supervisor_notes" rows="3" 
                                      placeholder="ملاحظات إضافية..."><?php echo htmlspecialchars($entry['supervisor_notes'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-group text-center">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fa fa-save"></i> حفظ التعديلات
                            </button>
                            <a href="supervisor_records.php" class="btn btn-default btn-lg">
                                <i class="fa fa-arrow-left"></i> العودة للسجلات
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.personnel-entry {
    background: #f9f9f9;
    padding: 15px;
    margin-bottom: 15px;
    border-radius: 5px;
    border-right: 4px solid #3498db;
}

.remove-personnel {
    margin-top: 25px;
}

.page-header {
    border-bottom: 2px solid #3498db;
    padding-bottom: 15px;
    margin-bottom: 25px;
}
</style>

<script>
let personnelCount = <?php echo count($personnel_names); ?>;

function addPersonnel() {
    const container = document.getElementById('personnelContainer');
    const newEntry = document.createElement('div');
    newEntry.className = 'personnel-entry';
    newEntry.innerHTML = `
        <div class="row">
            <div class="col-md-5">
                <div class="form-group">
                    <label>اسم فرد الأمن</label>
                    <input type="text" class="form-control" name="personnel_details[${personnelCount}][name]" placeholder="أدخل اسم فرد الأمن">
                </div>
            </div>
            <div class="col-md-5">
                <div class="form-group">
                    <label>ملاحظات</label>
                    <input type="text" class="form-control" name="personnel_details[${personnelCount}][notes]" placeholder="ملاحظات إضافية">
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <label>&nbsp;</label>
                    <button type="button" class="btn btn-danger btn-block remove-personnel" onclick="removePersonnel(this)">
                        <i class="fa fa-times"></i> حذف
                    </button>
                </div>
            </div>
        </div>
    `;
    container.appendChild(newEntry);
    personnelCount++;
}

function removePersonnel(button) {
    const personnelEntries = document.querySelectorAll('.personnel-entry');
    if (personnelEntries.length > 1) {
        button.closest('.personnel-entry').remove();
    } else {
        alert('يجب أن يكون هناك على الأقل فرد أمن واحد');
    }
}
</script>

<?php include '../footer.php'; ?>
