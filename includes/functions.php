<?php
/**
 * General utility functions for Manpower Tracking System
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/auth.php';

/**
 * Get all projects
 */
function getAllProjects() {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM projects WHERE is_active = TRUE ORDER BY project_name");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Get projects error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get all shifts
 */
function getAllShifts() {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM shifts WHERE is_active = TRUE ORDER BY start_time");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Get shifts error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get project by ID
 */
function getProjectById($project_id) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ? AND is_active = TRUE");
        $stmt->execute([$project_id]);
        return $stmt->fetch();
    } catch (Exception $e) {
        error_log("Get project error: " . $e->getMessage());
        return null;
    }
}

/**
 * Get security points by project ID
 */
function getSecurityPointsByProjectId($project_id) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("SELECT * FROM security_points WHERE project_id = ? ORDER BY point_name");
        $stmt->execute([$project_id]);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Get security points error: " . $e->getMessage());
        return [];
    }
}

/**
 * Submit manpower entry (supervisor only)
 */
function submitManpowerEntry($data) {
    try {
        requireRole(['supervisor', 'section_head']);
        
        $pdo = getDBConnection();
        
        // Validate supervisor can only submit for their assigned project
        if ($_SESSION['assigned_project_id'] && $_SESSION['assigned_project_id'] != $data['project_id']) {
            return ['success' => false, 'message' => 'غير مصرح لك بإدخال بيانات لهذا المشروع'];
        }
        
        // Check if entry already exists for this supervisor, project, shift, and date
        $checkStmt = $pdo->prepare("
            SELECT id, created_at FROM manpower_entries 
            WHERE project_id = ? AND shift_id = ? AND entry_date = ? AND supervisor_id = ?
        ");
        $checkStmt->execute([$data['project_id'], $data['shift_id'], $data['entry_date'], $_SESSION['user_id']]);
        
        $existingEntry = $checkStmt->fetch();
        if ($existingEntry) {
            $existingTime = date('H:i', strtotime($existingEntry['created_at']));
            return ['success' => false, 'message' => 'لديك بالفعل إدخال لهذا المشروع والوردية والتاريخ (تم إنشاؤه في ' . $existingTime . ')'];
        }
        
        $pdo->beginTransaction();
        
        // Insert manpower entry
        $stmt = $pdo->prepare("
            INSERT INTO manpower_entries 
            (project_id, shift_id, supervisor_id, entry_date, total_personnel, personnel_names, supervisor_notes)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        
        $personnel_names = json_encode($data['personnel_names'], JSON_UNESCAPED_UNICODE);
        
        $result = $stmt->execute([
            $data['project_id'],
            $data['shift_id'],
            $_SESSION['user_id'],
            $data['entry_date'],
            $data['total_personnel'],
            $personnel_names,
            $data['supervisor_notes'] ?? ''
        ]);
        
        if ($result) {
            $entry_id = $pdo->lastInsertId();
            
            // Insert personnel details
            if (!empty($data['personnel_details'])) {
                $personStmt = $pdo->prepare("
                    INSERT INTO personnel_details 
                    (manpower_entry_id, personnel_name, employee_id, position, attendance_status, notes)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                
                foreach ($data['personnel_details'] as $person) {
                    $personStmt->execute([
                        $entry_id,
                        $person['name'],
                        $person['employee_id'] ?? '',
                        $person['position'] ?? '',
                        $person['attendance_status'] ?? 'present',
                        $person['notes'] ?? ''
                    ]);
                }
            }
            
            $pdo->commit();
            
            logActivity($_SESSION['user_id'], 'إدخال بيانات القوى العاملة', 'manpower_entries', $entry_id, null, $data);
            
            return ['success' => true, 'message' => 'تم إرسال البيانات بنجاح', 'entry_id' => $entry_id];
        }
        
        $pdo->rollback();
        return ['success' => false, 'message' => 'فشل في حفظ البيانات'];
        
    } catch (Exception $e) {
        if (isset($pdo)) {
            $pdo->rollback();
        }
        error_log("Submit manpower entry error: " . $e->getMessage());
        return ['success' => false, 'message' => 'حدث خطأ في النظام'];
    }
}

/**
 * Get manpower entries for review (supervisor/section_head/manager/director/sub_admin/admin)
 */
function getManpowerEntries($filters = []) {
    try {
        requireRole(['supervisor', 'section_head', 'manager', 'director', 'sub_admin', 'admin']);
        
        $pdo = getDBConnection();
        
        $where_conditions = ["me.id IS NOT NULL"];
        $params = [];
        
        // Apply filters
        if (!empty($filters['project_id'])) {
            $where_conditions[] = "me.project_id = ?";
            $params[] = $filters['project_id'];
        }
        
        if (!empty($filters['shift_id'])) {
            $where_conditions[] = "me.shift_id = ?";
            $params[] = $filters['shift_id'];
        }
        
        if (!empty($filters['date_from'])) {
            $where_conditions[] = "me.entry_date >= ?";
            $params[] = $filters['date_from'];
        }
        
        if (!empty($filters['date_to'])) {
            $where_conditions[] = "me.entry_date <= ?";
            $params[] = $filters['date_to'];
        }
        
        if (!empty($filters['status'])) {
            $where_conditions[] = "me.approval_status = ?";
            $params[] = $filters['status'];
        }
        
        // Apply role-based hierarchical filtering
        if ($_SESSION['role'] === 'supervisor') {
            // Supervisors can only see their own entries
            $where_conditions[] = "me.supervisor_id = ?";
            $params[] = $_SESSION['user_id'];
        } elseif ($_SESSION['role'] === 'manager') {
            // Managers can only see entries from supervisors who report to them
            $where_conditions[] = "supervisor.manager_id = ?";
            $params[] = $_SESSION['user_id'];
        } elseif ($_SESSION['role'] === 'director') {
            // Directors can only see approved entries from managers who report to them
            $where_conditions[] = "me.approval_status = 'approved'";
            $where_conditions[] = "(supervisor_manager.manager_id = ? OR supervisor_manager.manager_id IS NULL)";
            $params[] = $_SESSION['user_id'];
        }
        
        $where_clause = implode(' AND ', $where_conditions);
        
        $sql = "
            SELECT me.*, 
                   p.project_name, p.project_code,
                   s.shift_name, s.start_time, s.end_time,
                   supervisor.full_name as supervisor_name,
                   supervisor.manager_id as supervisor_manager_id,
                   supervisor_manager.full_name as supervisor_manager_name,
                   approver.full_name as approved_by_name,
                   pr.required_personnel,
                   (pr.required_personnel - me.total_personnel) as shortage
            FROM manpower_entries me
            JOIN projects p ON me.project_id = p.id
            JOIN shifts s ON me.shift_id = s.id
            JOIN users supervisor ON me.supervisor_id = supervisor.id
            LEFT JOIN users supervisor_manager ON supervisor.manager_id = supervisor_manager.id
            LEFT JOIN users approver ON me.approved_by = approver.id
            LEFT JOIN project_requirements pr ON (pr.project_id = me.project_id AND pr.shift_id = me.shift_id)
            WHERE {$where_clause}
            ORDER BY me.entry_date DESC, me.created_at DESC
        ";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
        
    } catch (Exception $e) {
        error_log("Get manpower entries error: " . $e->getMessage());
        return [];
    }
}

/**
 * Update manpower entry status (manager/admin only)
 */
function updateEntryStatus($entry_id, $status, $comments = '') {
    try {
        requireRole(['manager', 'sub_admin', 'admin']);
        
        $pdo = getDBConnection();
        
        // Get current entry
        $stmt = $pdo->prepare("SELECT * FROM manpower_entries WHERE id = ?");
        $stmt->execute([$entry_id]);
        $current_entry = $stmt->fetch();
        
        if (!$current_entry) {
            return ['success' => false, 'message' => 'الإدخال غير موجود'];
        }
        
        $update_fields = ["approval_status = ?", "manager_comments = ?"];
        $params = [$status, $comments];
        
        if ($status === 'approved') {
            $update_fields[] = "approved_by = ?";
            $update_fields[] = "approved_at = NOW()";
            $params[] = $_SESSION['user_id'];
        }
        
        $params[] = $entry_id;
        
        $sql = "UPDATE manpower_entries SET " . implode(', ', $update_fields) . " WHERE id = ?";
        $updateStmt = $pdo->prepare($sql);
        $result = $updateStmt->execute($params);
        
        if ($result) {
            logActivity($_SESSION['user_id'], 'تحديث حالة الإدخال', 'manpower_entries', $entry_id, 
                ['approval_status' => $current_entry['approval_status']], 
                ['approval_status' => $status, 'comments' => $comments]
            );
            
            return ['success' => true, 'message' => 'تم تحديث الحالة بنجاح'];
        }
        
        return ['success' => false, 'message' => 'فشل في تحديث الحالة'];
        
    } catch (Exception $e) {
        error_log("Update entry status error: " . $e->getMessage());
        return ['success' => false, 'message' => 'حدث خطأ في النظام'];
    }
}

/**
 * Get dashboard statistics
 */
function getDashboardStats($date_filter = null) {
    try {
        requireRole(['manager', 'director', 'sub_admin', 'admin']);
        
        $pdo = getDBConnection();
        
        $date_condition = "";
        $hierarchy_condition = "";
        $params = [];
        
        if ($date_filter) {
            $date_condition = "AND me.entry_date = ?";
            $params[] = $date_filter;
        } else {
            $date_condition = "AND me.entry_date = CURDATE()";
        }
        
        // Apply hierarchical filtering
        if ($_SESSION['role'] === 'manager') {
            $hierarchy_condition = "AND supervisor.manager_id = ?";
            $params[] = $_SESSION['user_id'];
        } elseif ($_SESSION['role'] === 'director') {
            $hierarchy_condition = "AND (supervisor_manager.manager_id = ? OR supervisor_manager.manager_id IS NULL)";
            $params[] = $_SESSION['user_id'];
        }
        
        // Get manpower by project and shift
        $sql = "
            SELECT 
                p.project_name,
                p.project_code,
                s.shift_name,
                me.total_personnel,
                pr.required_personnel,
                (pr.required_personnel - me.total_personnel) as shortage,
                me.approval_status
            FROM manpower_entries me
            JOIN projects p ON me.project_id = p.id
            JOIN shifts s ON me.shift_id = s.id
            JOIN users supervisor ON me.supervisor_id = supervisor.id
            LEFT JOIN users supervisor_manager ON supervisor.manager_id = supervisor_manager.id
            LEFT JOIN project_requirements pr ON (pr.project_id = me.project_id AND pr.shift_id = me.shift_id)
            WHERE me.approval_status = 'approved' {$date_condition} {$hierarchy_condition}
            ORDER BY p.project_name, s.start_time
        ";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $manpower_data = $stmt->fetchAll();
        
        // Get summary statistics
        $summary_sql = "
            SELECT 
                COUNT(*) as total_entries,
                SUM(me.total_personnel) as total_personnel,
                COUNT(CASE WHEN me.approval_status = 'pending' THEN 1 END) as pending_entries,
                COUNT(CASE WHEN me.approval_status = 'approved' THEN 1 END) as approved_entries
            FROM manpower_entries me
            JOIN users supervisor ON me.supervisor_id = supervisor.id
            LEFT JOIN users supervisor_manager ON supervisor.manager_id = supervisor_manager.id
            WHERE 1=1 {$date_condition} {$hierarchy_condition}
        ";
        
        $summaryStmt = $pdo->prepare($summary_sql);
        $summaryStmt->execute($params);
        $summary = $summaryStmt->fetch();
        
        return [
            'manpower_data' => $manpower_data,
            'summary' => $summary
        ];
        
    } catch (Exception $e) {
        error_log("Get dashboard stats error: " . $e->getMessage());
        return ['manpower_data' => [], 'summary' => []];
    }
}

/**
 * Format date for display
 */
function formatDate($date, $format = 'Y-m-d') {
    if (empty($date)) return '';
    
    $dateObj = new DateTime($date);
    return $dateObj->format($format);
}

/**
 * Format time for display
 */
function formatTime($time) {
    if (empty($time)) return '';
    
    $timeObj = new DateTime($time);
    return $timeObj->format('H:i');
}

/**
 * Get status badge HTML
 */
function getStatusBadge($status) {
    $badges = [
        'pending' => '<span class="label label-warning">في الانتظار</span>',
        'approved' => '<span class="label label-success">موافق عليه</span>',
        'rejected' => '<span class="label label-danger">مرفوض</span>',
        'needs_revision' => '<span class="label label-info">يحتاج مراجعة</span>'
    ];
    
    return $badges[$status] ?? '<span class="label label-default">غير محدد</span>';
}

/**
 * Get role name in Arabic
 */
function getRoleNameArabic($role) {
    $roles = [
        'supervisor' => 'مشرف',
        'manager' => 'مدير',
        'director' => 'مدير عام',
        'admin' => 'مدير النظام'
    ];
    
    return $roles[$role] ?? 'غير محدد';
}

/**
 * Validate manpower entry data
 */
function validateManpowerEntry($data) {
    $errors = [];
    
    if (empty($data['project_id'])) {
        $errors[] = 'يجب اختيار المشروع';
    }
    
    if (empty($data['shift_id'])) {
        $errors[] = 'يجب اختيار الورقة';
    }
    
    if (empty($data['entry_date'])) {
        $errors[] = 'يجب إدخال التاريخ';
    }
    
    if (empty($data['total_personnel']) || $data['total_personnel'] < 0) {
        $errors[] = 'يجب إدخال عدد صحيح للأفراد';
    }
    
    if (empty($data['personnel_names']) || !is_array($data['personnel_names'])) {
        $errors[] = 'يجب إدخال أسماء الأفراد';
    }
    
    return $errors;
}

/**
 * Get detailed manpower entry information
 */
function getManpowerEntryDetails($entry_id) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            SELECT me.*, 
                   p.project_name, p.project_code,
                   s.shift_name,
                   u.full_name as supervisor_name,
                   pr.required_personnel,
                   approver.full_name as approved_by_name
            FROM manpower_entries me
            JOIN projects p ON me.project_id = p.id
            JOIN shifts s ON me.shift_id = s.id
            JOIN users u ON me.supervisor_id = u.id
            LEFT JOIN project_requirements pr ON (pr.project_id = me.project_id AND pr.shift_id = me.shift_id)
            LEFT JOIN users approver ON me.approved_by = approver.id
            WHERE me.id = ?
        ");
        $stmt->execute([$entry_id]);
        return $stmt->fetch();
    } catch (Exception $e) {
        error_log("Get manpower entry details error: " . $e->getMessage());
        return null;
    }
}

/**
 * Get personnel details for an entry
 */
function getPersonnelDetails($entry_id) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            SELECT * FROM personnel_details 
            WHERE manpower_entry_id = ? 
            ORDER BY personnel_name
        ");
        $stmt->execute([$entry_id]);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Get personnel details error: " . $e->getMessage());
        return [];
    }
}

