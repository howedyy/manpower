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

// Debug info
error_log("Edit Entry - Entry ID: " . $entry_id);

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

// Debug the fetched entry
error_log("Fetched entry: " . print_r($entry, true));

if (!$entry) {
        die('الإدخال غير موجود');
}

    // Check if user has permission to edit this entry
    $current_user = getCurrentUser();
    if (!hasRole(['manager', 'director', 'admin']) && $entry['supervisor_id'] != $current_user['id']) {
        die('غير مصرح لك بتعديل هذا الإدخال');
    }
    
    // Additional check for users assigned to specific projects
    if ($current_user['assigned_project_id'] && $entry['project_id'] != $current_user['assigned_project_id'] && !hasRole(['manager', 'director', 'admin'])) {
        die('لا يمكنك تعديل إدخال خاص بمشروع مختلف عن مشروعك المخصص');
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
        $stmt = $pdo->prepare("SELECT * FROM security_points WHERE project_id = ? ORDER BY point_name");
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
        $validation_errors = [];
        
        foreach ($personnel_data as $index => $person) {
            if (!empty(trim($person['name']))) {
                // Validate required fields
                $person_errors = [];
                
                if (empty(trim($person['name']))) {
                    $person_errors[] = "اسم فرد الأمن مطلوب";
                }
                
                if (empty(trim($person['position'] ?? ''))) {
                    $person_errors[] = "المنصب مطلوب";
                }
                
                if (empty(trim($person['assignment_type'] ?? ''))) {
                    $person_errors[] = "نوع التعيين مطلوب";
                }
                
                if (empty(trim($person['security_point_id'] ?? ''))) {
                    $person_errors[] = "النقطة الأمنية مطلوبة";
                }
                
                // If assignment is company_management, employee_id is required
                if (($person['assignment_type'] ?? '') === 'company_management' && 
                    empty(trim($person['employee_id'] ?? ''))) {
                    $person_errors[] = "رقم الموظف مطلوب لتعيين شركة الإدارة";
                }
                
                if (!empty($person_errors)) {
                    $validation_errors["فرد رقم " . ($index + 1)] = $person_errors;
                } else {
                    $valid_personnel[] = $person;
                    $personnel_names_array[] = trim($person['name']);
                }
            }
        }
        
        // If there are validation errors, throw exception
        if (!empty($validation_errors)) {
            $error_message = "يرجى تصحيح الأخطاء التالية:\n\n";
            foreach ($validation_errors as $person_name => $errors) {
                $error_message .= "$person_name:\n";
                foreach ($errors as $error) {
                    $error_message .= "- $error\n";
                }
                $error_message .= "\n";
            }
            throw new Exception($error_message);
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

$is_in_frontend = true;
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
                                        <?php
                                        // Get assigned project name
                                        $assigned_project_stmt = $pdo->prepare("SELECT project_name, project_code FROM projects WHERE id = ?");
                                        $assigned_project_stmt->execute([$current_user['assigned_project_id']]);
                                        $assigned_project = $assigned_project_stmt->fetch(PDO::FETCH_ASSOC);
                                        $project_display = $assigned_project ? $assigned_project['project_name'] . ' (' . $assigned_project['project_code'] . ')' : 'غير محدد';
                                        ?>
                                        <input type="text" class="form-control" 
                                               value="<?php echo htmlspecialchars($project_display); ?>" 
                                               readonly style="background-color: #f5f5f5;">
                                        <input type="hidden" name="project_id" value="<?php echo $current_user['assigned_project_id']; ?>">
                                        <small class="text-muted">مشروعك المخصص</small>
                                    <?php else: ?>
                                        <!-- For non-assigned users, allow selection -->
                                        <select class="form-control" id="project_id" name="project_id" required onchange="loadSecurityPoints()">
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
                            <?php if (empty($personnel_details)): ?>
                                <!-- Default empty entry -->
                                <div class="personnel-entry">
                                    <div class="row">
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label>التعيين</label>
                                                <select class="form-control assignment-type" name="personnel_details[0][assignment_type]" 
                                                        onchange="toggleEmployeeId(this)" required>
                                                    <option value="">اختر نوع التعيين</option>
                                                    <option value="company_management">شركة إدارة</option>
                                                    <option value="external_assignment">تعيين خارجي</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>اسم فرد الأمن *</label>
                                                <input type="text" class="form-control" name="personnel_details[0][name]" 
                                                       placeholder="أدخل اسم فرد الأمن" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label>رقم الموظف</label>
                                                <input type="text" class="form-control employee-id-field" 
                                                       name="personnel_details[0][employee_id]" disabled
                                                       placeholder="اختر التعيين أولاً">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label>المنصب</label>
                                                <select class="form-control" name="personnel_details[0][position]" required>
                                                    <option value="">اختر المنصب</option>
                                                    <option value="مشرف">مشرف</option>
                                                    <option value="فرد امن">فرد أمن</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>النقطة الأمنية</label>
                                                <div class="searchable-dropdown" data-name="personnel_details[0][security_point_id]">
                                                    <input type="text" 
                                                           class="security-point-input" 
                                                           placeholder="اختر أو ابحث عن النقطة الأمنية..."
                                                           autocomplete="off"
                                                                                                                        required>
                                                    <i class="fa fa-chevron-down dropdown-arrow"></i>
                                                    <div class="dropdown-list">
                                                        <!-- Options will be populated by JavaScript -->
                                                    </div>
                                                                                                            <input type="hidden" name="personnel_details[0][security_point_id]" class="security-point-value" required>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>الحضور</label>
                                                <select class="form-control" name="personnel_details[0][attendance_status]">
                                                    <option value="present">حاضر</option>
                                                    <option value="absent">غائب</option>
                                                    <option value="late">متأخر</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-7">
                                            <div class="form-group">
                                                <label>ملاحظات للفرد</label>
                                                <input type="text" class="form-control" name="personnel_details[0][notes]" 
                                                       placeholder="ملاحظات خاصة بهذا الفرد">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label>&nbsp;</label>
                                                <button type="button" class="btn btn-danger btn-sm btn-block remove-personnel" 
                                                        onclick="removePersonnel(this)" title="حذف هذا الفرد">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <?php foreach ($personnel_details as $index => $person): ?>
                                    <div class="personnel-entry">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>اسم فرد الأمن *</label>
                                                    <input type="text" class="form-control" name="personnel_details[<?php echo $index; ?>][name]" 
                                                           value="<?php echo htmlspecialchars($person['personnel_name'] ?? ''); ?>" 
                                                           placeholder="أدخل اسم فرد الأمن" required>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>التعيين</label>
                                                    <select class="form-control assignment-type" name="personnel_details[<?php echo $index; ?>][assignment_type]" 
                                                            onchange="toggleEmployeeId(this)" required>
                                                        <option value="">اختر نوع التعيين</option>
                                                        <option value="company_management" <?php echo ($person['assignment_type'] == 'company_management') ? 'selected' : ''; ?>>شركة إدارة</option>
                                                        <option value="external_assignment" <?php echo ($person['assignment_type'] == 'external_assignment') ? 'selected' : ''; ?>>تعيين خارجي</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>رقم الموظف</label>
                                                    <input type="text" class="form-control employee-id-field" 
                                                           name="personnel_details[<?php echo $index; ?>][employee_id]"
                                                           value="<?php echo htmlspecialchars($person['employee_id'] ?? ''); ?>"
                                                           <?php echo ($person['assignment_type'] == 'company_management') ? '' : 'disabled'; ?>
                                                           placeholder="<?php echo ($person['assignment_type'] == 'company_management') ? 'أدخل رقم الموظف' : 'اختر التعيين أولاً'; ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label>المنصب</label>
                                                    <select class="form-control" name="personnel_details[<?php echo $index; ?>][position]" required>
                                                        <option value="">اختر المنصب</option>
                                                        <option value="مشرف" <?php echo ($person['position'] == 'مشرف') ? 'selected' : ''; ?>>مشرف</option>
                                                        <option value="فرد امن" <?php echo ($person['position'] == 'فرد امن') ? 'selected' : ''; ?>>فرد أمن</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>النقطة الأمنية</label>
                                                <div class="searchable-dropdown" data-name="personnel_details[<?php echo $index; ?>][security_point_id]">
                                                    <input type="text" 
                                                           class="security-point-input" 
                                                           placeholder="اختر أو ابحث عن النقطة الأمنية..."
                                                               value="<?php echo htmlspecialchars($person['security_point_name'] ?? ''); ?>"
                                                           autocomplete="off">
                                                    <i class="fa fa-chevron-down dropdown-arrow"></i>
                                                    <div class="dropdown-list">
                                                        <!-- Options will be populated by JavaScript -->
                                                    </div>
                                                        <input type="hidden" name="personnel_details[<?php echo $index; ?>][security_point_id]" 
                                                               class="security-point-value" 
                                                               value="<?php echo $person['security_point_id'] ?? ''; ?>" required>
                                                </div>
                                            </div>
                                        </div>
                        </div>
                        <div class="row">
                                            <div class="col-md-3">
                                            <div class="form-group">
                                                <label>الحضور</label>
                                                <select class="form-control" name="personnel_details[<?php echo $index; ?>][attendance_status]">
                                                        <option value="present" <?php echo ($person['attendance_status'] == 'present') ? 'selected' : ''; ?>>حاضر</option>
                                                        <option value="absent" <?php echo ($person['attendance_status'] == 'absent') ? 'selected' : ''; ?>>غائب</option>
                                                        <option value="late" <?php echo ($person['attendance_status'] == 'late') ? 'selected' : ''; ?>>متأخر</option>
                                                </select>
                                            </div>
                                        </div>
                                            <div class="col-md-7">
                                            <div class="form-group">
                                                    <label>ملاحظات للفرد</label>
                                                    <input type="text" class="form-control" name="personnel_details[<?php echo $index; ?>][notes]" 
                                                           value="<?php echo htmlspecialchars($person['notes'] ?? ''); ?>"
                                                           placeholder="ملاحظات خاصة بهذا الفرد">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label>&nbsp;</label>
                                                    <button type="button" class="btn btn-danger btn-sm btn-block remove-personnel" 
                                                            onclick="removePersonnel(this)" title="حذف هذا الفرد">
                                                        <i class="fa fa-times"></i>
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
                            <label for="supervisor_notes">ملاحظات المشرف للوردية</label>
                            <textarea class="form-control" id="supervisor_notes" name="supervisor_notes" rows="3" 
                                      placeholder="ملاحظات عامة للوردية..."><?php echo htmlspecialchars($entry['supervisor_notes'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="form-group text-center">
                            <button type="submit" class="btn btn-primary btn-lg" onclick="return validateForm()">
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
    margin-bottom: 20px;
    border-radius: 8px;
    border-right: 4px solid #3498db;
}

.personnel-entry:hover {
    background: #f5f5f5;
}

.remove-personnel {
    margin-top: 25px;
}

.page-header {
    border-bottom: 2px solid #3498db;
    padding-bottom: 15px;
    margin-bottom: 25px;
}

.employee-id-field:disabled {
    background-color: #f5f5f5 !important;
    color: #999 !important;
}

/* Main content styling for navbar */
.main-content {
    margin-top: 70px;
    padding-top: 20px;
}

/* Searchable Dropdown Styles */
.searchable-dropdown {
    position: relative !important;
    width: 100% !important;
}

.searchable-dropdown .security-point-input {
    width: 100% !important;
    padding: 8px 35px 8px 12px !important;
    font-size: 14px !important;
    border: 1px solid #ddd !important;
    border-radius: 4px !important;
    height: 38px !important;
}

.searchable-dropdown .dropdown-arrow {
    position: absolute !important;
    right: 12px !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    color: #666 !important;
    pointer-events: none !important;
}

.searchable-dropdown .dropdown-list {
    position: absolute !important;
    top: 100% !important;
    left: 0 !important;
    right: 0 !important;
    background: white !important;
    border: 1px solid #ddd !important;
    border-top: none !important;
    border-radius: 0 0 4px 4px !important;
    max-height: 200px !important;
    overflow-y: auto !important;
    z-index: 1000 !important;
    display: none !important;
}

.searchable-dropdown .dropdown-list.show {
    display: block !important;
}

.searchable-dropdown .dropdown-item {
    padding: 10px 12px !important;
    cursor: pointer !important;
    border-bottom: 1px solid #eee !important;
    text-align: right !important;
}

.searchable-dropdown .dropdown-item:last-child {
    border-bottom: none !important;
}

.searchable-dropdown .dropdown-item:hover {
    background-color: #f5f5f5 !important;
}

.searchable-dropdown .dropdown-item.highlighted {
    background-color: #337ab7 !important;
    color: white !important;
}

.searchable-dropdown .dropdown-item.no-results {
    padding: 10px 12px !important;
    color: #999 !important;
    cursor: default !important;
    text-align: center !important;
}

.searchable-dropdown .dropdown-item.no-results:hover {
    background-color: transparent !important;
}

/* Mobile responsive fixes for personnel entry */
@media (max-width: 768px) {
    .personnel-entry {
        padding: 20px 15px !important;
        margin-bottom: 25px !important;
    }
    
    .personnel-entry .row {
        display: block !important;
        margin: 0 !important;
    }
    
    .personnel-entry .col-md-3,
    .personnel-entry .col-md-2,
    .personnel-entry .col-md-7 {
        width: 100% !important;
        float: none !important;
        padding: 0 !important;
        margin-bottom: 15px !important;
        display: block !important;
    }
    
    .personnel-entry .form-group {
        margin-bottom: 15px !important;
    }
    
    .personnel-entry .form-group label {
        display: block !important;
        margin-bottom: 8px !important;
        font-weight: bold !important;
        color: #333 !important;
    }
    
    /* Delete button always last on mobile */
    .personnel-entry .remove-personnel {
        width: 100% !important;
        margin-top: 20px !important;
        padding: 12px !important;
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%) !important;
        border: none !important;
        border-radius: 8px !important;
        font-size: 16px !important;
        font-weight: bold !important;
        color: white !important;
    }
    
    /* Force the delete button container to be last */
    .personnel-entry .row:last-child .col-md-2:last-child {
        order: 999 !important;
        margin-top: 10px !important;
    }
    
    /* Ensure proper order of all elements on mobile */
    .personnel-entry .row:first-child {
        display: flex !important;
        flex-direction: column !important;
    }
    
    .personnel-entry .row:last-child {
        display: flex !important;
        flex-direction: column !important;
    }
    
    .personnel-entry .row:last-child .col-md-3:first-child {
        order: 1; /* Attendance first */
    }
    
    .personnel-entry .row:last-child .col-md-7:nth-child(2) {
        order: 2; /* Notes second */
    }
    
    .personnel-entry .row:last-child .col-md-2:last-child {
        order: 3; /* Delete button last */
        margin-top: 20px !important;
    }
}
</style>

    <script>
let personnelCount = <?php echo count($personnel_details); ?>;
        const securityPoints = <?php echo json_encode($security_points, JSON_UNESCAPED_UNICODE); ?>;
        
        function addPersonnel() {
            const container = document.getElementById('personnelContainer');
            const newEntry = document.createElement('div');
            newEntry.className = 'personnel-entry';
            newEntry.innerHTML = `
                <div class="row">
            <div class="col-md-3">
                        <div class="form-group">
                    <label>اسم فرد الأمن *</label>
                    <input type="text" class="form-control" name="personnel_details[${personnelCount}][name]" 
                           placeholder="أدخل اسم فرد الأمن" required>
                        </div>
                    </div>
            <div class="col-md-2">
                        <div class="form-group">
                            <label>التعيين</label>
                    <select class="form-control assignment-type" name="personnel_details[${personnelCount}][assignment_type]" 
                            onchange="toggleEmployeeId(this)" required>
                                <option value="">اختر نوع التعيين</option>
                        <option value="company_management">شركة إدارة</option>
                                <option value="external_assignment">تعيين خارجي</option>
                            </select>
                        </div>
                    </div>
            <div class="col-md-2">
                        <div class="form-group">
                            <label>رقم الموظف</label>
                    <input type="text" class="form-control employee-id-field" 
                           name="personnel_details[${personnelCount}][employee_id]" disabled
                           placeholder="اختر التعيين أولاً">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>المنصب</label>
                            <select class="form-control" name="personnel_details[${personnelCount}][position]" required>
                                <option value="">اختر المنصب</option>
                                <option value="مشرف">مشرف</option>
                        <option value="فرد امن">فرد أمن</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                    <label>النقطة الأمنية</label>
                            <div class="searchable-dropdown" data-name="personnel_details[${personnelCount}][security_point_id]">
                                <input type="text" 
                                       class="security-point-input" 
                                       placeholder="اختر أو ابحث عن النقطة الأمنية..."
                                       autocomplete="off">
                                <i class="fa fa-chevron-down dropdown-arrow"></i>
                                <div class="dropdown-list">
                                    <!-- Options will be populated by JavaScript -->
                                </div>
                                <input type="hidden" name="personnel_details[${personnelCount}][security_point_id]" class="security-point-value" required>
                            </div>
                        </div>
                    </div>
        </div>
        <div class="row">
            <div class="col-md-3">
                        <div class="form-group">
                            <label>الحضور</label>
                            <select class="form-control" name="personnel_details[${personnelCount}][attendance_status]">
                                <option value="present">حاضر</option>
                                <option value="absent">غائب</option>
                                <option value="late">متأخر</option>
                            </select>
                        </div>
                    </div>
            <div class="col-md-7">
                        <div class="form-group">
                    <label>ملاحظات للفرد</label>
                    <input type="text" class="form-control" name="personnel_details[${personnelCount}][notes]" 
                           placeholder="ملاحظات خاصة بهذا الفرد">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>&nbsp;</label>
                    <button type="button" class="btn btn-danger btn-sm btn-block remove-personnel" 
                            onclick="removePersonnel(this)" title="حذف هذا الفرد">
                        <i class="fa fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;
            container.appendChild(newEntry);
            
            // Initialize searchable dropdown for the new entry
    const newDropdown = newEntry.querySelector('.searchable-dropdown');
    if (newDropdown) {
        initializeSearchableDropdown(newDropdown);
    }
            
            // Add required attributes to new fields
            const assignmentSelect = newEntry.querySelector('select[name*="[assignment_type]"]');
            const positionSelect = newEntry.querySelector('select[name*="[position]"]');
            if (assignmentSelect) assignmentSelect.setAttribute('required', 'required');
            if (positionSelect) positionSelect.setAttribute('required', 'required');
            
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

// Searchable Dropdown Functions
        function initializeSearchableDropdown(dropdownElement) {
            const input = dropdownElement.querySelector('.security-point-input');
            const dropdownList = dropdownElement.querySelector('.dropdown-list');
            const hiddenInput = dropdownElement.querySelector('.security-point-value');
            
    // Populate initial options
            populateDropdownOptions(dropdownList, securityPoints);
            
    // Add event listeners
            input.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const filteredPoints = securityPoints.filter(point => 
                    point.point_name.toLowerCase().includes(searchTerm)
                );
                populateDropdownOptions(dropdownList, filteredPoints);
                showDropdown(dropdownList);
                
                        // Clear hidden value if input is modified or empty
                if (!this.value.trim()) {
                    hiddenInput.value = '';
                    // Set custom validity for required field
                    if (hiddenInput.hasAttribute('required')) {
                        hiddenInput.setCustomValidity('النقطة الأمنية مطلوبة');
                    }
                } else if (hiddenInput.value && this.value !== getPointNameById(hiddenInput.value)) {
                    hiddenInput.value = '';
                    // Set custom validity for required field
                    if (hiddenInput.hasAttribute('required')) {
                        hiddenInput.setCustomValidity('النقطة الأمنية مطلوبة');
                    }
                }
            });
            
            input.addEventListener('click', function() {
                populateDropdownOptions(dropdownList, securityPoints);
                showDropdown(dropdownList);
            });
    
    input.addEventListener('focus', function() {
        populateDropdownOptions(dropdownList, securityPoints);
        showDropdown(dropdownList);
    });
    
    // Keyboard navigation
    input.addEventListener('keydown', function(e) {
        const items = dropdownList.querySelectorAll('.dropdown-item:not(.no-results)');
        const highlighted = dropdownList.querySelector('.dropdown-item.highlighted');
        
        if (e.key === 'ArrowDown') {
            e.preventDefault();
            if (highlighted) {
                highlighted.classList.remove('highlighted');
                const next = highlighted.nextElementSibling;
                if (next && !next.classList.contains('no-results')) {
                    next.classList.add('highlighted');
                } else if (items.length > 0) {
                    items[0].classList.add('highlighted');
                }
            } else if (items.length > 0) {
                items[0].classList.add('highlighted');
            }
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            if (highlighted) {
                highlighted.classList.remove('highlighted');
                const prev = highlighted.previousElementSibling;
                if (prev && !prev.classList.contains('no-results')) {
                    prev.classList.add('highlighted');
                } else if (items.length > 0) {
                    items[items.length - 1].classList.add('highlighted');
                }
            } else if (items.length > 0) {
                items[items.length - 1].classList.add('highlighted');
            }
        } else if (e.key === 'Enter') {
            e.preventDefault();
            if (highlighted && !highlighted.classList.contains('no-results')) {
                selectOption(highlighted, input, hiddenInput, dropdownList);
            }
        } else if (e.key === 'Escape') {
            hideDropdown(dropdownList);
        }
            });
        }
        
        function populateDropdownOptions(dropdownList, points) {
            dropdownList.innerHTML = '';
            
            if (points && points.length > 0) {
                points.forEach(function(point) {
                    const item = document.createElement('div');
                    item.className = 'dropdown-item';
                    item.textContent = point.point_name;
                    item.setAttribute('data-value', point.id);
                    item.setAttribute('data-text', point.point_name);
                    
                    item.addEventListener('click', function() {
                        const input = dropdownList.parentElement.querySelector('.security-point-input');
                        const hiddenInput = dropdownList.parentElement.querySelector('.security-point-value');
                        selectOption(this, input, hiddenInput, dropdownList);
                    });
                    
                    dropdownList.appendChild(item);
                });
            } else {
                const noResults = document.createElement('div');
                noResults.className = 'dropdown-item no-results';
                noResults.textContent = 'لا توجد نتائج';
                dropdownList.appendChild(noResults);
            }
        }
        
        function selectOption(item, input, hiddenInput, dropdownList) {
            const value = item.getAttribute('data-value');
            const text = item.getAttribute('data-text');
            
            input.value = text;
            hiddenInput.value = value;
            hideDropdown(dropdownList);
    
    // Remove any highlighted items
    dropdownList.querySelectorAll('.dropdown-item').forEach(i => i.classList.remove('highlighted'));
    
    // Trigger validation on hidden input
    if (hiddenInput.hasAttribute('required')) {
        hiddenInput.setCustomValidity(value ? '' : 'النقطة الأمنية مطلوبة');
    }
        }
        
        function showDropdown(dropdownList) {
            dropdownList.classList.add('show');
        }
        
        function hideDropdown(dropdownList) {
            dropdownList.classList.remove('show');
    dropdownList.querySelectorAll('.dropdown-item').forEach(i => i.classList.remove('highlighted'));
        }
        
        function getPointNameById(id) {
            const point = securityPoints.find(p => p.id == id);
            return point ? point.point_name : '';
        }
        
function toggleEmployeeId(selectElement) {
    const entry = selectElement.closest('.personnel-entry');
    const employeeIdField = entry.querySelector('.employee-id-field');
    
    if (selectElement.value === 'company_management') {
        employeeIdField.disabled = false;
        employeeIdField.style.backgroundColor = '';
        employeeIdField.setAttribute('placeholder', 'أدخل رقم الموظف');
    } else if (selectElement.value === 'external_assignment') {
        employeeIdField.disabled = true;
        employeeIdField.value = '';
        employeeIdField.style.backgroundColor = '#f5f5f5';
        employeeIdField.setAttribute('placeholder', 'غير مطلوب للتعيين الخارجي');
    } else {
        employeeIdField.disabled = true;
        employeeIdField.value = '';
        employeeIdField.style.backgroundColor = '#f5f5f5';
        employeeIdField.setAttribute('placeholder', 'اختر نوع التعيين أولاً');
                }
            }

function loadSecurityPoints() {
    // This function would load security points for the selected project
    // For now, we'll keep the existing points since project shouldn't change often
}

function validateForm() {
    const personnelEntries = document.querySelectorAll('.personnel-entry');
    let isValid = true;
    let errorMessages = [];
    
    personnelEntries.forEach((entry, index) => {
        const name = entry.querySelector('input[name*="[name]"]').value.trim();
        const assignmentType = entry.querySelector('select[name*="[assignment_type]"]').value;
        const position = entry.querySelector('select[name*="[position]"]').value;
        const employeeId = entry.querySelector('input[name*="[employee_id]"]').value.trim();
        
        const personNumber = index + 1;
        
        if (!name) {
            errorMessages.push(`فرد رقم ${personNumber}: اسم فرد الأمن مطلوب`);
            isValid = false;
        }
        
        if (!assignmentType) {
            errorMessages.push(`فرد رقم ${personNumber}: نوع التعيين مطلوب`);
            isValid = false;
        }
        
        if (!position) {
            errorMessages.push(`فرد رقم ${personNumber}: المنصب مطلوب`);
            isValid = false;
        }
        
        // Check security point
        const securityPointValue = entry.querySelector('input[name*="[security_point_id]"]').value;
        console.log(`Person ${personNumber} security point value:`, securityPointValue);
        if (!securityPointValue || !securityPointValue.trim()) {
            errorMessages.push(`فرد رقم ${personNumber}: النقطة الأمنية مطلوبة`);
            isValid = false;
        }
        
        // If assignment is company_management, employee_id is required
        if (assignmentType === 'company_management' && !employeeId) {
            errorMessages.push(`فرد رقم ${personNumber}: رقم الموظف مطلوب لتعيين شركة الإدارة`);
            isValid = false;
        }
    });
    
    if (!isValid) {
        alert('يرجى تصحيح الأخطاء التالية:\n\n' + errorMessages.join('\n'));
        return false;
    }
    
    return true;
}

// Initialize employee ID fields and searchable dropdowns on page load
document.addEventListener('DOMContentLoaded', function() {
    const assignmentSelects = document.querySelectorAll('.assignment-type');
    assignmentSelects.forEach(select => {
        toggleEmployeeId(select);
    });
    
    // Initialize all searchable dropdowns
            const searchableDropdowns = document.querySelectorAll('.searchable-dropdown');
    searchableDropdowns.forEach((dropdown, index) => {
                initializeSearchableDropdown(dropdown);
            });
    
    // Add form validation
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            // First check HTML5 validation
            if (!form.checkValidity()) {
                form.reportValidity();
                e.preventDefault();
                return false;
            }
            
            // Then check custom validation
            if (!validateForm()) {
                e.preventDefault();
                return false;
            }
        });
    }
    
    // Hide dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            const searchableDropdowns = document.querySelectorAll('.searchable-dropdown');
            searchableDropdowns.forEach(dropdown => {
            const dropdownList = dropdown.querySelector('.dropdown-list');
            const input = dropdown.querySelector('.security-point-input');
            
            if (!dropdown.contains(e.target)) {
                hideDropdown(dropdownList);
            }
        });
    });
});
    </script>

    <!-- Additional dropdown initialization for navbar -->
    <script>
    // Ensure navbar dropdowns work properly
    $(document).ready(function() {
        console.log('Edit page: Initializing navbar dropdowns...');
        
        // Initialize Bootstrap dropdowns with a delay to ensure DOM is ready
        setTimeout(function() {
            if (typeof $.fn.dropdown !== 'undefined') {
                $('.dropdown-toggle').dropdown();
                console.log('Edit page: Bootstrap dropdowns initialized');
            } else {
                console.error('Edit page: Bootstrap dropdown function not available');
            }
            
            // Manual dropdown functionality using same method as supervisor_dashboard.php
            $('.navbar .dropdown-toggle').off('click.editpage').on('click.editpage', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                var $dropdown = $(this).parent();
                var $menu = $dropdown.find('.dropdown-menu');
                var isOpen = $menu.is(':visible');
                
                // Close all other dropdowns instantly
                $('.navbar .dropdown-menu').hide();
                $('.navbar .dropdown').removeClass('open');
                
                // Toggle current dropdown instantly (no animation)
                if (!isOpen) {
                    $menu.show();
                    $dropdown.addClass('open');
                }
                
                console.log('Edit page - Dropdown clicked:', isOpen ? 'closed' : 'open');
            });
            
            // Close dropdowns when clicking outside
            $(document).off('click.editpage').on('click.editpage', function(e) {
                if (!$(e.target).closest('.navbar .dropdown').length) {
                    $('.navbar .dropdown-menu').hide();
                    $('.navbar .dropdown').removeClass('open');
                }
            });
            
            // Prevent dropdown menu from closing when clicking inside
            $('.navbar .dropdown-menu').off('click.editpage').on('click.editpage', function(e) {
                e.stopPropagation();
            });
            
        }, 500); // 500ms delay to ensure everything is loaded
        
        console.log('Edit page: Navbar dropdown initialization complete');
    });
    </script>

<?php include '../footer.php'; ?> 