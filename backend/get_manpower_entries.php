<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');
require_once '../includes/auth.php';
require_once '../includes/functions.php';

// Only accept GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'طريقة الطلب غير مسموحة']);
    exit();
}

// Check authentication
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'غير مصرح بالوصول']);
    exit();
}

try {
    $pdo = getDBConnection();
    
    // Debug: Check database connection
    if (!$pdo) {
        throw new Exception('فشل الاتصال بقاعدة البيانات');
    }
    
    $current_user = getCurrentUser();
    
    // Debug: Check current user
    if (!$current_user) {
        throw new Exception('فشل في جلب بيانات المستخدم الحالي');
    }
    
    // Get filter parameters
    $project_id = $_GET['project_id'] ?? null;
    $status = $_GET['status'] ?? null;
    $date_from = $_GET['date_from'] ?? null;
    $date_to = $_GET['date_to'] ?? null;
    $supervisor_id = $_GET['supervisor_id'] ?? null;
    $limit = intval($_GET['limit'] ?? 50);
    $offset = intval($_GET['offset'] ?? 0);
    
    // Build query based on user role
    $where_conditions = [];
    $params = [];
    
    // Role-based filtering
    if ($current_user['role'] === 'supervisor' || $current_user['role'] === 'section_head') {
        $where_conditions[] = "me.supervisor_id = ?";
        $params[] = $current_user['id'];
    } elseif ($current_user['role'] === 'manager') {
        // Manager can see entries from their supervised projects
        $where_conditions[] = "(supervisor.manager_id = ? OR me.responsible_manager_id = ?)";
        $params[] = $current_user['id'];
        $params[] = $current_user['id'];
    }
    
    // Additional filters
    if ($project_id) {
        $where_conditions[] = "me.project_id = ?";
        $params[] = $project_id;
    }
    
    if ($status) {
        $where_conditions[] = "me.approval_status = ?";
        $params[] = $status;
    }
    
    if ($date_from) {
        $where_conditions[] = "me.entry_date >= ?";
        $params[] = $date_from;
    }
    
    if ($date_to) {
        $where_conditions[] = "me.entry_date <= ?";
        $params[] = $date_to;
    }
    
    if ($supervisor_id) {
        $where_conditions[] = "me.supervisor_id = ?";
        $params[] = $supervisor_id;
    }
    
    $where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";
    
    // Main query using base tables instead of view
    $query = "
        SELECT 
            me.*,
            p.project_name, p.project_code, p.location,
            s.shift_name,
            supervisor.full_name as supervisor_name,
            supervisor.role as supervisor_role,
            manager.full_name as manager_name,
            manager.role as manager_role
        FROM manpower_entries me
        LEFT JOIN projects p ON me.project_id = p.id
        LEFT JOIN shifts s ON me.shift_id = s.id
        LEFT JOIN users supervisor ON me.supervisor_id = supervisor.id
        LEFT JOIN users manager ON supervisor.manager_id = manager.id
        {$where_clause}
        ORDER BY me.entry_date DESC, me.created_at DESC
    ";
    
    // Debug: Log the query before adding LIMIT/OFFSET
    error_log("SQL Query before LIMIT: " . $query);
    error_log("Parameters before LIMIT: " . print_r($params, true));
    error_log("Limit: " . $limit . " (type: " . gettype($limit) . ")");
    error_log("Offset: " . $offset . " (type: " . gettype($offset) . ")");
    
    // Add LIMIT and OFFSET directly to query to avoid parameter issues
    $query .= " LIMIT " . intval($limit) . " OFFSET " . intval($offset);
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $entries = $stmt->fetchAll();
    
    // Debug: Log results
    error_log("Found " . count($entries) . " entries");
    
    // Get total count for pagination
    $count_query = "
        SELECT COUNT(*) as total FROM manpower_entries me
        LEFT JOIN projects p ON me.project_id = p.id
        LEFT JOIN shifts s ON me.shift_id = s.id
        LEFT JOIN users supervisor ON me.supervisor_id = supervisor.id
        LEFT JOIN users manager ON supervisor.manager_id = manager.id
        {$where_clause}
    ";
    
    // Use the same params (no need to remove limit/offset since they're not in params anymore)
    $count_stmt = $pdo->prepare($count_query);
    $count_stmt->execute($params);
    $total_count = $count_stmt->fetch()['total'];
    
    // Format entries with additional info
    foreach ($entries as &$entry) {
        // Parse personnel names if stored as JSON
        if ($entry['personnel_names'] && is_string($entry['personnel_names'])) {
            $entry['personnel_names_array'] = json_decode($entry['personnel_names'], true) ?: [];
        }
        
        // Format dates
        $entry['entry_date_formatted'] = date('d/m/Y', strtotime($entry['entry_date']));
        $entry['created_at_formatted'] = date('d/m/Y H:i', strtotime($entry['created_at']));
        
        // Status badge
        $status_labels = [
            'pending' => 'في الانتظار',
            'approved' => 'معتمد',
            'rejected' => 'مرفوض',
            'needs_revision' => 'يحتاج مراجعة'
        ];
        $entry['status_label'] = $status_labels[$entry['approval_status']] ?? $entry['approval_status'];
        
        // Role labels
        $role_labels = [
            'supervisor' => 'مشرف',
            'section_head' => 'رئيس قسم',
            'manager' => 'مدير',
            'director' => 'مدير عام',
            'admin' => 'مدير النظام'
        ];
        $entry['supervisor_role_label'] = $role_labels[$entry['supervisor_role']] ?? $entry['supervisor_role'];
        $entry['manager_role_label'] = $role_labels[$entry['manager_role']] ?? $entry['manager_role'];
    }
    
    echo json_encode([
        'success' => true,
        'data' => $entries,
        'pagination' => [
            'total' => intval($total_count),
            'limit' => $limit,
            'offset' => $offset,
            'has_more' => ($offset + $limit) < $total_count
        ]
    ]);
    
} catch (Exception $e) {
    error_log("Get manpower entries API error: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'خطأ في جلب إدخالات القوى العاملة',
        'error' => $e->getMessage(),
        'line' => $e->getLine(),
        'file' => basename($e->getFile())
    ]);
}
?> 