/**
 * Add director comment to an entry
 */
function addDirectorComment($entry_id, $user_id, $comment) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            INSERT INTO entry_comments (entry_id, user_id, comment_text, created_at)
            VALUES (?, ?, ?, NOW())
        ");
        return $stmt->execute([$entry_id, $user_id, $comment]);
    } catch (Exception $e) {
        error_log("Add director comment error: " . $e->getMessage());
        return false;
    }
}

/**
 * Get comments for an entry
 */
function getEntryComments($entry_id) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            SELECT ec.*, u.full_name as author_name, u.role as author_role
            FROM entry_comments ec
            JOIN users u ON ec.user_id = u.id
            WHERE ec.entry_id = ?
            ORDER BY ec.created_at DESC
        ");
        $stmt->execute([$entry_id]);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Get entry comments error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get attachments for an entry
 */
function getEntryAttachments($entry_id) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            SELECT * FROM entry_attachments 
            WHERE entry_id = ? 
            ORDER BY uploaded_at DESC
        ");
        $stmt->execute([$entry_id]);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Get entry attachments error: " . $e->getMessage());
        return [];
    }
}

/**
 * Add attachment to an entry
 */
function addEntryAttachment($entry_id, $user_id, $original_name, $file_path, $file_type, $file_size) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            INSERT INTO entry_attachments (entry_id, uploaded_by, original_name, file_path, file_type, file_size, uploaded_at)
            VALUES (?, ?, ?, ?, ?, ?, NOW())
        ");
        return $stmt->execute([$entry_id, $user_id, $original_name, $file_path, $file_type, $file_size]);
    } catch (Exception $e) {
        error_log("Add entry attachment error: " . $e->getMessage());
        return false;
    }
}

