<?php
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
    $date_filter = $_GET['date'] ?? date('Y-m-d');
    $stats = getDashboardStats($date_filter);
    
    // Format data for different user roles
    $response_data = [
        'total_entries' => $stats['summary']['total_entries'] ?? 0,
        'pending_entries' => $stats['summary']['pending_entries'] ?? 0,
        'approved_entries' => $stats['summary']['approved_entries'] ?? 0,
        'total_personnel' => $stats['summary']['total_personnel'] ?? 0,
        'manpower_data' => $stats['manpower_data'],
        'timestamp' => date('Y-m-d H:i:s')
    ];
    
    // Add role-specific data
    if (hasRole(['manager', 'director', 'admin'])) {
        // Calculate additional statistics
        $projects_with_shortage = 0;
        foreach ($stats['manpower_data'] as $data) {
            if (($data['shortage'] ?? 0) > 0) {
                $projects_with_shortage++;
            }
        }
        
        $response_data['projects_with_shortage'] = $projects_with_shortage;
        $response_data['efficiency_rate'] = calculateEfficiencyRate($stats['manpower_data']);
    }
    
    echo json_encode(['success' => true, 'data' => $response_data]);
    
} catch (Exception $e) {
    error_log("AJAX Get dashboard data error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'message' => 'حدث خطأ في تحميل البيانات'
    ]);
}

function calculateEfficiencyRate($manpower_data) {
    if (empty($manpower_data)) {
        return 100;
    }
    
    $total_required = 0;
    $total_actual = 0;
    
    foreach ($manpower_data as $data) {
        $total_required += $data['required_personnel'] ?? 0;
        $total_actual += $data['total_personnel'] ?? 0;
    }
    
    if ($total_required == 0) {
        return 100;
    }
    
    return round(($total_actual / $total_required) * 100, 1);
}
?>
