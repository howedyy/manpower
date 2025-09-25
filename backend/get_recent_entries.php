<?php
// Prevent any output before JSON
ob_start();

header('Content-Type: application/json; charset=utf-8');

// Determine correct path to includes directory
$includes_path = realpath(dirname(__DIR__) . '/includes');
if (!$includes_path) {
    // Fallback to relative path
    $includes_path = dirname(__DIR__) . '/includes';
}

require_once $includes_path . '/auth.php';
require_once $includes_path . '/functions.php';

// Only accept GET requests (allow CLI for testing)
if (php_sapi_name() !== 'cli' && isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'طريقة الطلب غير مسموحة']);
    exit();
}

// Check authentication
if (!isLoggedIn() || !hasRole(['supervisor', 'section_head', 'manager', 'director', 'admin', 'sub_admin'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'غير مصرح بالوصول']);
    exit();
}

try {
    // Clean any previous output
    if (ob_get_level()) {
        ob_clean();
    }
    
    // Get parameters
    $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 5;
    $user_id = $_SESSION['user_id'];
    $user_role = $_SESSION['role'];
    

    
    $pdo = getDBConnection();
    
    // Build query based on user role
    if (in_array($user_role, ['supervisor', 'section_head'])) {
        // Supervisors see only their own entries
        $sql = "SELECT me.*, p.project_name, s.shift_name, u.full_name as supervisor_name
                FROM manpower_entries me
                JOIN projects p ON me.project_id = p.id
                JOIN shifts s ON me.shift_id = s.id
                JOIN users u ON me.supervisor_id = u.id
                WHERE me.supervisor_id = ?
                ORDER BY me.created_at DESC
                LIMIT " . intval($limit);
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id]);
    } else {
        // Managers and above see all entries
        $sql = "SELECT me.*, p.project_name, s.shift_name, u.full_name as supervisor_name
                FROM manpower_entries me
                JOIN projects p ON me.project_id = p.id
                JOIN shifts s ON me.shift_id = s.id
                JOIN users u ON me.supervisor_id = u.id
                ORDER BY me.created_at DESC
                LIMIT " . intval($limit);
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
    }
    
    $entries = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Process entries to decode JSON data
    foreach ($entries as &$entry) {
        if (!empty($entry['personnel_names'])) {
            $entry['personnel_names'] = json_decode($entry['personnel_names'], true) ?: [];
        } else {
            $entry['personnel_names'] = [];
        }
        
        // Format dates
        if (!empty($entry['entry_date'])) {
            $entry['entry_date_formatted'] = date('d/m/Y', strtotime($entry['entry_date']));
        }
        
        if (!empty($entry['created_at'])) {
            $entry['created_at_formatted'] = date('d/m/Y H:i', strtotime($entry['created_at']));
        }
        
        // Set status display
        $status = $entry['approval_status'] ?? 'pending';
        switch ($status) {
            case 'pending':
                $entry['status_display'] = 'في الانتظار';
                $entry['status_class'] = 'warning';
                break;
            case 'approved':
                $entry['status_display'] = 'موافق عليه';
                $entry['status_class'] = 'success';
                break;
            case 'rejected':
                $entry['status_display'] = 'مرفوض';
                $entry['status_class'] = 'danger';
                break;
            case 'needs_revision':
                $entry['status_display'] = 'يحتاج مراجعة';
                $entry['status_class'] = 'info';
                break;
            default:
                $entry['status_display'] = 'غير محدد';
                $entry['status_class'] = 'secondary';
        }
        
        // Add status for backward compatibility
        $entry['status'] = $status;
    }
    
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => true,
        'data' => $entries,
        'count' => count($entries)
    ], JSON_UNESCAPED_UNICODE);
    
    // Force output to be sent immediately
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    } else {
        ob_end_flush();
        flush();
    }
    exit();
    
} catch (Exception $e) {
    // Log the actual error for debugging (only in development)
    if (defined('DEVELOPMENT') && DEVELOPMENT) {
        error_log("Get recent entries error: " . $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine());
    }
    
    // Clean any previous output
    if (ob_get_level()) {
        ob_clean();
    }
    
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => false,
        'message' => 'حدث خطأ في جلب الإدخالات الحديثة'
    ], JSON_UNESCAPED_UNICODE);
    
    // Force output
    if (function_exists('fastcgi_finish_request')) {
        fastcgi_finish_request();
    } else {
        ob_end_flush();
        flush();
    }
    exit();
}
?> 