/**
 * Get file icon based on file type
 */
function getFileIcon($file_type) {
    $icons = [
        'image' => 'picture-o',
        'video' => 'video-camera',
        'audio' => 'music',
        'pdf' => 'file-pdf-o',
        'doc' => 'file-word-o',
        'xls' => 'file-excel-o',
        'txt' => 'file-text-o',
        'zip' => 'file-archive-o'
    ];
    
    return $icons[$file_type] ?? 'file-o';
}

/**
 * Format file size for display
 */
function formatFileSize($bytes) {
    if ($bytes == 0) return '0 Bytes';
    
    $k = 1024;
    $sizes = ['Bytes', 'KB', 'MB', 'GB'];
    $i = floor(log($bytes) / log($k));
    
    return round($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
}

/**
 * Get users by role with hierarchy information
 */
function getUsersByRole($role = null, $include_hierarchy = true) {
    try {
        $pdo = getDBConnection();
        
        $where_condition = "u.is_active = TRUE";
        $params = [];
        
        if ($role) {
            $where_condition .= " AND u.role = ?";
            $params[] = $role;
        }
        
        if ($include_hierarchy) {
            $sql = "
                SELECT u.*, 
                       p.project_name as assigned_project_name,
                       m.full_name as manager_name,
                       m.role as manager_role
                FROM users u
                LEFT JOIN projects p ON u.assigned_project_id = p.id
                LEFT JOIN users m ON u.manager_id = m.id
                WHERE {$where_condition}
                ORDER BY u.role, u.full_name
            ";
        } else {
            $sql = "
                SELECT u.*, p.project_name as assigned_project_name
                FROM users u
                LEFT JOIN projects p ON u.assigned_project_id = p.id
                WHERE {$where_condition}
                ORDER BY u.role, u.full_name
            ";
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
        
    } catch (Exception $e) {
        error_log("Get users by role error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get supervisors under a specific manager
 */
function getSupervisorsUnderManager($manager_id) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            SELECT u.*, p.project_name as assigned_project_name
            FROM users u
            LEFT JOIN projects p ON u.assigned_project_id = p.id
            WHERE u.manager_id = ? AND u.role = 'supervisor' AND u.is_active = TRUE
            ORDER BY u.full_name
        ");
        $stmt->execute([$manager_id]);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Get supervisors under manager error: " . $e->getMessage());
        return [];
    }
}

/**
 * Get managers under a specific director
 */
function getManagersUnderDirector($director_id) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("
            SELECT u.*
            FROM users u
            WHERE u.manager_id = ? AND u.role = 'manager' AND u.is_active = TRUE
            ORDER BY u.full_name
        ");
        $stmt->execute([$director_id]);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Get managers under director error: " . $e->getMessage());
        return [];
    }
}

/**
 * Update user hierarchy (assign supervisor to manager or manager to director)
 */
function updateUserHierarchy($user_id, $manager_id) {
    try {
        requireRole(['admin']);
        
        $pdo = getDBConnection();
        
        // Validate that the user exists and get current data
        $userStmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $userStmt->execute([$user_id]);
        $user = $userStmt->fetch();
        
        if (!$user) {
            return ['success' => false, 'message' => 'المستخدم غير موجود'];
        }
        
        // Validate manager if provided
        if ($manager_id) {
            $managerStmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND is_active = TRUE");
            $managerStmt->execute([$manager_id]);
            $manager = $managerStmt->fetch();
            
            if (!$manager) {
                return ['success' => false, 'message' => 'المدير المحدد غير موجود'];
            }
            
            // Validate hierarchy rules
            if ($user['role'] === 'supervisor' && $manager['role'] !== 'manager') {
                return ['success' => false, 'message' => 'المشرف يجب أن يتبع مدير فقط'];
            }
            
            if ($user['role'] === 'manager' && $manager['role'] !== 'director') {
                return ['success' => false, 'message' => 'المدير يجب أن يتبع المدير العام فقط'];
            }
        }
        
        $stmt = $pdo->prepare("UPDATE users SET manager_id = ? WHERE id = ?");
        $result = $stmt->execute([$manager_id, $user_id]);
        
        if ($result) {
            logActivity($_SESSION['user_id'], 'تحديث التسلسل الإداري', 'users', $user_id, 
                ['manager_id' => $user['manager_id']], 
                ['manager_id' => $manager_id]
            );
            
            return ['success' => true, 'message' => 'تم تحديث التسلسل الإداري بنجاح'];
        }
        
        return ['success' => false, 'message' => 'فشل في تحديث التسلسل الإداري'];
        
    } catch (Exception $e) {
        error_log("Update user hierarchy error: " . $e->getMessage());
        return ['success' => false, 'message' => 'حدث خطأ في النظام'];
    }
}

/**
 * Validate uploaded file
 */
function validateUploadedFile($file, $allowed_types = ['image', 'video'], $max_size = 50 * 1024 * 1024) {
    $errors = [];
    
    // Check if file was uploaded
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'فشل في رفع الملف';
        return ['errors' => $errors, 'file_type' => ''];
    }
    
    // Check file size
    if ($file['size'] > $max_size) {
        $errors[] = 'حجم الملف كبير جداً (الحد الأقصى: ' . formatFileSize($max_size) . ')';
    }
    
    // Check file type
    $file_info = pathinfo($file['name']);
    $extension = strtolower($file_info['extension'] ?? '');
    
    $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'webp'];
    $video_extensions = ['mp4', 'avi', 'mov', 'wmv', 'flv', 'webm', '3gp'];
    $document_extensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'txt'];
    
    $file_type = '';
    if (in_array($extension, $image_extensions)) {
        $file_type = 'image';
    } elseif (in_array($extension, $video_extensions)) {
        $file_type = 'video';
    } elseif (in_array($extension, $document_extensions)) {
        $file_type = 'document';
    } else {
        $errors[] = 'نوع الملف غير مدعوم';
    }
    
    if (!in_array($file_type, $allowed_types)) {
        $errors[] = 'نوع الملف غير مسموح';
    }
    
    return ['errors' => $errors, 'file_type' => $file_type];
}

/**
 * Generate unique filename
 */
function generateUniqueFilename($original_name) {
    $file_info = pathinfo($original_name);
    $extension = $file_info['extension'] ?? '';
    $timestamp = time();
    $random = bin2hex(random_bytes(8));
    
    return $timestamp . '_' . $random . '.' . $extension;
}

/**
 * Delete manpower entry (manager/admin only - and only pending entries)
 */
function deleteManpowerEntry($entry_id) {
    try {
        requireRole(['manager', 'sub_admin', 'admin']);
        
        $pdo = getDBConnection();
        
        // First check if the entry exists and is pending
        $checkStmt = $pdo->prepare("
            SELECT * FROM manpower_entries 
            WHERE id = ? AND approval_status = 'pending'
        ");
        $checkStmt->execute([$entry_id]);
        $entry = $checkStmt->fetch();
        
        if (!$entry) {
            return ['success' => false, 'message' => 'الإدخال غير موجود أو غير قابل للحذف (فقط الإدخالات المعلقة يمكن حذفها)'];
        }
        
        // For managers, check if they have permission to delete this entry
        if ($_SESSION['role'] === 'manager') {
            // Get the supervisor of this entry
            $supervisorStmt = $pdo->prepare("
                SELECT manager_id FROM users WHERE id = ?
            ");
            $supervisorStmt->execute([$entry['supervisor_id']]);
            $supervisor = $supervisorStmt->fetch();
            
            if (!$supervisor || $supervisor['manager_id'] != $_SESSION['user_id']) {
                return ['success' => false, 'message' => 'غير مصرح لك بحذف هذا الإدخال'];
            }
        }
        
        $pdo->beginTransaction();
        
        // Delete associated files if any
        $fileStmt = $pdo->prepare("SELECT file_path FROM manpower_attachments WHERE entry_id = ?");
        $fileStmt->execute([$entry_id]);
        $files = $fileStmt->fetchAll();
        
        foreach ($files as $file) {
            $filePath = '../uploads/' . $file['file_path'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }
        
        // Delete attachments from database
        $deleteAttachmentsStmt = $pdo->prepare("DELETE FROM manpower_attachments WHERE entry_id = ?");
        $deleteAttachmentsStmt->execute([$entry_id]);
        
        // Delete comments associated with this entry
        $deleteCommentsStmt = $pdo->prepare("DELETE FROM entry_comments WHERE entry_id = ?");
        $deleteCommentsStmt->execute([$entry_id]);
        
        // Delete the main entry
        $deleteEntryStmt = $pdo->prepare("DELETE FROM manpower_entries WHERE id = ?");
        $result = $deleteEntryStmt->execute([$entry_id]);
        
        if ($result) {
            $pdo->commit();
            
            // Log the activity
            logActivity($_SESSION['user_id'], 'حذف إدخال القوى العاملة', 'manpower_entries', $entry_id, 
                $entry, null
            );
            
            return ['success' => true, 'message' => 'تم حذف الإدخال بنجاح'];
        } else {
            $pdo->rollback();
            return ['success' => false, 'message' => 'فشل في حذف الإدخال'];
        }
        
    } catch (Exception $e) {
        if (isset($pdo) && $pdo->inTransaction()) {
            $pdo->rollback();
        }
        error_log("Delete manpower entry error: " . $e->getMessage());
        return ['success' => false, 'message' => 'حدث خطأ في النظام'];
    }
}

?>
